<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRM Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans">
    @php
        $user = auth()->user();
        $notifications = \App\Models\CrmNotification::where(function ($q) use ($user) {
            $q->where(function ($sub) use ($user) {
                $sub->where('recipient_type', 'staff')->where('recipient_id', $user->id);
            });
            if (in_array($user->role, ['Admin', 'Manager'])) {
                $q->orWhere('recipient_type', 'admin_manager');
            }
        })->latest()->take(10)->get();

        $unreadCount = $notifications->where('is_read', false)->count();
    @endphp

    <div class="min-h-screen flex relative">
        <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/60 z-30 hidden lg:hidden"></div>

        <aside id="sidebarMenu" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-white flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 ease-in-out">
            <div class="overflow-y-auto">
                <div class="p-5 sm:p-6 border-b border-slate-800 flex items-center justify-between">
                    <div>
                        <h1 class="text-xl font-bold tracking-wide text-indigo-400">CRM SYSTEM</h1>
                        <p class="text-xs text-slate-400 mt-1">{{ $user->name }} ({{ $user->role }})</p>
                    </div>
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-1.5 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="p-4 space-y-1 text-sm">
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Main Dashboard
                    </a>

                    @if(in_array($user->role, ['Admin', 'Manager']))
                        <div class="pt-3 pb-1 px-4 text-xs font-semibold text-slate-500 uppercase">Client & Billing</div>
                        <a href="{{ route('clients.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('clients.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Client Management
                        </a>
                        <a href="{{ route('assignments.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('assignments.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Client Assignments
                        </a>
                        <a href="{{ route('invoices.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('invoices.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Invoices & Billing
                        </a>
                        <a href="{{ route('payments.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('payments.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Payment History
                        </a>
                    @endif

                    @if($user->role === 'Admin')
                        <div class="pt-3 pb-1 px-4 text-xs font-semibold text-slate-500 uppercase">Organization</div>
                        <a href="{{ route('staff.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('staff.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Staff Management
                        </a>
                        <a href="{{ route('departments.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('departments.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Departments
                        </a>
                        <a href="{{ route('packages.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('packages.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                            Services & Packages
                        </a>
                    @endif

                    <div class="pt-3 pb-1 px-4 text-xs font-semibold text-slate-500 uppercase">Work & Account</div>
                    <a href="{{ route('tasks.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('tasks.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Task Management
                    </a>
                    <a href="{{ route('submissions.index') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('submissions.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        Work Submissions
                    </a>
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-indigo-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        My Profile & Password
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 px-4 bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium rounded-lg transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 text-slate-600 hover:bg-slate-100 rounded-lg focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div class="text-xs sm:text-sm font-medium text-slate-500">
                        {{ now()->format('l, d M Y') }}
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="relative">
                        <button type="button" onclick="document.getElementById('notifDropdown').classList.toggle('hidden')" class="relative p-2 text-slate-600 hover:bg-slate-100 rounded-full focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if($unreadCount > 0)
                                <span class="absolute top-1 right-1 w-4 h-4 bg-rose-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </button>

                        <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-72 sm:w-80 bg-white rounded-xl shadow-lg border border-slate-200 z-50 overflow-hidden">
                            <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-700 uppercase">Notifications</span>
                                @if($unreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.read') }}">
                                        @csrf
                                        <button type="submit" class="text-xs text-indigo-600 font-semibold hover:underline">Mark all read</button>
                                    </form>
                                @endif
                            </div>
                            <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                @forelse($notifications as $notif)
                                    <a href="{{ $notif->link ?? '#' }}" class="block px-4 py-3 hover:bg-slate-50 {{ !$notif->is_read ? 'bg-indigo-50/40' : '' }}">
                                        <p class="text-xs font-bold text-slate-900">{{ $notif->title }}</p>
                                        <p class="text-xs text-slate-600 mt-0.5">{{ $notif->message }}</p>
                                        <p class="text-[10px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                                    </a>
                                @empty
                                    <div class="px-4 py-6 text-center text-xs text-slate-400">No notifications yet.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-slate-700 hover:text-indigo-600">
                        {{ $user->staff_code }}
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 md:p-8 overflow-x-hidden">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-lg text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-rose-100 border border-rose-300 text-rose-800 rounded-lg text-sm">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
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