<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Portal - {{ $client->company_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F8FAFC] text-slate-800 font-sans antialiased selection:bg-indigo-100 selection:text-indigo-700">
    <header class="bg-white/85 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center font-extrabold text-white text-sm shadow-sm shadow-indigo-200 shrink-0">
                    {{ strtoupper(substr($client->company_name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 class="text-sm sm:text-base font-extrabold tracking-tight text-slate-900 truncate">{{ $client->company_name }}</h1>
                        <span class="hidden sm:inline-flex items-center px-2 py-0.5 text-[11px] font-bold rounded-md bg-indigo-50 text-indigo-700 border border-indigo-100 shrink-0">
                            {{ $client->client_code }}
                        </span>
                    </div>
                    <p class="text-[11px] sm:text-xs text-slate-500 truncate">Welcome back, {{ $client->name }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-2.5 ml-auto">
                <div class="relative">
                    <button type="button" onclick="document.getElementById('clientNotifDrop').classList.toggle('hidden')" class="relative p-2 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/70 rounded-xl focus:outline-none transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-4 h-4 bg-rose-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-white">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div id="clientNotifDrop" class="hidden absolute right-0 mt-2.5 w-80 sm:w-96 bg-white text-slate-800 rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 z-50 overflow-hidden">
                        <div class="px-4 py-3 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Updates</span>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('client.notifications.read') }}">
                                    @csrf
                                    <button type="submit" class="text-xs text-indigo-600 font-semibold hover:text-indigo-700">Mark read</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            @forelse($notifications as $notif)
                                <div class="px-4 py-3 {{ !$notif->is_read ? 'bg-indigo-50/40' : '' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-xs font-bold text-slate-900">{{ $notif->title }}</p>
                                        @if(!$notif->is_read)
                                            <span class="w-2 h-2 rounded-full bg-indigo-600 mt-1 shrink-0"></span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $notif->message }}</p>
                                    <p class="text-[11px] text-slate-400 mt-1.5">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">No updates yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a href="{{ route('client.profile') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/80 text-xs font-semibold rounded-xl transition">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="hidden sm:inline">Profile</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold rounded-xl transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs sm:text-sm font-medium flex items-center gap-3 shadow-2xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-2xl p-5 sm:p-7 shadow-2xs border border-slate-200/80 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-indigo-50/80 to-transparent rounded-bl-full pointer-events-none"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100 mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Subscribed Service Plan</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $client->package->name ?? 'Custom Enterprise Plan' }}</h2>
                <div class="flex flex-wrap items-center gap-2.5 text-xs sm:text-sm text-slate-500 mt-2">
                    <span class="inline-flex items-center gap-1.5 font-medium text-slate-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                        Category: <strong class="text-slate-900">{{ $client->package->category ?? 'All Services' }}</strong>
                    </span>
                    @if($client->package)
                        <span class="text-slate-300">•</span>
                        <span>Billing: <strong class="text-slate-900">{{ $client->package->billing_type }} (₹{{ number_format($client->package->price) }})</strong></span>
                    @endif
                </div>
            </div>

            @php
                $totalTasksCount = $client->tasks->count();
                $progressPercent = $totalTasksCount > 0 ? round(($completedTasks / $totalTasksCount) * 100) : 0;
            @endphp

            <div class="relative z-10 bg-slate-50/90 border border-slate-200/80 rounded-2xl p-4 sm:p-5 w-full lg:w-80 shrink-0">
                <div class="flex items-center justify-between text-xs font-bold mb-2">
                    <span class="text-slate-600">Overall Work Progress</span>
                    <span class="text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-md">{{ $progressPercent }}%</span>
                </div>
                <div class="w-full bg-slate-200/80 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-600 to-emerald-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                </div>
                <p class="text-[11px] font-medium text-slate-500 mt-2.5 flex items-center justify-between">
                    <span>Deliverables Status</span>
                    <span class="font-bold text-slate-700">{{ $completedTasks }} of {{ $totalTasksCount }} completed</span>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Billed</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1.5 truncate">₹{{ number_format($totalBilled, 2) }}</p>
                    <p class="text-xs text-slate-500 mt-1">Across {{ $client->invoices->count() }} invoice(s)</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Amount Paid</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-emerald-600 mt-1.5 truncate">₹{{ number_format($totalPaid, 2) }}</p>
                    <p class="text-xs text-slate-500 mt-1">Verified payments received</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Outstanding Due</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-rose-600 mt-1.5 truncate">₹{{ number_format($totalPending, 2) }}</p>
                    <p class="text-xs text-slate-500 mt-1">Remaining payable balance</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Active Tasks</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-indigo-600 mt-1.5">{{ $activeTasks }} Active</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $completedTasks }} completed tasks</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
            <div class="border-b border-slate-100 px-4 sm:px-6 pt-3 flex overflow-x-auto whitespace-nowrap gap-2 bg-slate-50/70">
                <button type="button" onclick="switchTab('work')" id="tab-btn-work" class="tab-btn inline-flex items-center gap-2 px-3.5 py-3 text-xs sm:text-sm font-bold border-b-2 border-indigo-600 text-indigo-600 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span>Project Work & Deliverables ({{ $client->tasks->count() }})</span>
                </button>

                <button type="button" onclick="switchTab('invoices')" id="tab-btn-invoices" class="tab-btn inline-flex items-center gap-2 px-3.5 py-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Invoices & Billing ({{ $client->invoices->count() }})</span>
                </button>

                <button type="button" onclick="switchTab('payments')" id="tab-btn-payments" class="tab-btn inline-flex items-center gap-2 px-3.5 py-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Payment History & Receipts</span>
                </button>

                <button type="button" onclick="switchTab('team')" id="tab-btn-team" class="tab-btn inline-flex items-center gap-2 px-3.5 py-3 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Dedicated Team ({{ $client->assignments->count() }})</span>
                </button>
            </div>

            <div id="tab-work" class="tab-panel p-4 sm:p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100 whitespace-nowrap">
                            <tr>
                                <th class="py-3.5 px-4">Task ID</th>
                                <th class="py-3.5 px-4">Work Details</th>
                                <th class="py-3.5 px-4">Specialist</th>
                                <th class="py-3.5 px-4">Deadline</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4">Deliverables & Your Approval</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($client->tasks as $task)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs">
                                        {{ $task->task_code }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 min-w-[200px]">
                                    <div class="font-bold text-slate-900">{{ $task->title }}</div>
                                    @if($task->description)
                                        <div class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $task->description }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-indigo-50 text-indigo-600 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($task->staff->name ?? 'S', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-slate-800">{{ $task->staff->name ?? '-' }}</div>
                                            <div class="text-[11px] text-slate-400">{{ $task->staff->designation ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-600 font-medium whitespace-nowrap">{{ $task->deadline->format('d M, Y') }}</td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $task->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' : ($task->status === 'In Progress' ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20') }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $task->status === 'Completed' ? 'bg-emerald-500' : ($task->status === 'In Progress' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                                        {{ $task->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 space-y-3 min-w-[280px]">
                                    @forelse($task->submissions as $sub)
                                        <div class="p-3.5 rounded-xl bg-slate-50/80 border border-slate-200/80 text-xs space-y-2.5">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                @if($sub->file_path)
                                                    <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-indigo-600 font-bold hover:underline break-all">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                        </svg>
                                                        <span>{{ $sub->file_name }}</span>
                                                    </a>
                                                @endif
                                                @if($sub->work_link)
                                                    <a href="{{ $sub->work_link }}" target="_blank" class="inline-flex items-center gap-1 text-emerald-600 font-bold hover:underline">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                        </svg>
                                                        <span>Open Live Link</span>
                                                    </a>
                                                @endif
                                                <span class="px-2 py-0.5 rounded-md font-bold {{ $sub->client_status === 'Approved' ? 'bg-emerald-100 text-emerald-700' : ($sub->client_status === 'Changes Requested' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                                    {{ $sub->client_status }}
                                                </span>
                                            </div>

                                            <form method="POST" action="{{ route('client.submissions.feedback', $sub) }}" class="flex flex-col sm:flex-row gap-2 pt-1">
                                                @csrf
                                                @method('PATCH')
                                                <select name="client_status" class="border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                                                    <option value="Approved" {{ $sub->client_status === 'Approved' ? 'selected' : '' }}>Approve Work</option>
                                                    <option value="Changes Requested" {{ $sub->client_status === 'Changes Requested' ? 'selected' : '' }}>Request Changes</option>
                                                </select>
                                                <input type="text" name="client_feedback" value="{{ $sub->client_feedback }}" placeholder="Add feedback note..." class="flex-1 border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                                                <button type="submit" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold transition">Submit</button>
                                            </form>
                                        </div>
                                    @empty
                                        <span class="text-xs text-slate-400 italic">Work in progress...</span>
                                    @endforelse
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-xs sm:text-sm text-slate-400">No project tasks assigned yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="tab-invoices" class="tab-panel p-4 sm:p-6 hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left whitespace-nowrap">
                        <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="py-3.5 px-4">Invoice ID</th>
                                <th class="py-3.5 px-4">Invoice Date</th>
                                <th class="py-3.5 px-4">Due Date</th>
                                <th class="py-3.5 px-4">Total Billed</th>
                                <th class="py-3.5 px-4">Paid</th>
                                <th class="py-3.5 px-4">Balance Due</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Invoice PDF</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($client->invoices as $inv)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs">
                                        {{ $inv->invoice_code }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-600 font-medium">{{ $inv->invoice_date->format('d M, Y') }}</td>
                                <td class="py-4 px-4 text-xs text-slate-600 font-medium">{{ $inv->due_date->format('d M, Y') }}</td>
                                <td class="py-4 px-4 font-bold text-slate-900">₹{{ number_format($inv->total_amount, 2) }}</td>
                                <td class="py-4 px-4 font-semibold text-emerald-600">₹{{ number_format($inv->paid_amount, 2) }}</td>
                                <td class="py-4 px-4 font-bold text-rose-600">₹{{ number_format($inv->pending_amount, 2) }}</td>
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $inv->status === 'Paid' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' : ($inv->status === 'Partially Paid' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20') }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $inv->status === 'Paid' ? 'bg-emerald-500' : ($inv->status === 'Partially Paid' ? 'bg-amber-500' : 'bg-rose-500') }}"></span>
                                        {{ $inv->status }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <a href="{{ route('client.invoices.pdf', $inv) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl shadow-2xs transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        <span>Download PDF</span>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-xs sm:text-sm text-slate-400">No invoices generated yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="tab-payments" class="tab-panel p-4 sm:p-6 hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left whitespace-nowrap">
                        <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="py-3.5 px-4">Payment ID</th>
                                <th class="py-3.5 px-4">Invoice Ref</th>
                                <th class="py-3.5 px-4">Payment Date</th>
                                <th class="py-3.5 px-4">Method</th>
                                <th class="py-3.5 px-4">Amount Paid</th>
                                <th class="py-3.5 px-4 text-right">Receipt</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @php $hasPayments = false; @endphp
                            @foreach($client->invoices as $inv)
                                @foreach($inv->payments as $pay)
                                @php $hasPayments = true; @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs">
                                            {{ $pay->payment_code }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 font-bold text-indigo-600">{{ $inv->invoice_code }}</td>
                                    <td class="py-4 px-4 text-xs text-slate-600 font-medium">{{ $pay->payment_date->format('d M, Y') }}</td>
                                    <td class="py-4 px-4">
                                        <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-lg text-xs font-semibold">{{ $pay->method }}</span>
                                    </td>
                                    <td class="py-4 px-4 font-extrabold text-emerald-600">₹{{ number_format($pay->amount_paid, 2) }}</td>
                                    <td class="py-4 px-4 text-right">
                                        <a href="{{ route('client.payments.receipt', $pay) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-2xs transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                            </svg>
                                            <span>Receipt PDF</span>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            @endforeach
                            @if(!$hasPayments)
                            <tr>
                                <td colspan="6" class="py-10 text-center text-xs sm:text-sm text-slate-400">No payment transactions recorded yet.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="tab-team" class="tab-panel p-4 sm:p-6 hidden">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    @forelse($client->assignments as $assign)
                    <div class="p-5 rounded-2xl border border-slate-200/80 bg-slate-50/50 hover:bg-white hover:shadow-sm transition flex items-start gap-4">
                        <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center font-extrabold text-sm shrink-0">
                            {{ strtoupper(substr($assign->staff->name ?? 'S', 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="font-bold text-slate-900 truncate">{{ $assign->staff->name ?? '-' }}</h3>
                            <span class="inline-block px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 text-[11px] font-bold mt-1">{{ $assign->work_type }}</span>
                            <p class="text-xs text-slate-500 mt-1.5">{{ $assign->staff->designation ?? '' }} &bull; {{ $assign->staff->department->name ?? '' }}</p>
                            @if($assign->staff->email)
                                <p class="text-xs text-slate-400 mt-2 flex items-center gap-1.5 truncate">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="truncate">{{ $assign->staff->email }}</span>
                                </p>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="col-span-1 sm:col-span-2 lg:col-span-3 py-10 text-center text-xs sm:text-sm text-slate-400">No dedicated team members assigned yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.add('hidden');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-indigo-600', 'text-indigo-600', 'font-bold');
                btn.classList.add('border-transparent', 'text-slate-500', 'font-semibold');
            });
            document.getElementById('tab-' + tabName).classList.remove('hidden');
            const activeBtn = document.getElementById('tab-btn-' + tabName);
            activeBtn.classList.remove('border-transparent', 'text-slate-500', 'font-semibold');
            activeBtn.classList.add('border-indigo-600', 'text-indigo-600', 'font-bold');
        }
    </script>
</body>
</html>