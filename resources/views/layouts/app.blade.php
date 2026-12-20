<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Workspace</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    @php
        $user = auth()->user();
        $notifications = \App\Models\CrmNotification::where(function ($q) use ($user) {
            $q->where(function ($sub) use ($user) {
                $sub->where('recipient_type', 'staff')->where('recipient_id', $user->id);
            });
            if (in_array($user->role, ['Super Admin', 'Admin', 'Manager'])) {
                $q->orWhere('recipient_type', 'admin_manager');
            }
        })->latest()->take(10)->get();

        $unreadCount = $notifications->where('is_read', false)->count();
        $initials = collect(explode(' ', $user->name))->map(fn($n) => strtoupper(substr($n, 0, 1)))->take(2)->implode('');
        $isSuperAdmin = $user->role === 'Super Admin';
        $isMasterAdmin = $user->isMasterAdmin();
        $hasActiveBranch = session()->has('active_branch_name');
    @endphp

    <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"></div>

    <aside id="sidebarMenu" class="fixed inset-y-0 left-0 z-40 w-[268px] h-screen bg-white border-r border-slate-200/80 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="h-16 px-5 border-b border-slate-100 flex items-center justify-between shrink-0">
            <a href="{{ $isSuperAdmin && !$hasActiveBranch ? route('branches.index') : route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white shadow-sm shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <span class="text-base font-extrabold tracking-tight text-slate-900 block leading-none">NexusCRM</span>
                    <span class="text-[11px] font-medium text-slate-400 mt-1 block">Enterprise Portal</span>
                </div>
            </a>
            <button type="button" onclick="toggleSidebar()" class="lg:hidden p-1.5 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <nav class="p-3.5 space-y-1 text-[13.5px] font-medium flex-1 overflow-y-auto">
            @if($isSuperAdmin)
                <a href="{{ route('branches.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('branches.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('branches.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>All Branches</span>
                </a>
            @endif

            @if($isMasterAdmin)
                <a href="{{ route('companies.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('companies.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('companies.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                    </svg>
                    <span>All Companies</span>
                </a>
            @endif

            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-[18px] h-[18px] {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Dashboard</span>
            </a>

            @if(in_array($user->role, ['Super Admin', 'Admin', 'Manager']))
                <div class="pt-4 pb-1.5 px-3.5 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Clients &amp; Billing</div>

                <a href="{{ route('clients.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('clients.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('clients.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Clients</span>
                </a>

                <a href="{{ route('assignments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('assignments.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('assignments.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span>Assignments</span>
                </a>

                <a href="{{ route('invoices.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('invoices.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('invoices.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Invoices &amp; Billing</span>
                </a>

                <a href="{{ route('payments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('payments.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('payments.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Payments</span>
                </a>
            @endif

            @if(in_array($user->role, ['Super Admin', 'Admin', 'Manager']))
                <div class="pt-4 pb-1.5 px-3.5 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Organization</div>

                <a href="{{ route('work.admin') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('work.admin*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('work.admin*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Work &amp; Salary Logs</span>
                </a>
            @endif

            @if(in_array($user->role, ['Super Admin', 'Admin']))
                <a href="{{ route('staff.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('staff.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('staff.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                    <span>Staff &amp; Onboarding</span>
                </a>

                <a href="{{ route('departments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('departments.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('departments.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Departments</span>
                </a>

                <a href="{{ route('packages.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('packages.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-[18px] h-[18px] {{ request()->routeIs('packages.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Service Packages</span>
                </a>
            @endif

            <div class="pt-4 pb-1.5 px-3.5 text-[11px] font-bold tracking-wider text-slate-400 uppercase">Workspace</div>

            <a href="{{ route('work.staff') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('work.staff') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-[18px] h-[18px] {{ request()->routeIs('work.staff') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>My Work &amp; Attendance</span>
            </a>

            <a href="{{ route('tasks.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('tasks.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-[18px] h-[18px] {{ request()->routeIs('tasks.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                <span>Tasks</span>
            </a>

            <a href="{{ route('submissions.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('submissions.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-[18px] h-[18px] {{ request()->routeIs('submissions.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                <span>Work Submissions</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all {{ request()->routeIs('profile.*') ? 'bg-indigo-50 text-indigo-700 font-semibold shadow-2xs ring-1 ring-indigo-600/15' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-[18px] h-[18px] {{ request()->routeIs('profile.*') ? 'text-indigo-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Profile &amp; KYC</span>
            </a>
        </nav>

        <div class="p-3.5 border-t border-slate-100 bg-slate-50/70 shrink-0">
            <div class="flex items-center gap-3 px-2 py-1.5 mb-2">
                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0">
                    {{ $initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-slate-900 truncate">{{ $user->name }}</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ $user->role }} &bull; {{ $user->staff_code }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 px-3 bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200 hover:border-rose-200 text-xs font-semibold rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="min-h-screen flex flex-col lg:pl-[268px]">
        <header class="h-16 bg-white/85 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-20 gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-xl focus:outline-none transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="hidden sm:flex items-center gap-2 text-xs font-medium text-slate-500 bg-slate-100/80 px-3 py-1.5 rounded-lg shrink-0">
                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ now()->format('l, d M Y') }}</span>
                </div>
                @if($isMasterAdmin && session()->has('active_company_id'))
                    <form method="POST" action="{{ route('companies.exit') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                            &larr; All Companies
                        </button>
                    </form>
                @endif
                @if($isSuperAdmin && $hasActiveBranch)
                    <form method="POST" action="{{ route('branches.exit') }}" class="flex items-center gap-2 shrink-0">
                        @csrf
                        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100 truncate max-w-[140px] sm:max-w-none">
                            Branch: {{ session('active_branch_name') }}
                        </span>
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold transition whitespace-nowrap">
                            &larr; All Branches
                        </button>
                    </form>
                @endif
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <div class="relative">
                    <button type="button" onclick="document.getElementById('notifDropdown').classList.toggle('hidden')" class="relative p-2 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50/70 rounded-xl focus:outline-none transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if($unreadCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-4 h-4 bg-rose-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center ring-2 ring-white">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div id="notifDropdown" class="hidden absolute right-0 mt-2.5 w-80 sm:w-96 bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-200/80 z-50 overflow-hidden">
                        <div class="px-4 py-3 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Notifications</span>
                            @if($unreadCount > 0)
                                <form method="POST" action="{{ route('notifications.read') }}">
                                    @csrf
                                    <button type="submit" class="text-xs text-indigo-600 font-semibold hover:text-indigo-700">Mark all read</button>
                                </form>
                            @endif
                        </div>
                        <div class="max-h-80 overflow-y-auto divide-y divide-slate-100">
                            @forelse($notifications as $notif)
                                <a href="{{ $notif->link ?? '#' }}" class="block px-4 py-3 hover:bg-slate-50 transition {{ !$notif->is_read ? 'bg-indigo-50/40' : '' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-xs font-bold text-slate-900">{{ $notif->title }}</p>
                                        @if(!$notif->is_read)
                                            <span class="w-2 h-2 rounded-full bg-indigo-600 mt-1 shrink-0"></span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $notif->message }}</p>
                                    <p class="text-[11px] text-slate-400 mt-1.5">{{ $notif->created_at->diffForHumans() }}</p>
                                </a>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">You're all caught up!</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-xl border border-slate-200/80 bg-white hover:bg-slate-50 transition">
                    <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white text-[11px] font-bold flex items-center justify-center">
                        {{ $initials }}
                    </span>
                    <span class="text-xs font-semibold text-slate-700 hidden sm:inline">{{ $user->name }}</span>
                    <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded">{{ $user->staff_code }}</span>
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto overflow-x-hidden">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center gap-3 shadow-2xs">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm shadow-2xs">
                    <div class="flex items-center gap-2 font-bold mb-1">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Please fix the following errors:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs sm:text-sm ml-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebarMenu');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>