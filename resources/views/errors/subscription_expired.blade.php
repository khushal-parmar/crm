<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription Expired</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white max-w-md w-full rounded-2xl border border-slate-200 shadow-sm p-8 text-center space-y-5">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.007v.008H12v-.008zM10.29 3.86l-7.5 13A2 2 0 004.5 19.75h15a2 2 0 001.71-2.89l-7.5-13a2 2 0 00-3.42 0z"/>
            </svg>
        </div>

        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Subscription Expired</h1>
            <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                Your company account is currently suspended or your subscription plan has expired. Please contact the platform administrator to renew and restore access.
            </p>
        </div>

        @if(auth()->check() && auth()->user()->company)
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-600 space-y-1">
                <p><span class="font-bold text-slate-800">Company:</span> {{ auth()->user()->company->name }}</p>
                <p><span class="font-bold text-slate-800">Status:</span> {{ auth()->user()->company->status }}</p>
                @if(auth()->user()->company->subscription_end)
                    <p><span class="font-bold text-slate-800">Expired On:</span> {{ auth()->user()->company->subscription_end->format('d M Y') }}</p>
                @endif
            </div>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition">
                Sign Out
            </button>
        </form>
    </div>
</body>
</html>