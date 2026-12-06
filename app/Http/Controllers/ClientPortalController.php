<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\WorkSubmission;
use App\Models\TaskActivity;
use App\Models\CrmNotification;
use Barryvdh\DomPDF\Facade\Pdf;

class ClientPortalController extends Controller
{
    public function index()
    {
        $client = Client::with([
            'package',
            'assignments.staff.department',
            'invoices.payments',
            'tasks.staff',
            'tasks.submissions'
        ])->findOrFail(Auth::guard('client')->id());

        $totalBilled = $client->invoices->sum('total_amount');
        $totalPaid = $client->invoices->sum(fn($inv) => $inv->paid_amount);
        $totalPending = max(0, $totalBilled - $totalPaid);

        $completedTasks = $client->tasks->where('status', 'Completed')->count();
        $activeTasks = $client->tasks->where('status', '!=', 'Completed')->count();

        $notifications = CrmNotification::where('recipient_type', 'client')
            ->where('recipient_id', $client->id)
            ->latest()
            ->take(10)
            ->get();

        $unreadCount = CrmNotification::where('recipient_type', 'client')
            ->where('recipient_id', $client->id)
            ->where('is_read', false)
            ->count();

        return view('dashboard.client', compact(
            'client',
            'totalBilled',
            'totalPaid',
            'totalPending',
            'completedTasks',
            'activeTasks',
            'notifications',
            'unreadCount'
        ));
    }

    public function submitFeedback(Request $request, WorkSubmission $submission)
    {
        $client = Auth::guard('client')->user();

        if ($submission->task->client_id !== $client->id) {
            abort(403, 'Unauthorized submission access.');
        }

        $request->validate([
            'client_status' => 'required|in:Approved,Changes Requested',
            'client_feedback' => 'nullable|string|max:1000',
        ]);

        $submission->update([
            'client_status' => $request->client_status,
            'client_feedback' => $request->client_feedback,
        ]);

        TaskActivity::create([
            'task_id' => $submission->task_id,
            'actor_name' => $client->name,
            'actor_role' => 'Client',
            'action' => 'Client marked submission ' . $submission->submission_code . ' as ' . $request->client_status,
        ]);

        CrmNotification::create([
            'recipient_type' => 'staff',
            'recipient_id' => $submission->staff_id,
            'title' => 'Client Feedback: ' . $request->client_status,
            'message' => $client->name . ' responded on ' . $submission->submission_code . ($request->client_feedback ? ': ' . $request->client_feedback : ''),
            'link' => route('tasks.show', $submission->task_id),
        ]);

        return back()->with('success', 'Your feedback has been submitted to the team.');
    }

    public function downloadPdf(Invoice $invoice)
    {
        if ($invoice->client_id !== Auth::guard('client')->id()) {
            abort(403, 'Unauthorized invoice access.');
        }

        $invoice->load(['client.package', 'payments']);
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        return $pdf->download($invoice->invoice_code . '.pdf');
    }

    public function downloadReceipt(Payment $payment)
    {
        if ($payment->invoice->client_id !== Auth::guard('client')->id()) {
            abort(403, 'Unauthorized receipt access.');
        }

        $payment->load('invoice.client');
        $pdf = Pdf::loadView('payments.receipt', compact('payment'));
        return $pdf->download($payment->payment_code . '_Receipt.pdf');
    }
}