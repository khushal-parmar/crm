@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-4 sm:p-6 md:p-8 rounded-xl shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-200 pb-5 sm:pb-6 mb-5 sm:mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Invoice {{ $invoice->invoice_code }}</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Client: {{ $invoice->client->name }} ({{ $invoice->client->company_name }})</p>
        </div>
        <div class="sm:text-right flex sm:block items-center justify-between">
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $invoice->status === 'Paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                {{ $invoice->status }}
            </span>
            <p class="text-xs text-slate-400 sm:mt-2">Due: {{ $invoice->due_date->format('d-M-Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-6 text-center">
        <div class="p-3.5 sm:p-4 bg-slate-50 rounded-lg">
            <p class="text-xs text-slate-500 uppercase">Total Billed</p>
            <p class="text-base sm:text-lg font-bold text-slate-900 mt-1 break-all sm:break-normal">₹{{ number_format($invoice->total_amount, 2) }}</p>
        </div>
        <div class="p-3.5 sm:p-4 bg-emerald-50 rounded-lg">
            <p class="text-xs text-emerald-600 uppercase">Amount Paid</p>
            <p class="text-base sm:text-lg font-bold text-emerald-700 mt-1 break-all sm:break-normal">₹{{ number_format($invoice->paid_amount, 2) }}</p>
        </div>
        <div class="p-3.5 sm:p-4 bg-rose-50 rounded-lg">
            <p class="text-xs text-rose-600 uppercase">Outstanding Balance</p>
            <p class="text-base sm:text-lg font-bold text-rose-700 mt-1 break-all sm:break-normal">₹{{ number_format($invoice->pending_amount, 2) }}</p>
        </div>
    </div>

    <h3 class="text-base font-bold text-slate-800 mb-3">Installment / Payment History</h3>
    <div class="overflow-x-auto -mx-4 sm:mx-0 mb-6">
        <div class="inline-block min-w-full align-middle px-4 sm:px-0">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="py-2.5 px-3">Payment ID</th>
                        <th class="py-2.5 px-3">Date</th>
                        <th class="py-2.5 px-3">Method</th>
                        <th class="py-2.5 px-3">Reference</th>
                        <th class="py-2.5 px-3 text-right">Amount Paid</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoice->payments as $pay)
                    <tr>
                        <td class="py-2.5 px-3 font-semibold">{{ $pay->payment_code }}</td>
                        <td class="py-2.5 px-3">{{ $pay->payment_date->format('d-M-Y') }}</td>
                        <td class="py-2.5 px-3">{{ $pay->method }}</td>
                        <td class="py-2.5 px-3">{{ $pay->transaction_ref ?? '-' }}</td>
                        <td class="py-2.5 px-3 text-right font-semibold text-emerald-600">₹{{ number_format($pay->amount_paid, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-slate-400">No payments recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
        <a href="{{ route('invoices.index') }}" class="px-4 py-2.5 sm:py-2 bg-slate-200 text-slate-700 text-sm font-medium rounded-lg text-center hover:bg-slate-300 transition">Back to Invoices</a>
        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('invoices.pdf', $invoice) }}" class="px-4 py-2.5 sm:py-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium rounded-lg text-center transition">Download PDF</a>
            <a href="{{ route('payments.index') }}" class="px-4 py-2.5 sm:py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg text-center transition">Record New Payment</a>
        </div>
    </div>
</div>
@endsection