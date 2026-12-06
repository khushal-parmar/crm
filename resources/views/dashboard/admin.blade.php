@extends('layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-5 sm:mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">CRM Analytics & Main Dashboard</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Overview of clients, revenue, staff workload, and performance</p>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 bg-white p-3 sm:p-3.5 rounded-xl shadow-sm border border-slate-200 w-full lg:w-auto">
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <input type="date" name="from_date" value="{{ $fromDate }}" class="flex-1 sm:w-auto text-sm border border-slate-300 rounded-lg px-3 py-2 sm:py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <span class="text-slate-400 text-xs sm:text-sm">to</span>
            <input type="date" name="to_date" value="{{ $toDate }}" class="flex-1 sm:w-auto text-sm border border-slate-300 rounded-lg px-3 py-2 sm:py-1.5 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <button type="submit" class="flex-1 sm:flex-none px-4 py-2 sm:py-1.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition">Filter</button>
            @if($fromDate || $toDate)
                <a href="{{ route('dashboard') }}" class="flex-1 sm:flex-none text-center px-3 py-2 sm:py-1.5 bg-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-300 transition">Reset</a>
            @endif
        </div>
    </form>
</div>

@if($overdueInvoiceList->count() > 0 || $urgentTaskList->count() > 0)
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
    @if($overdueInvoiceList->count() > 0)
    <div class="bg-rose-50 border border-rose-200 rounded-xl p-4">
        <h3 class="text-xs font-bold uppercase text-rose-700 mb-2">Overdue Payment Alerts ({{ $overdueInvoiceList->count() }})</h3>
        <div class="space-y-1.5 text-xs">
            @foreach($overdueInvoiceList->take(3) as $ov)
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 bg-white px-3 py-2 rounded-lg border border-rose-100">
                    <span class="break-words"><strong>{{ $ov->invoice_code }}</strong> - {{ $ov->client->name ?? '' }} (Due: {{ $ov->due_date->format('d-M') }})</span>
                    <span class="font-bold text-rose-600 shrink-0">₹{{ number_format($ov->pending_amount, 2) }}</span>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($urgentTaskList->count() > 0)
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
        <h3 class="text-xs font-bold uppercase text-amber-800 mb-2">Upcoming / Overdue Task Deadlines ({{ $urgentTaskList->count() }})</h3>
        <div class="space-y-1.5 text-xs">
            @foreach($urgentTaskList->take(3) as $ut)
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 bg-white px-3 py-2 rounded-lg border border-amber-100">
                    <span class="break-words"><strong>{{ $ut->task_code }}</strong> - {{ $ut->title }} ({{ $ut->staff->name ?? '' }})</span>
                    <span class="font-semibold text-amber-700 shrink-0">{{ $ut->deadline->format('d-M-Y') }}</span>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 mb-6 sm:mb-8">
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Total Clients</p>
        <p class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">{{ $totalClients }}</p>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Active Staff</p>
        <p class="text-xl sm:text-2xl font-bold text-indigo-600 mt-1">{{ $totalStaff }}</p>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Total Revenue</p>
        <p class="text-xl sm:text-2xl font-bold text-emerald-600 mt-1 break-all sm:break-normal">₹{{ number_format($totalRevenue, 2) }}</p>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Pending Payments</p>
        <p class="text-xl sm:text-2xl font-bold text-amber-600 mt-1 break-all sm:break-normal">₹{{ number_format($pendingAmount, 2) }}</p>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 sm:col-span-2 md:col-span-1">
        <p class="text-xs font-semibold text-slate-500 uppercase">Overdue Invoices</p>
        <p class="text-xl sm:text-2xl font-bold text-rose-600 mt-1">{{ $overdueInvoices }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6 mb-6 sm:mb-8">
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">1. Client Status Analysis</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart1"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">2. Monthly Revenue Analysis</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart2"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">3. Payment Status (Received vs Pending vs Overdue)</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart3"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">4. Department-wise Tasks</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart4"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">5. Task Status Analysis</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart5"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">6. Staff Performance (Completed vs Pending)</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart6"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">7. Client-wise Outstanding Amount</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart7"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">8. Service-wise Revenue</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart8"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">9. On-time Task Completion</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart9"></canvas></div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 mb-3">10. Monthly Task Completion Trend</h3>
        <div class="relative h-56 sm:h-64 w-full"><canvas id="chart10"></canvas></div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <h3 class="text-base font-bold text-slate-800 mb-4">Recent Tasks</h3>
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="py-2.5 px-3">Task</th>
                            <th class="py-2.5 px-3">Client</th>
                            <th class="py-2.5 px-3">Staff</th>
                            <th class="py-2.5 px-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentTasks as $task)
                        <tr>
                            <td class="py-2.5 px-3 font-medium">
                                <a href="{{ route('tasks.show', $task) }}" class="text-indigo-600 hover:underline">{{ $task->title }}</a>
                            </td>
                            <td class="py-2.5 px-3">{{ $task->client->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">{{ $task->staff->name ?? '-' }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $task->status === 'Completed' ? 'bg-emerald-100 text-emerald-700' : ($task->status === 'In Progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $task->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <h3 class="text-base font-bold text-slate-800 mb-4">Upcoming & Pending Invoices</h3>
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="py-2.5 px-3">Invoice</th>
                            <th class="py-2.5 px-3">Client</th>
                            <th class="py-2.5 px-3">Pending</th>
                            <th class="py-2.5 px-3">Due Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($upcomingInvoices as $inv)
                        <tr>
                            <td class="py-2.5 px-3 font-medium">{{ $inv->invoice_code }}</td>
                            <td class="py-2.5 px-3">{{ $inv->client->name ?? '-' }}</td>
                            <td class="py-2.5 px-3 text-rose-600 font-semibold">₹{{ number_format($inv->pending_amount, 2) }}</td>
                            <td class="py-2.5 px-3">{{ $inv->due_date->format('d-M-Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
const commonOpts = { responsive: true, maintainAspectRatio: false };

new Chart(document.getElementById('chart1'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_keys($clientStatusData)) !!},
        datasets: [{
            data: {!! json_encode(array_values($clientStatusData)) !!},
            backgroundColor: ['#10b981', '#f59e0b', '#6366f1', '#ef4444']
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart2'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($monthlyRevenueData)) !!},
        datasets: [{
            label: 'Revenue (₹)',
            data: {!! json_encode(array_values($monthlyRevenueData)) !!},
            backgroundColor: '#6366f1'
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart3'), {
    type: 'pie',
    data: {
        labels: {!! json_encode(array_keys($paymentStatusData)) !!},
        datasets: [{
            data: {!! json_encode(array_values($paymentStatusData)) !!},
            backgroundColor: ['#10b981', '#f59e0b', '#ef4444']
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart4'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($deptTaskLabels) !!},
        datasets: [{
            label: 'Tasks Assigned',
            data: {!! json_encode($deptTaskCounts) !!},
            backgroundColor: '#0ea5e9'
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart5'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($taskStatusData)) !!},
        datasets: [{
            label: 'Number of Tasks',
            data: {!! json_encode(array_values($taskStatusData)) !!},
            backgroundColor: ['#10b981', '#3b82f6', '#f59e0b']
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart6'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($staffNames) !!},
        datasets: [
            { label: 'Completed', data: {!! json_encode($staffCompletedTasks) !!}, backgroundColor: '#10b981' },
            { label: 'Pending/In Progress', data: {!! json_encode($staffPendingTasks) !!}, backgroundColor: '#f59e0b' }
        ]
    },
    options: { ...commonOpts, scales: { x: { stacked: true }, y: { stacked: true } } }
});

new Chart(document.getElementById('chart7'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($clientOutstandingLabels) !!},
        datasets: [{
            label: 'Pending Amount (₹)',
            data: {!! json_encode($clientOutstandingValues) !!},
            backgroundColor: '#f43f5e'
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart8'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_keys($serviceRevenue)) !!},
        datasets: [{
            data: {!! json_encode(array_values($serviceRevenue)) !!},
            backgroundColor: ['#8b5cf6', '#ec4899', '#14b8a6', '#f97316']
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart9'), {
    type: 'pie',
    data: {
        labels: ['On Time', 'Completed Late', 'Overdue Open'],
        datasets: [{
            data: [{{ $onTimeTasks }}, {{ $lateTasks }}, {{ $overdueOpenTasks }}],
            backgroundColor: ['#10b981', '#f59e0b', '#ef4444']
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart10'), {
    type: 'line',
    data: {
        labels: {!! json_encode(array_keys($monthlyTasksTrend)) !!},
        datasets: [{
            label: 'Completed Tasks',
            data: {!! json_encode(array_values($monthlyTasksTrend)) !!},
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.2)',
            fill: true,
            tension: 0.3
        }]
    },
    options: commonOpts
});
</script>
@endsection