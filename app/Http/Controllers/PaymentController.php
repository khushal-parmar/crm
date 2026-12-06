<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\CrmNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('invoice.client')->latest()->get();
        $unpaidInvoices = Invoice::with('client')->where('status', '!=', 'Paid')->get();

        return view('payments.index', compact('payments', 'unpaidInvoices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'payment_date' => 'required|date',
            'amount_paid' => 'required|numeric|min:1',
            'method' => 'required|in:UPI,Bank Transfer,Cash,Card,Cheque',
            'transaction_ref' => 'nullable|string|max:255',
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);

        if ($request->amount_paid > $invoice->pending_amount) {
            return back()->withErrors(['amount_paid' => 'Amount exceeds pending balance (₹' . $invoice->pending_amount . ').']);
        }

        $lastId = Payment::max('id') ?? 0;
        $code = 'PAY' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $payment = Payment::create([
            'payment_code' => $code,
            'invoice_id' => $invoice->id,
            'payment_date' => $request->payment_date,
            'amount_paid' => $request->amount_paid,
            'method' => $request->method,
            'transaction_ref' => $request->transaction_ref,
        ]);

        $this->recalculateInvoiceStatus($invoice);

        CrmNotification::create([
            'recipient_type' => 'client',
            'recipient_id' => $invoice->client_id,
            'title' => 'Payment Received (' . $payment->payment_code . ')',
            'message' => 'We received ₹' . number_format($payment->amount_paid, 2) . ' against ' . $invoice->invoice_code . '.',
            'link' => route('client.dashboard'),
        ]);

        return back()->with('success', 'Payment recorded and invoice balance updated.');
    }

    public function downloadReceipt(Payment $payment)
    {
        $payment->load('invoice.client');
        $pdf = Pdf::loadView('payments.receipt', compact('payment'));
        return $pdf->download($payment->payment_code . '_Receipt.pdf');
    }

    public function destroy(Payment $payment)
    {
        $invoice = $payment->invoice;
        $payment->delete();

        if ($invoice) {
            $this->recalculateInvoiceStatus($invoice);
        }

        return back()->with('success', 'Payment record deleted.');
    }

    private function recalculateInvoiceStatus(Invoice $invoice)
    {
        $paid = $invoice->payments()->sum('amount_paid');

        if ($paid >= $invoice->total_amount) {
            $status = 'Paid';
        } elseif ($paid > 0) {
            $status = 'Partially Paid';
        } elseif ($invoice->due_date < Carbon::today()) {
            $status = 'Overdue';
        } else {
            $status = 'Pending';
        }

        $invoice->update(['status' => $status]);
    }
}