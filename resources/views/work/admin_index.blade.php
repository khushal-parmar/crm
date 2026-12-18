@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Select Staff Member</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Choose a staff card to open their calendar, assign daily work, or manage salary</p>
            </div>
        </div>
        <span class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-600 w-fit">
            Total Staff: {{ $staffSummaries->count() }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
        @forelse($staffSummaries as $item)
            @php
                $member = $item['staff'];
                $status = $item['today_status'];
                $badge = 'bg-slate-100 text-slate-600';
                if ($status === 'Present') $badge = 'bg-emerald-100 text-emerald-700';
                elseif ($status === 'Absent') $badge = 'bg-rose-100 text-rose-700';
                elseif ($status === 'Holiday') $badge = 'bg-indigo-100 text-indigo-700';
                elseif ($status === 'Pending Today') $badge = 'bg-amber-100 text-amber-800';
                $initial = strtoupper(substr($member->name, 0, 1));
            @endphp

            <a href="{{ route('work.admin', ['staff_id' => $member->id]) }}" class="group bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:shadow-md hover:border-indigo-300 transition flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                            {{ $initial }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-sm font-extrabold text-slate-900 truncate group-hover:text-indigo-600 transition">{{ $member->name }}</h3>
                            <p class="text-[11px] font-semibold text-slate-500 truncate">{{ $member->staff_code }} &bull; {{ $member->designation ?? $member->role }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px] font-bold uppercase tracking-wider">Salary</span>
                        <span class="font-extrabold text-slate-900">₹{{ number_format($member->monthly_salary ?? 0, 0) }}</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $badge }}">
                        Today: {{ $status }}
                    </span>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-400">
                No staff members found.
            </div>
        @endforelse
    </div>
</div>
@endsection