@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 mb-5 sm:mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $client->name }} ({{ $client->client_code }})</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $client->company_name }} | Package: {{ $client->package->name ?? 'None' }}</p>
    </div>
    <a href="{{ route('clients.index') }}" class="px-4 py-2 bg-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-300 w-full sm:w-fit text-center transition">Back</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <h3 class="text-base font-bold text-slate-800 mb-4">Invoices & Payment Summary</h3>
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="py-2.5 px-3">Invoice</th>
                            <th class="py-2.5 px-3">Total</th>
                            <th class="py-2.5 px-3">Paid</th>
                            <th class="py-2.5 px-3">Pending</th>
                            <th class="py-2.5 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($client->invoices as $inv)
                        <tr>
                            <td class="py-2.5 px-3 font-medium">{{ $inv->invoice_code }}</td>
                            <td class="py-2.5 px-3">₹{{ number_format($inv->total_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-emerald-600">₹{{ number_format($inv->paid_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-rose-600">₹{{ number_format($inv->pending_amount, 2) }}</td>
                            <td class="py-2.5 px-3 text-xs font-semibold">{{ $inv->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <h3 class="text-base font-bold text-slate-800 mb-4">Client Tasks</h3>
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase">
                        <tr>
                            <th class="py-2.5 px-3">Task</th>
                            <th class="py-2.5 px-3">Staff</th>
                            <th class="py-2.5 px-3">Deadline</th>
                            <th class="py-2.5 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($client->tasks as $task)
                        <tr>
                            <td class="py-2.5 px-3 font-medium">{{ $task->title }}</td>
                            <td class="py-2.5 px-3">{{ $task->staff->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $task->deadline->format('d-M-Y') }}</td>
                            <td class="py-2.5 px-3 text-xs font-semibold">{{ $task->status }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection