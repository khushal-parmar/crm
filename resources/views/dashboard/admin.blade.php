@extends('layouts.app')

@section('content')
@if(auth()->check() && auth()->user()->isCompanySuperAdmin() && auth()->user()->company)
    @php
        $myCompany = auth()->user()->company;
        $myPending = $myCompany->pending_amount;
        $expiryReminder = $myCompany->expiry_reminder;
    @endphp

    <div class="space-y-3 mb-6">
        @if($expiryReminder)
            @php
                $bannerStyle = match($expiryReminder['level']) {
                    'critical' => 'bg-rose-600 text-white border-rose-700',
                    'danger' => 'bg-rose-50 text-rose-900 border-rose-200',
                    'warning' => 'bg-amber-50 text-amber-900 border-amber-200',
                    default => 'bg-sky-50 text-sky-900 border-sky-200',
                };
                $badgeStyle = $expiryReminder['level'] === 'critical'
                    ? 'bg-white/20 text-white'
                    : 'bg-white border border-slate-200/80 text-slate-800';
            @endphp
            <div class="p-4 rounded-2xl border shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 {{ $bannerStyle }}">
                <div>
                    <p class="text-sm font-extrabold">{{ $expiryReminder['title'] }}</p>
                    <p class="text-xs opacity-90 mt-0.5">{{ $expiryReminder['message'] }}</p>
                </div>
                <span class="px-3 py-1 rounded-xl text-xs font-bold shrink-0 w-fit {{ $badgeStyle }}">
                    Expiry: {{ $myCompany->subscription_end->format('d M Y') }}
                </span>
            </div>
        @endif

        @if($myPending > 0)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-sm font-extrabold">Payment Reminder: ₹{{ number_format($myPending, 2) }} Pending</p>
                    <p class="text-xs text-amber-800 mt-0.5">
                        Total CRM Price: ₹{{ number_format($myCompany->plan_price, 2) }} | Paid: ₹{{ number_format($myCompany->paid_amount, 2) }} | Remaining: ₹{{ number_format($myPending, 2) }}
                    </p>
                </div>
                <span class="px-3 py-1.5 rounded-xl bg-amber-200/70 text-amber-950 text-xs font-bold shrink-0 w-fit">
                    Due Soon
                </span>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-2xs grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Plan</span>
                <span class="font-extrabold text-slate-900 text-sm">{{ $myCompany->plan_name }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Total CRM Price</span>
                <span class="font-extrabold text-slate-900 text-sm">₹{{ number_format($myCompany->plan_price, 2) }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase text-emerald-600 block">Paid Amount</span>
                <span class="font-extrabold text-emerald-700 text-sm">₹{{ number_format($myCompany->paid_amount, 2) }}</span>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase text-rose-500 block">Pending</span>
                <span class="font-extrabold text-sm {{ $myPending > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                    {{ $myPending > 0 ? '₹' . number_format($myPending, 2) : 'Fully Paid' }}
                </span>
            </div>
        </div>
    </div>
@endif

<div class="mb-6 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
    <div class="flex items-center gap-3.5">
        <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">CRM Analytics & Main Dashboard</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Real-time overview of clients, revenue, staff workload, and performance</p>
        </div>
    </div>

    <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 bg-white p-3 rounded-2xl shadow-2xs border border-slate-200/80 w-full xl:w-auto">
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:w-auto">
                <input type="date" name="from_date" value="{{ $fromDate }}" class="w-full text-xs sm:text-sm border border-slate-200 rounded-xl px-3 py-2 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
            </div>
            <span class="text-slate-400 text-xs font-semibold">to</span>
            <div class="relative flex-1 sm:w-auto">
                <input type="date" name="to_date" value="{{ $toDate }}" class="w-full text-xs sm:text-sm border border-slate-200 rounded-xl px-3 py-2 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
            </div>
        </div>
        <div class="flex gap-2 w-full sm:w-auto">
            <button type="submit" class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs shadow-indigo-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                </svg>
                <span>Filter</span>
            </button>
            @if($fromDate || $toDate)
                <a href="{{ route('dashboard') }}" class="flex-1 sm:flex-none inline-flex items-center justify-center px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold rounded-xl transition">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

@if($overdueInvoiceList->count() > 0 || $urgentTaskList->count() > 0)
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5 mb-6">
    @if($overdueInvoiceList->count() > 0)
    <div class="bg-rose-50/70 border border-rose-200/80 rounded-2xl p-4 sm:p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-rose-800">Overdue Payment Alerts</h3>
            </div>
            <span class="px-2 py-0.5 rounded-full bg-rose-600 text-white text-[11px] font-bold">{{ $overdueInvoiceList->count() }}</span>
        </div>
        <div class="space-y-2 text-xs">
            @foreach($overdueInvoiceList->take(3) as $ov)
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 bg-white px-3.5 py-2.5 rounded-xl border border-rose-100 shadow-2xs">
                    <span class="break-words text-slate-700">
                        <strong class="text-slate-900">{{ $ov->invoice_code }}</strong> - {{ $ov->client->name ?? '' }}
                        <span class="text-slate-400">(Due: {{ $ov->due_date->format('d-M') }})</span>
                    </span>
                    <span class="font-extrabold text-rose-600 shrink-0">₹{{ number_format($ov->pending_amount, 2) }}</span>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($urgentTaskList->count() > 0)
    <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-4 sm:p-5 shadow-2xs">
        <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-900">Upcoming / Overdue Task Deadlines</h3>
            </div>
            <span class="px-2 py-0.5 rounded-full bg-amber-600 text-white text-[11px] font-bold">{{ $urgentTaskList->count() }}</span>
        </div>
        <div class="space-y-2 text-xs">
            @foreach($urgentTaskList->take(3) as $ut)
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 bg-white px-3.5 py-2.5 rounded-xl border border-amber-100 shadow-2xs">
                    <span class="break-words text-slate-700">
                        <strong class="text-slate-900">{{ $ut->task_code }}</strong> - {{ $ut->title }}
                        <span class="text-slate-400">({{ $ut->staff->name ?? '' }})</span>
                    </span>
                    <span class="font-bold text-amber-700 shrink-0">{{ $ut->deadline->format('d-M-Y') }}</span>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6 sm:mb-8">
    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Clients</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalClients }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Active Staff</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $totalStaff }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Revenue</p>
            <p class="text-xl sm:text-2xl font-extrabold text-emerald-600 mt-1 truncate">₹{{ number_format($totalRevenue, 2) }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pending Payments</p>
            <p class="text-xl sm:text-2xl font-extrabold text-amber-600 mt-1 truncate">₹{{ number_format($pendingAmount, 2) }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3 sm:col-span-2 lg:col-span-1">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Overdue Invoices</p>
            <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ $overdueInvoices }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 mb-6 sm:mb-8">
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">1. Client Status Analysis</h3>
            <span class="text-[11px] font-semibold text-slate-400">Distribution</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart1"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">2. Monthly Revenue Analysis</h3>
            <span class="text-[11px] font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md">INR</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart2"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">3. Payment Status (Received vs Pending vs Overdue)</h3>
            <span class="text-[11px] font-semibold text-slate-400">Collection</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart3"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">4. Department-wise Tasks</h3>
            <span class="text-[11px] font-semibold text-slate-400">Workload</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart4"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">5. Task Status Analysis</h3>
            <span class="text-[11px] font-semibold text-slate-400">Progress</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart5"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">6. Staff Performance (Completed vs Pending)</h3>
            <span class="text-[11px] font-semibold text-slate-400">Team Output</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart6"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">7. Client-wise Outstanding Amount</h3>
            <span class="text-[11px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">Receivables</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart7"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">8. Service-wise Revenue</h3>
            <span class="text-[11px] font-semibold text-slate-400">Packages</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart8"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">9. On-time Task Completion</h3>
            <span class="text-[11px] font-semibold text-slate-400">SLA Metrics</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart9"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden min-w-0">
        <div class="px-5 py-3.5 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">10. Monthly Task Completion Trend</h3>
            <span class="text-[11px] font-semibold text-slate-400">Velocity</span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="relative h-56 sm:h-64 w-full"><canvas id="chart10"></canvas></div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Recent Tasks</h3>
                    <p class="text-[11px] text-slate-500">Latest assigned tasks across teams</p>
                </div>
            </div>
            <a href="{{ route('tasks.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">View All</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Task</th>
                        <th class="py-3 px-4">Client</th>
                        <th class="py-3 px-4">Staff</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentTasks as $task)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3 px-4 font-bold">
                            <a href="{{ route('tasks.show', $task) }}" class="text-indigo-600 hover:underline">{{ $task->title }}</a>
                        </td>
                        <td class="py-3 px-4 text-slate-700 font-medium">{{ $task->client->name ?? '-' }}</td>
                        <td class="py-3 px-4 text-slate-600">{{ $task->staff->name ?? '-' }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $task->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' : ($task->status === 'In Progress' ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20') }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $task->status === 'Completed' ? 'bg-emerald-500' : ($task->status === 'In Progress' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                                {{ $task->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-xs text-slate-400">No recent tasks found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Upcoming & Pending Invoices</h3>
                    <p class="text-[11px] text-slate-500">Outstanding client balances due soon</p>
                </div>
            </div>
            <a href="{{ route('invoices.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">View All</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3 px-4">Invoice</th>
                        <th class="py-3 px-4">Client</th>
                        <th class="py-3 px-4">Pending</th>
                        <th class="py-3 px-4">Due Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($upcomingInvoices as $inv)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs">
                                {{ $inv->invoice_code }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-medium text-slate-700">{{ $inv->client->name ?? '-' }}</td>
                        <td class="py-3 px-4 text-rose-600 font-bold">₹{{ number_format($inv->pending_amount, 2) }}</td>
                        <td class="py-3 px-4 text-xs text-slate-500 font-medium">{{ $inv->due_date->format('d-M-Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-xs text-slate-400">No pending invoices found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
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
            backgroundColor: '#6366f1',
            borderRadius: 6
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
            backgroundColor: '#0ea5e9',
            borderRadius: 6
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
            backgroundColor: ['#10b981', '#3b82f6', '#f59e0b'],
            borderRadius: 6
        }]
    },
    options: commonOpts
});

new Chart(document.getElementById('chart6'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($staffNames) !!},
        datasets: [
            { label: 'Completed', data: {!! json_encode($staffCompletedTasks) !!}, backgroundColor: '#10b981', borderRadius: 4 },
            { label: 'Pending/In Progress', data: {!! json_encode($staffPendingTasks) !!}, backgroundColor: '#f59e0b', borderRadius: 4 }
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
            backgroundColor: '#f43f5e',
            borderRadius: 6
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
            backgroundColor: 'rgba(99, 102, 241, 0.15)',
            fill: true,
            tension: 0.35
        }]
    },
    options: commonOpts
});
</script>
@endsection