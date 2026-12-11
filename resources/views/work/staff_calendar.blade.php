@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Top Header + Month/Year Filter -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">My Work &amp; Attendance Calendar</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Submit daily work to mark Present &bull; Sundays are Paid Holidays</p>
            </div>
        </div>

        <form method="GET" action="{{ route('work.staff') }}" class="flex flex-wrap items-center gap-2.5">
            <select name="month" class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endfor
            </select>

            <select name="year" class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold rounded-xl transition">
                View Month
            </button>

            <button type="button" onclick="openWorkModal('{{ now()->format('Y-m-d') }}', '{{ now()->format('d-M-Y') }}', '', '')" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs shadow-indigo-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Submit Today's Work</span>
            </button>
        </form>
    </div>

    <!-- Legend Bar -->
    <div class="bg-white px-4 py-3 rounded-2xl border border-slate-200/80 shadow-2xs flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="font-bold text-slate-800">
            {{ $startOfMonth->format('F Y') }} <span class="text-slate-400 font-normal">({{ $daysInMonth }} Days &bull; ₹{{ number_format($perDaySalary, 2) }}/day)</span>
        </div>
        <div class="flex flex-wrap items-center gap-3 font-semibold">
            <span class="inline-flex items-center gap-1.5 text-emerald-700"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Present (Done)</span>
            <span class="inline-flex items-center gap-1.5 text-rose-700"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Absent (Salary Cut)</span>
            <span class="inline-flex items-center gap-1.5 text-indigo-700"><span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span> Sunday / Paid Holiday</span>
            <span class="inline-flex items-center gap-1.5 text-amber-700"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Pending Today</span>
        </div>
    </div>

    <!-- Monthly Calendar Grid -->
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <div class="min-w-[760px]">
                <div class="grid grid-cols-7 bg-slate-50/90 border-b border-slate-200/80 text-center text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <div class="py-3 text-indigo-600">Sun (Holiday)</div>
                    <div class="py-3">Mon</div>
                    <div class="py-3">Tue</div>
                    <div class="py-3">Wed</div>
                    <div class="py-3">Thu</div>
                    <div class="py-3">Fri</div>
                    <div class="py-3">Sat</div>
                </div>

                <div class="grid grid-cols-7 divide-x divide-y divide-slate-100">
                    @for($empty = 0; $empty < $firstDayOfWeek; $empty++)
                        <div class="min-h-[115px] bg-slate-50/40 p-2.5"></div>
                    @endfor

                    @foreach($calendarDays as $day)
                        @php
                            $boxBg = 'bg-white hover:bg-slate-50/80';
                            $badgeClass = 'bg-slate-100 text-slate-500';
                            $rateColor = 'text-slate-500';

                            if ($day['status'] === 'Present') {
                                $boxBg = 'bg-emerald-50/40 hover:bg-emerald-50/70';
                                $badgeClass = 'bg-emerald-100 text-emerald-800';
                                $rateColor = 'text-emerald-700';
                            } elseif ($day['status'] === 'Absent') {
                                $boxBg = 'bg-rose-50/50 hover:bg-rose-50/80';
                                $badgeClass = 'bg-rose-100 text-rose-800';
                                $rateColor = 'text-rose-600 line-through';
                            } elseif ($day['status'] === 'Holiday') {
                                $boxBg = 'bg-indigo-50/40';
                                $badgeClass = 'bg-indigo-100 text-indigo-700';
                                $rateColor = 'text-indigo-600';
                            } elseif ($day['status'] === 'Half Day') {
                                $boxBg = 'bg-amber-50/50';
                                $badgeClass = 'bg-amber-100 text-amber-800';
                                $rateColor = 'text-amber-700';
                            } elseif ($day['status'] === 'Pending Today') {
                                $boxBg = 'bg-amber-50/40 ring-2 ring-inset ring-indigo-500/40';
                                $badgeClass = 'bg-amber-100 text-amber-800';
                                $rateColor = 'text-slate-700';
                            }
                        @endphp

                        <div @if(!$day['is_future'])
                                onclick="openWorkModal('{{ $day['date_str'] }}', '{{ $day['date']->format('d-M-Y') }}', `{{ addslashes($day['log']->work_description ?? '') }}`, `{{ addslashes($day['log']->work_link ?? '') }}`)"
                             @endif
                             class="min-h-[118px] p-2.5 flex flex-col justify-between transition {{ $boxBg }} {{ !$day['is_future'] ? 'cursor-pointer' : 'opacity-65' }}">
                            <div class="flex items-center justify-between gap-1">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold {{ $day['is_today'] ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-800' }}">
                                    {{ $day['day_num'] }}
                                </span>
                                <span class="text-[11px] font-extrabold {{ $rateColor }}">
                                    ₹{{ number_format($day['per_day_salary'], 0) }}
                                </span>
                            </div>

                            <div class="my-1.5">
                                @if($day['log'] && $day['log']->work_description)
                                    <p class="text-[11px] text-slate-600 line-clamp-2 leading-snug">
                                        {{ $day['log']->work_description }}
                                    </p>
                                @elseif($day['is_sunday'])
                                    <p class="text-[11px] text-indigo-500 font-medium">Sunday Paid Off</p>
                                @elseif($day['status'] === 'Absent')
                                    <p class="text-[11px] text-rose-500 font-medium">No work submitted</p>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-1">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $badgeClass }}">
                                    {{ $day['status'] === 'Present' ? 'Done • Present' : $day['status'] }}
                                </span>
                                @if(!$day['is_future'] && $day['status'] !== 'Present' && !$day['is_sunday'])
                                    <span class="text-[10px] font-bold text-indigo-600">+ Log</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Salary Breakdown Summary Cards Below Calendar -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Monthly Salary</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1.5">₹{{ number_format($monthlySalary, 2) }}</p>
            <p class="text-xs text-slate-500 mt-1">Per Day: <strong class="text-slate-700">₹{{ number_format($perDaySalary, 2) }}</strong> ({{ $daysInMonth }} days)</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Attendance Summary</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1.5">{{ $presentCount }} Done <span class="text-sm font-bold text-slate-400">+ {{ $holidayCount }} Sun</span></p>
            <p class="text-xs text-slate-500 mt-1">Absent Days: <strong class="text-rose-600">{{ $absentCount }}</strong> @if($halfDayCount > 0) &bull; Half Days: <strong>{{ $halfDayCount }}</strong> @endif</p>
        </div>

        <div class="bg-rose-50/70 p-5 rounded-2xl border border-rose-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-rose-600">Salary Cut (Absent)</p>
            <p class="text-2xl font-extrabold text-rose-700 mt-1.5">- ₹{{ number_format($cutSalary, 2) }}</p>
            <p class="text-xs text-rose-600/80 mt-1">Deducted for {{ $absentCount }} unsubmitted day(s)</p>
        </div>

        <div class="bg-emerald-50/80 p-5 rounded-2xl border border-emerald-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Net Payable Salary</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1.5">₹{{ number_format($payableSalary, 2) }}</p>
            <p class="text-xs text-emerald-700/80 mt-1">Earned till date (incl. Paid Sundays)</p>
        </div>
    </div>
</div>

<!-- Staff Work Submit Modal -->
<div id="workModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Daily Work Submission</h3>
                <p class="text-xs text-slate-500">Date: <strong id="modalDateLabel" class="text-indigo-600"></strong></p>
            </div>
            <button type="button" onclick="closeWorkModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">&times;</button>
        </div>

        <form method="POST" action="{{ route('work.submit') }}" class="p-5 space-y-4">
            @csrf
            <input type="hidden" name="work_date" id="modalWorkDate">

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">What work did you complete today? <span class="text-rose-500">*</span></label>
                <textarea name="work_description" id="modalWorkDesc" rows="4" required placeholder="Describe tasks completed, client updates, design/code modules done..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Work / Commit / Drive Link <span class="text-slate-400 font-normal">(Optional)</span></label>
                <input type="url" name="work_link" id="modalWorkLink" placeholder="https://..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeWorkModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-xs">
                    Mark Done &amp; Present
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openWorkModal(dateStr, dateLabel, desc, link) {
    document.getElementById('modalWorkDate').value = dateStr;
    document.getElementById('modalDateLabel').innerText = dateLabel;
    document.getElementById('modalWorkDesc').value = desc || '';
    document.getElementById('modalWorkLink').value = link || '';
    document.getElementById('workModal').classList.remove('hidden');
}
function closeWorkModal() {
    document.getElementById('workModal').classList.add('hidden');
}
</script>
@endsection