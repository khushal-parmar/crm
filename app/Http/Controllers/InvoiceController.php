<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\CrmNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with(['client', 'payments']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        $invoices = $query->latest()->get();
        $clients = Client::all();

        return view('invoices.index', compact('invoices', 'clients'));
    }

    public function create()
    {
        $clients = Client::with('package')->get();
        return view('invoices.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'total_amount' => 'required|numeric|min:1',
        ]);

        $lastId = Invoice::max('id') ?? 0;
        $code = 'INV' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $invoice = Invoice::create([
            'invoice_code' => $code,
            'client_id' => $request->client_id,
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'total_amount' => $request->total_amount,
            'status' => 'Pending',
        ]);

        CrmNotification::create([
            'recipient_type' => 'client',
            'recipient_id' => $request->client_id,
            'title' => 'New Invoice Generated',
            'message' => 'Invoice ' . $invoice->invoice_code . ' for ₹' . number_format($invoice->total_amount, 2) . ' has been issued.',
            'link' => route('client.dashboard'),
        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice generated successfully.');
    }

    public function generateRecurring()
    {
        $monthlyClients = Client::with('package')
            ->where('status', 'Active')
            ->whereHas('package', function ($q) {
                $q->where('billing_type', 'Monthly');
            })
            ->get();

        $createdCount = 0;
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        foreach ($monthlyClients as $client) {
            $alreadyExists = Invoice::where('client_id', $client->id)
                ->whereMonth('invoice_date', $currentMonth)
                ->whereYear('invoice_date', $currentYear)
                ->exists();

            if (!$alreadyExists && $client->package) {
                $lastId = Invoice::max('id') ?? 0;
                $code = 'INV' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

                $invoice = Invoice::create([
                    'invoice_code' => $code,
                    'client_id' => $client->id,
                    'invoice_date' => Carbon::today(),
                    'due_date' => Carbon::today()->addDays(15),
                    'total_amount' => $client->package->price,
                    'status' => 'Pending',
                ]);

                CrmNotification::create([
                    'recipient_type' => 'client',
                    'recipient_id' => $client->id,
                    'title' => 'Monthly Recurring Invoice',
                    'message' => 'Monthly invoice ' . $invoice->invoice_code . ' (₹' . number_format($invoice->total_amount, 2) . ') generated.',
                    'link' => route('client.dashboard'),
                ]);

                $createdCount++;
            }
        }

        return back()->with('success', $createdCount . ' monthly recurring invoice(s) generated.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['client.package', 'payments']);
        return view('invoices.show', compact('invoice'));
    }

    public function downloadPdf(Invoice $invoice)
    {
        $invoice->load(['client.package', 'payments']);
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        return $pdf->download($invoice->invoice_code . '.pdf');
    }

    public function edit(Invoice $invoice)
    {
        $clients = Client::all();
        return view('invoices.edit', compact('invoice', 'clients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'total_amount' => 'required|numeric|min:1',
            'status' => 'required|in:Paid,Partially Paid,Pending,Overdue',
        ]);

        $invoice->update($request->only([
            'client_id',
            'invoice_date',
            'due_date',
            'total_amount',
            'status',
        ]));

        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return back()->with('success', 'Invoice deleted successfully.');
    }
}