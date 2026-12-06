@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-4 sm:p-6 md:p-8 rounded-xl shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5 sm:mb-6">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Edit Invoice: {{ $invoice->invoice_code }}</h2>
        <a href="{{ route('invoices.index') }}" class="text-xs sm:text-sm font-medium text-slate-500 hover:text-slate-800 w-fit">Back</a>
    </div>

    <form method="POST" action="{{ route('invoices.update', $invoice) }}" class="space-y-4 sm:space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Client</label>
            <select name="client_id" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ $invoice->client_id == $client->id ? 'selected' : '' }}>
                        {{ $client->client_code }} - {{ $client->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Invoice Date</label>
                <input type="date" name="invoice_date" value="{{ $invoice->invoice_date->format('Y-m-d') }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Due Date</label>
                <input type="date" name="due_date" value="{{ $invoice->due_date->format('Y-m-d') }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Total Amount (₹)</label>
            <input type="number" step="0.01" name="total_amount" value="{{ $invoice->total_amount }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="Pending" {{ $invoice->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Partially Paid" {{ $invoice->status === 'Partially Paid' ? 'selected' : '' }}>Partially Paid</option>
                <option value="Paid" {{ $invoice->status === 'Paid' ? 'selected' : '' }}>Paid</option>
                <option value="Overdue" {{ $invoice->status === 'Overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
        </div>

        <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
            Update Invoice
        </button>
    </form>
</div>
@endsection