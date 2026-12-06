<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Portal - {{ $client->company_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">
    <header class="bg-slate-900 text-white sticky top-0 z-30 shadow-md border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-0 sm:h-16 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <div class="w-9 h-9 rounded-lg bg-indigo-600 flex items-center justify-center font-bold text-white text-base shadow shrink-0">
                    {{ strtoupper(substr($client->company_name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h1 class="text-sm sm:text-lg font-bold tracking-tight text-white truncate">{{ $client->company_name }}</h1>
                        <span class="hidden sm:inline-block px-2 py-0.5 text-[11px] font-semibold rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 shrink-0">
                            {{ $client->client_code }}
                        </span>
                    </div>
                    <p class="text-[11px] sm:text-xs text-slate-400 truncate">Welcome back, {{ $client->name }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 ml-auto">
                <div class="relative">
                    <button type="button" onclick="document.getElementById('clientNotifDrop').classList.toggle('hidden')" class="relative p-2 text-slate-300 hover:bg-slate-800 rounded-full focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 w-4 h-4 bg-rose-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div id="clientNotifDrop" class="hidden absolute right-0 mt-2 w-72 sm:w-80 bg-white text-slate-800 rounded-xl shadow-lg border border-slate-200 z-50 overflow-hidden">
                        <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-700 uppercase">Updates</span>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('client.notifications.read') }}">
                                    @csrf
                                    <button type="submit" class="text-xs text-indigo-600 font-semibold hover:underline">Mark read</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
                            @forelse($notifications as $notif)
                                <div class="px-4 py-3 {{ !$notif->is_read ? 'bg-indigo-50/40' : '' }}">
                                    <p class="text-xs font-bold text-slate-900">{{ $notif->title }}</p>
                                    <p class="text-xs text-slate-600 mt-0.5">{{ $notif->message }}</p>
                                    <p class="text-[10px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">No updates yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a href="{{ route('client.profile') }}" class="px-2.5 sm:px-3 py-1.5 sm:py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold rounded-lg transition">
                    Profile
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 sm:px-4 py-1.5 sm:py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-8 space-y-6 sm:space-y-8">
        @if(session('success'))
            <div class="p-3.5 sm:p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-xl text-xs sm:text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gradient-to-r from-indigo-600 to-slate-900 rounded-2xl p-5 sm:p-8 text-white shadow-lg flex flex-col md:flex-row md:items-center md:justify-between gap-5 sm:gap-6">
            <div>
                <p class="text-xs uppercase tracking-wider text-indigo-200 font-semibold">Subscribed Service Plan</p>
                <h2 class="text-xl sm:text-3xl font-bold mt-1">{{ $client->package->name ?? 'Custom Enterprise Plan' }}</h2>
                <p class="text-xs sm:text-sm text-indigo-100 mt-2 leading-relaxed">
                    Category: <span class="font-semibold">{{ $client->package->category ?? 'All Services' }}</span>
                    @if($client->package)
                        <span class="hidden sm:inline">&bull;</span><br class="sm:hidden"> Billing: <span class="font-semibold">{{ $client->package->billing_type }} (₹{{ number_format($client->package->price) }})</span>
                    @endif
                </p>
            </div>

            @php
                $totalTasksCount = $client->tasks->count();
                $progressPercent = $totalTasksCount > 0 ? round(($completedTasks / $totalTasksCount) * 100) : 0;
            @endphp

            <div class="bg-white/10 backdrop-blur-sm border border-white/15 rounded-xl p-4 w-full md:w-72 shrink-0">
                <div class="flex justify-between text-xs font-semibold mb-2">
                    <span class="text-indigo-100">Overall Work Progress</span>
                    <span class="text-white">{{ $progressPercent }}%</span>
                </div>
                <div class="w-full bg-slate-800/70 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-emerald-400 h-2.5 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                </div>
                <p class="text-[11px] text-indigo-200 mt-2">{{ $completedTasks }} of {{ $totalTasksCount }} tasks completed</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Billed</p>
                    <span class="p-1.5 sm:p-2 bg-slate-100 text-slate-600 rounded-lg text-[11px] sm:text-xs font-bold">INR</span>
                </div>
                <p class="text-xl sm:text-2xl font-bold text-slate-900 mt-2 sm:mt-3 break-all sm:break-normal">₹{{ number_format($totalBilled, 2) }}</p>
                <p class="text-xs text-slate-400 mt-1">Across {{ $client->invoices->count() }} invoice(s)</p>
            </div>

            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Amount Paid</p>
                    <span class="p-1.5 sm:p-2 bg-emerald-50 text-emerald-600 rounded-lg text-[11px] sm:text-xs font-bold">PAID</span>
                </div>
                <p class="text-xl sm:text-2xl font-bold text-emerald-600 mt-2 sm:mt-3 break-all sm:break-normal">₹{{ number_format($totalPaid, 2) }}</p>
                <p class="text-xs text-slate-400 mt-1">Verified payments received</p>
            </div>

            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Outstanding Due</p>
                    <span class="p-1.5 sm:p-2 bg-rose-50 text-rose-600 rounded-lg text-[11px] sm:text-xs font-bold">DUE</span>
                </div>
                <p class="text-xl sm:text-2xl font-bold text-rose-600 mt-2 sm:mt-3 break-all sm:break-normal">₹{{ number_format($totalPending, 2) }}</p>
                <p class="text-xs text-slate-400 mt-1">Remaining payable balance</p>
            </div>

            <div class="bg-white p-4 sm:p-6 rounded-2xl shadow-sm border border-slate-200/80">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Active Tasks</p>
                    <span class="p-1.5 sm:p-2 bg-indigo-50 text-indigo-600 rounded-lg text-[11px] sm:text-xs font-bold">WORK</span>
                </div>
                <p class="text-xl sm:text-2xl font-bold text-indigo-600 mt-2 sm:mt-3">{{ $activeTasks }} Active</p>
                <p class="text-xs text-slate-400 mt-1">{{ $completedTasks }} completed tasks</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="border-b border-slate-200 px-3 sm:px-6 pt-3 sm:pt-4 flex overflow-x-auto whitespace-nowrap gap-1 sm:gap-2 bg-slate-50/70">
                <button type="button" onclick="switchTab('work')" id="tab-btn-work" class="tab-btn px-3 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold border-b-2 border-indigo-600 text-indigo-600 transition shrink-0">
                    Project Work & Deliverables ({{ $client->tasks->count() }})
                </button>
                <button type="button" onclick="switchTab('invoices')" id="tab-btn-invoices" class="tab-btn px-3 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition shrink-0">
                    Invoices & Billing ({{ $client->invoices->count() }})
                </button>
                <button type="button" onclick="switchTab('payments')" id="tab-btn-payments" class="tab-btn px-3 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition shrink-0">
                    Payment History & Receipts
                </button>
                <button type="button" onclick="switchTab('team')" id="tab-btn-team" class="tab-btn px-3 sm:px-4 py-2.5 text-xs sm:text-sm font-semibold border-b-2 border-transparent text-slate-500 hover:text-slate-800 transition shrink-0">
                    Dedicated Team ({{ $client->assignments->count() }})
                </button>
            </div>

            <div id="tab-work" class="tab-panel p-4 sm:p-6">
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                        <table class="min-w-full text-sm text-left">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-xs whitespace-nowrap">
                                <tr>
                                    <th class="py-3.5 px-3 sm:px-4 rounded-l-lg">Task ID</th>
                                    <th class="py-3.5 px-3 sm:px-4">Work Details</th>
                                    <th class="py-3.5 px-3 sm:px-4">Specialist</th>
                                    <th class="py-3.5 px-3 sm:px-4">Deadline</th>
                                    <th class="py-3.5 px-3 sm:px-4">Status</th>
                                    <th class="py-3.5 px-3 sm:px-4 rounded-r-lg">Deliverables & Your Approval</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($client->tasks as $task)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 px-3 sm:px-4 font-bold text-slate-700 whitespace-nowrap">{{ $task->task_code }}</td>
                                    <td class="py-4 px-3 sm:px-4 min-w-[180px]">
                                        <div class="font-semibold text-slate-900">{{ $task->title }}</div>
                                        @if($task->description)
                                            <div class="text-xs text-slate-500 mt-0.5">{{ $task->description }}</div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-3 sm:px-4 whitespace-nowrap">
                                        <div class="font-medium text-slate-800">{{ $task->staff->name ?? '-' }}</div>
                                        <div class="text-xs text-slate-400">{{ $task->staff->designation ?? '' }}</div>
                                    </td>
                                    <td class="py-4 px-3 sm:px-4 text-slate-600 whitespace-nowrap">{{ $task->deadline->format('d M, Y') }}</td>
                                    <td class="py-4 px-3 sm:px-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $task->status === 'Completed' ? 'bg-emerald-100 text-emerald-700' : ($task->status === 'In Progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                            {{ $task->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-3 sm:px-4 space-y-3 min-w-[260px]">
                                        @forelse($task->submissions as $sub)
                                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs space-y-2">
                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    @if($sub->file_path)
                                                        <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="text-indigo-600 font-semibold hover:underline break-all">
                                                            Download: {{ $sub->file_name }}
                                                        </a>
                                                    @endif
                                                    @if($sub->work_link)
                                                        <a href="{{ $sub->work_link }}" target="_blank" class="text-emerald-600 font-semibold hover:underline">
                                                            Open Live Link
                                                        </a>
                                                    @endif
                                                    <span class="px-2 py-0.5 rounded font-semibold {{ $sub->client_status === 'Approved' ? 'bg-emerald-100 text-emerald-700' : ($sub->client_status === 'Changes Requested' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                                        {{ $sub->client_status }}
                                                    </span>
                                                </div>

                                                <form method="POST" action="{{ route('client.submissions.feedback', $sub) }}" class="flex flex-col sm:flex-row gap-2 pt-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <select name="client_status" class="border border-slate-300 rounded px-2 py-1.5 sm:py-1 text-xs bg-white">
                                                        <option value="Approved" {{ $sub->client_status === 'Approved' ? 'selected' : '' }}>Approve Work</option>
                                                        <option value="Changes Requested" {{ $sub->client_status === 'Changes Requested' ? 'selected' : '' }}>Request Changes</option>
                                                    </select>
                                                    <input type="text" name="client_feedback" value="{{ $sub->client_feedback }}" placeholder="Add feedback note..." class="flex-1 border border-slate-300 rounded px-2 py-1.5 sm:py-1 text-xs">
                                                    <button type="submit" class="px-3 py-1.5 sm:py-1 bg-slate-800 text-white rounded text-xs font-semibold hover:bg-slate-700 transition">Submit</button>
                                                </form>
                                            </div>
                                        @empty
                                            <span class="text-xs text-slate-400 italic">Work in progress...</span>
                                        @endforelse
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-400">No project tasks assigned yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="tab-invoices" class="tab-panel p-4 sm:p-6 hidden">
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                        <table class="min-w-full text-sm text-left whitespace-nowrap">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                                <tr>
                                    <th class="py-3.5 px-3 sm:px-4 rounded-l-lg">Invoice ID</th>
                                    <th class="py-3.5 px-3 sm:px-4">Invoice Date</th>
                                    <th class="py-3.5 px-3 sm:px-4">Due Date</th>
                                    <th class="py-3.5 px-3 sm:px-4">Total Billed</th>
                                    <th class="py-3.5 px-3 sm:px-4">Paid</th>
                                    <th class="py-3.5 px-3 sm:px-4">Balance Due</th>
                                    <th class="py-3.5 px-3 sm:px-4">Status</th>
                                    <th class="py-3.5 px-3 sm:px-4 text-right rounded-r-lg">Invoice PDF</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($client->invoices as $inv)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 px-3 sm:px-4 font-bold text-slate-800">{{ $inv->invoice_code }}</td>
                                    <td class="py-4 px-3 sm:px-4 text-slate-600">{{ $inv->invoice_date->format('d M, Y') }}</td>
                                    <td class="py-4 px-3 sm:px-4 text-slate-600">{{ $inv->due_date->format('d M, Y') }}</td>
                                    <td class="py-4 px-3 sm:px-4 font-semibold text-slate-900">₹{{ number_format($inv->total_amount, 2) }}</td>
                                    <td class="py-4 px-3 sm:px-4 font-semibold text-emerald-600">₹{{ number_format($inv->paid_amount, 2) }}</td>
                                    <td class="py-4 px-3 sm:px-4 font-bold text-rose-600">₹{{ number_format($inv->pending_amount, 2) }}</td>
                                    <td class="py-4 px-3 sm:px-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $inv->status === 'Paid' ? 'bg-emerald-100 text-emerald-700' : ($inv->status === 'Partially Paid' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                            {{ $inv->status }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-3 sm:px-4 text-right">
                                        <a href="{{ route('client.invoices.pdf', $inv) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                                            Download PDF
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="py-10 text-center text-slate-400">No invoices generated yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="tab-payments" class="tab-panel p-4 sm:p-6 hidden">
                <div class="overflow-x-auto -mx-4 sm:mx-0">
                    <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                        <table class="min-w-full text-sm text-left whitespace-nowrap">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                                <tr>
                                    <th class="py-3.5 px-3 sm:px-4 rounded-l-lg">Payment ID</th>
                                    <th class="py-3.5 px-3 sm:px-4">Invoice Ref</th>
                                    <th class="py-3.5 px-3 sm:px-4">Payment Date</th>
                                    <th class="py-3.5 px-3 sm:px-4">Method</th>
                                    <th class="py-3.5 px-3 sm:px-4">Amount Paid</th>
                                    <th class="py-3.5 px-3 sm:px-4 text-right rounded-r-lg">Receipt</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @php $hasPayments = false; @endphp
                                @foreach($client->invoices as $inv)
                                    @foreach($inv->payments as $pay)
                                    @php $hasPayments = true; @endphp
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-4 px-3 sm:px-4 font-bold text-slate-800">{{ $pay->payment_code }}</td>
                                        <td class="py-4 px-3 sm:px-4 font-medium text-indigo-600">{{ $inv->invoice_code }}</td>
                                        <td class="py-4 px-3 sm:px-4 text-slate-600">{{ $pay->payment_date->format('d M, Y') }}</td>
                                        <td class="py-4 px-3 sm:px-4">
                                            <span class="px-2.5 py-1 bg-slate-100 text-slate-700 rounded-md text-xs font-medium">{{ $pay->method }}</span>
                                        </td>
                                        <td class="py-4 px-3 sm:px-4 font-bold text-emerald-600">₹{{ number_format($pay->amount_paid, 2) }}</td>
                                        <td class="py-4 px-3 sm:px-4 text-right">
                                            <a href="{{ route('client.payments.receipt', $pay) }}" class="inline-flex items-center px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition">
                                                Receipt PDF
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                @endforeach
                                @if(!$hasPayments)
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-400">No payment transactions recorded yet.</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="tab-team" class="tab-panel p-4 sm:p-6 hidden">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    @forelse($client->assignments as $assign)
                    <div class="p-4 sm:p-5 rounded-xl border border-slate-200 bg-slate-50/60 flex items-start gap-3.5 sm:gap-4">
                        <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm sm:text-base shrink-0">
                            {{ strtoupper(substr($assign->staff->name ?? 'S', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-900 truncate">{{ $assign->staff->name ?? '-' }}</h3>
                            <p class="text-xs font-semibold text-indigo-600 mt-0.5">{{ $assign->work_type }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $assign->staff->designation ?? '' }} &bull; {{ $assign->staff->department->name ?? '' }}</p>
                            @if($assign->staff->email)
                                <p class="text-xs text-slate-400 mt-2 truncate">{{ $assign->staff->email }}</p>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="col-span-1 sm:col-span-2 lg:col-span-3 py-10 text-center text-slate-400">No dedicated team members assigned yet.</div>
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
                btn.classList.remove('border-indigo-600', 'text-indigo-600');
                btn.classList.add('border-transparent', 'text-slate-500');
            });
            document.getElementById('tab-' + tabName).classList.remove('hidden');
            const activeBtn = document.getElementById('tab-btn-' + tabName);
            activeBtn.classList.remove('border-transparent', 'text-slate-500');
            activeBtn.classList.add('border-indigo-600', 'text-indigo-600');
        }
    </script>
</body>
</html>