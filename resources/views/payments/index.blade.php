@extends('layouts.app')

@section('content')
<div class="mb-5 sm:mb-6">
    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Payment History & Collection</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">Record client installments and download official payment receipts</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-4">Record Payment</h3>
        <form method="POST" action="{{ route('payments.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Select Pending Invoice</label>
                <select name="invoice_id" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Choose Invoice --</option>
                    @foreach($unpaidInvoices as $inv)
                        <option value="{{ $inv->id }}">
                            {{ $inv->invoice_code }} - {{ $inv->client->name }} (Due: ₹{{ number_format($inv->pending_amount, 2) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Payment Date</label>
                <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Amount Paid (₹)</label>
                <input type="number" step="0.01" name="amount_paid" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Payment Method</label>
                <select name="method" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="UPI">UPI</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                    <option value="Cheque">Cheque</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Transaction Reference</label>
                <input type="text" name="transaction_ref" placeholder="UTR / Receipt No." class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition">
                Save Payment
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="py-3 px-3 sm:px-4">Pay ID</th>
                            <th class="py-3 px-3 sm:px-4">Invoice & Client</th>
                            <th class="py-3 px-3 sm:px-4">Date</th>
                            <th class="py-3 px-3 sm:px-4">Method</th>
                            <th class="py-3 px-3 sm:px-4">Amount</th>
                            <th class="py-3 px-3 sm:px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($payments as $pay)
                        <tr>
                            <td class="py-3 px-3 sm:px-4 font-semibold">{{ $pay->payment_code }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <div class="font-medium">{{ $pay->invoice->invoice_code ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $pay->invoice->client->name ?? '' }}</div>
                            </td>
                            <td class="py-3 px-3 sm:px-4">{{ $pay->payment_date->format('d-M-Y') }}</td>
                            <td class="py-3 px-3 sm:px-4">{{ $pay->method }}</td>
                            <td class="py-3 px-3 sm:px-4 font-bold text-emerald-600">₹{{ number_format($pay->amount_paid, 2) }}</td>
                            <td class="py-3 px-3 sm:px-4 text-right space-x-2">
                                <a href="{{ route('payments.receipt', $pay) }}" class="text-indigo-600 hover:underline text-xs font-semibold">Receipt PDF</a>
                                <form method="POST" action="{{ route('payments.destroy', $pay) }}" onsubmit="return confirm('Delete this payment record?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline text-xs font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection