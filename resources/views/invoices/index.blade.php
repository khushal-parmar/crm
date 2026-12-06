@extends('layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 sm:gap-4 mb-5 sm:mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Invoices & Client Billing</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Track payable amounts, paid balances, and pending dues</p>
    </div>
    <div class="flex flex-col sm:flex-row flex-wrap gap-2 w-full lg:w-auto">
        <form method="POST" action="{{ route('invoices.recurring') }}" onsubmit="return confirm('Generate monthly invoices for all active Monthly package clients?')" class="w-full sm:w-auto">
            @csrf
            <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg text-center transition">
                Auto-Generate Monthly Bills
            </button>
        </form>
        <a href="{{ route('invoices.create') }}" class="w-full sm:w-auto px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg text-center transition">
            + Generate Invoice
        </a>
    </div>
</div>

<form method="GET" action="{{ route('invoices.index') }}" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-5 sm:mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
    <select name="client_id" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Clients</option>
        @foreach($clients as $c)
            <option value="{{ $c->id }}" {{ request('client_id') == $c->id ? 'selected' : '' }}>{{ $c->client_code }} - {{ $c->name }}</option>
        @endforeach
    </select>

    <select name="status" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Payment Statuses</option>
        <option value="Paid" {{ request('status') === 'Paid' ? 'selected' : '' }}>Paid</option>
        <option value="Partially Paid" {{ request('status') === 'Partially Paid' ? 'selected' : '' }}>Partially Paid</option>
        <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="Overdue" {{ request('status') === 'Overdue' ? 'selected' : '' }}>Overdue</option>
    </select>

    <div class="flex gap-2 sm:col-span-2 lg:col-span-1">
        <button type="submit" class="flex-1 py-2.5 sm:py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition">Filter</button>
        <a href="{{ route('invoices.index') }}" class="px-4 py-2.5 sm:py-2 bg-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-300 text-center transition">Reset</a>
    </div>
</form>

<div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
    <div class="overflow-x-auto -mx-4 sm:mx-0">
        <div class="inline-block min-w-full align-middle px-4 sm:px-0">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="py-3 px-3 sm:px-4">Invoice ID</th>
                        <th class="py-3 px-3 sm:px-4">Client</th>
                        <th class="py-3 px-3 sm:px-4">Due Date</th>
                        <th class="py-3 px-3 sm:px-4">Total</th>
                        <th class="py-3 px-3 sm:px-4">Paid</th>
                        <th class="py-3 px-3 sm:px-4">Balance</th>
                        <th class="py-3 px-3 sm:px-4">Status</th>
                        <th class="py-3 px-3 sm:px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($invoices as $inv)
                    @php
                        $waPhone = preg_replace('/[^0-9]/', '', $inv->client->phone ?? '');
                        if (strlen($waPhone) === 10) { $waPhone = '91' . $waPhone; }
                        $waMsg = urlencode("Hello {$inv->client->name}, your invoice {$inv->invoice_code} of ₹" . number_format($inv->total_amount, 2) . " has a pending balance of ₹" . number_format($inv->pending_amount, 2) . " due on {$inv->due_date->format('d-M-Y')}.");
                    @endphp
                    <tr>
                        <td class="py-3 px-3 sm:px-4 font-semibold">{{ $inv->invoice_code }}</td>
                        <td class="py-3 px-3 sm:px-4 font-medium">{{ $inv->client->name ?? '-' }}</td>
                        <td class="py-3 px-3 sm:px-4">{{ $inv->due_date->format('d-M-Y') }}</td>
                        <td class="py-3 px-3 sm:px-4 font-semibold">₹{{ number_format($inv->total_amount, 2) }}</td>
                        <td class="py-3 px-3 sm:px-4 text-emerald-600 font-medium">₹{{ number_format($inv->paid_amount, 2) }}</td>
                        <td class="py-3 px-3 sm:px-4 text-rose-600 font-semibold">₹{{ number_format($inv->pending_amount, 2) }}</td>
                        <td class="py-3 px-3 sm:px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $inv->status === 'Paid' ? 'bg-emerald-100 text-emerald-700' : ($inv->status === 'Partially Paid' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                {{ $inv->status }}
                            </span>
                        </td>
                        <td class="py-3 px-3 sm:px-4 text-right space-x-2">
                            @if($waPhone && $inv->pending_amount > 0)
                                <a href="https://wa.me/{{ $waPhone }}?text={{ $waMsg }}" target="_blank" class="text-emerald-600 hover:underline text-xs font-semibold">WhatsApp</a>
                            @endif
                            <a href="{{ route('invoices.pdf', $inv) }}" class="text-rose-600 hover:underline text-xs font-semibold">PDF</a>
                            <a href="{{ route('invoices.show', $inv) }}" class="text-slate-700 hover:underline text-xs font-medium">Details</a>
                            <a href="{{ route('invoices.edit', $inv) }}" class="text-indigo-600 hover:underline text-xs font-medium">Edit</a>
                            <form method="POST" action="{{ route('invoices.destroy', $inv) }}" onsubmit="return confirm('Delete this invoice?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-slate-400 hover:underline text-xs">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection