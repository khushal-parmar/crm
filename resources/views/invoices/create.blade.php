@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-4 sm:p-6 md:p-8 rounded-xl shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5 sm:mb-6">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Generate New Invoice</h2>
        <a href="{{ route('invoices.index') }}" class="text-xs sm:text-sm font-medium text-slate-500 hover:text-slate-800 w-fit">Back</a>
    </div>

    <form method="POST" action="{{ route('invoices.store') }}" class="space-y-4 sm:space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Select Client</label>
            <select name="client_id" id="clientSelect" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Choose Client --</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" data-price="{{ $client->package->price ?? '' }}">
                        {{ $client->client_code }} - {{ $client->name }} ({{ $client->package->name ?? 'No Package' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Invoice Date</label>
                <input type="date" name="invoice_date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Due Date</label>
                <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+15 days')) }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Total Payable Amount (₹)</label>
            <input type="number" step="0.01" name="total_amount" id="amountInput" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
            Create Invoice
        </button>
    </form>
</div>

<script>
document.getElementById('clientSelect').addEventListener('change', function() {
    const price = this.options[this.selectedIndex].getAttribute('data-price');
    if (price) {
        document.getElementById('amountInput').value = price;
    }
});
</script>
@endsection