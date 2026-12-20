@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">My Work &amp; Attendance Calendar</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Accept assigned work to mark Present &bull; Click Done before 6:00 PM to keep Present</p>
        </div>

        <form method="GET" action="{{ route('work.staff') }}" class="flex flex-wrap items-center gap-2.5">
            <select name="month" class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold bg-white">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endfor
            </select>
            <select name="year" class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold bg-white">
                @for($y = now('Asia/Kolkata')->year - 2; $y <= now('Asia/Kolkata')->year + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold rounded-xl">View</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <div class="min-w-[780px]">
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
                        <div class="min-h-[140px] bg-slate-50/40 p-2.5"></div>
                    @endfor

                    @foreach($calendarDays as $day)
                        @php
                            $log = $day['log'];
                            $isFuture = $day['is_future'];
                            $isToday = $day['is_today'];
                            $before6PM = now('Asia/Kolkata')->hour < 18;

                            $boxBg = 'bg-white';
                            $badgeClass = 'bg-slate-100 text-slate-500';
                            if ($day['status'] === 'Present') {
                                $boxBg = 'bg-emerald-50/45';
                                $badgeClass = 'bg-emerald-100 text-emerald-800';
                            } elseif ($day['status'] === 'Absent') {
                                $boxBg = 'bg-rose-50/50';
                                $badgeClass = 'bg-rose-100 text-rose-800';
                            } elseif ($day['status'] === 'Holiday') {
                                $boxBg = 'bg-indigo-50/40';
                                $badgeClass = 'bg-indigo-100 text-indigo-700';
                            } elseif ($day['status'] === 'Pending Today') {
                                $boxBg = 'bg-amber-50/40 ring-2 ring-inset ring-indigo-500/35';
                                $badgeClass = 'bg-amber-100 text-amber-800';
                               }

                            $detailPayload = null;
                            if (!$isFuture && $log) {
                                $detailPayload = [
                                    'date' => $day['date']->format('d-M-Y (l)'),
                                    'status' => $day['status'],
                                    'workflow_status' => $log->workflow_status ?? '',
                                    'description' => $log->work_description ?? '',
                                    'link' => $log->work_link ?? '',
                                    'remark' => $log->admin_remark ?? '',
                                    'can_accept' => (!$log->is_admin_override && $isToday && $before6PM && $log->workflow_status === 'Assigned'),
                                    'can_done' => (!$log->is_admin_override && $isToday && $before6PM && $log->workflow_status === 'Accepted'),
                                    'accept_url' => route('work.accept', $log),
                                    'done_url' => route('work.done', $log),
                                ];
                            }
                        @endphp

                        <div class="min-h-[140px] p-2.5 flex flex-col justify-between {{ $boxBg }} {{ $isFuture ? 'opacity-65' : '' }}">
                            <div class="flex items-center justify-between">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold {{ $isToday ? 'bg-indigo-600 text-white' : 'text-slate-800' }}">
                                    {{ $day['day_num'] }}
                                </span>
                                <span class="text-[11px] font-extrabold {{ $day['status'] === 'Absent' ? 'text-rose-600 line-through' : 'text-slate-600' }}">
                                    ₹{{ number_format($day['per_day_salary'], 0) }}
                                </span>
                            </div>

                            <div class="my-1.5 space-y-1.5">
                                @if($isFuture)
                                    <p class="text-[11px] text-slate-400">Upcoming</p>
                                @elseif($log && ($log->work_description || $log->work_link || $log->admin_remark))
                                    <p class="text-[11px] text-slate-700 line-clamp-2 leading-snug font-medium">
                                        {{ $log->work_description ?: 'View assigned work details' }}
                                    </p>
                                    <button type="button"
                                        onclick='openWorkDetailModal(@json($detailPayload))'
                                        class="text-[10px] font-bold text-indigo-600 hover:text-indigo-800 hover:underline block">
                                        View Full Work &rarr;
                                    </button>
                                @elseif($day['is_sunday'])
                                    <p class="text-[11px] text-indigo-500 font-medium">Sunday Paid Off</p>
                                @elseif($day['status'] === 'Absent')
                                    <p class="text-[11px] text-rose-500 font-medium">{{ $day['sub_label'] }}</p>
                                @endif

                                @if(!$isFuture && $log && !$log->is_admin_override && $isToday && $before6PM)
                                    @if($log->workflow_status === 'Assigned')
                                        <form method="POST" action="{{ route('work.accept', $log) }}">
                                            @csrf
                                            <button type="submit" class="w-full py-1 px-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-[10px] font-bold transition">
                                                Accept Work
                                            </button>
                                        </form>
                                    @elseif($log->workflow_status === 'Accepted')
                                        <form method="POST" action="{{ route('work.done', $log) }}">
                                            @csrf
                                            <button type="submit" class="w-full py-1 px-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-bold transition">
                                                Mark Done (before 6 PM)
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-1">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $badgeClass }}">
                                    {{ $isFuture ? 'Upcoming' : $day['status'] }}
                                </span>
                                @if(!$isFuture && !$log && !$day['is_sunday'] && $isToday)
                                    <button type="button" onclick="openSelfWorkModal('{{ $day['date_str'] }}', '{{ $day['date']->format('d-M-Y') }}')" class="text-[10px] font-bold text-indigo-600 hover:underline">
                                        + Log
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Monthly Salary</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1.5">₹{{ number_format($monthlySalary, 2) }}</p>
            <p class="text-xs text-slate-500 mt-1">Per Day: <strong>₹{{ number_format($perDaySalary, 2) }}</strong></p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Attendance</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1.5">{{ $presentCount }} Done <span class="text-sm font-bold text-slate-400">+ {{ $holidayCount }} Sun</span></p>
            <p class="text-xs text-slate-500 mt-1">Absent: <strong class="text-rose-600">{{ $absentCount }}</strong></p>
        </div>
        <div class="bg-rose-50/70 p-5 rounded-2xl border border-rose-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-rose-600">Salary Cut</p>
            <p class="text-2xl font-extrabold text-rose-700 mt-1.5">- ₹{{ number_format($cutSalary, 2) }}</p>
            <p class="text-xs text-rose-600/80 mt-1">{{ $absentCount }} absent day(s)</p>
        </div>
        <div class="bg-emerald-50/80 p-5 rounded-2xl border border-emerald-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Net Payable Salary</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1.5">₹{{ number_format($payableSalary, 2) }}</p>
            <p class="text-xs text-emerald-700/80 mt-1">Incl. Paid Sundays</p>
        </div>
    </div>
</div>

<!-- Full Work Details Modal -->
<div id="workDetailModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Assigned Work Details</h3>
                <p id="wdDate" class="text-xs text-indigo-600 font-semibold mt-0.5"></p>
            </div>
            <button type="button" onclick="closeWorkDetailModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">&times;</button>
        </div>

        <div class="p-5 space-y-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Work Description</span>
                <div id="wdDesc" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-sm text-slate-800 whitespace-pre-line leading-relaxed min-h-[70px]"></div>
            </div>

            <div id="wdLinkWrap" class="hidden">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Reference / Drive Link</span>
                <a id="wdLink" href="#" target="_blank" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:underline break-all">
                    Open Link &rarr;
                </a>
            </div>

            <div id="wdRemarkWrap" class="hidden">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Admin Remark</span>
                <p id="wdRemark" class="p-3 rounded-xl bg-amber-50 border border-amber-200/80 text-xs sm:text-sm text-amber-900"></p>
            </div>

            <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
                <div id="wdStatusWrap" class="text-xs font-bold text-slate-600"></div>
                <div class="flex items-center gap-2">
                    <form id="wdActionForm" method="POST" class="hidden">
                        @csrf
                        <button id="wdActionBtn" type="submit" class="px-4 py-2 rounded-xl text-white text-xs font-bold transition"></button>
                    </form>
                    <button type="button" onclick="closeWorkDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Optional Self-Log Modal -->
<div id="selfWorkModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900">Submit Daily Work (<span id="selfDateLabel"></span>)</h3>
            <button type="button" onclick="document.getElementById('selfWorkModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">&times;</button>
        </div>
        <form method="POST" action="{{ route('work.submit') }}" class="p-5 space-y-4">
            @csrf
            <input type="hidden" name="work_date" id="selfWorkDate">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Work Completed</label>
                <textarea name="work_description" rows="4" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Work Link (Optional)</label>
                <input type="url" name="work_link" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('selfWorkModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold">Mark Done &amp; Present</button>
            </div>
        </form>
    </div>
</div>

<script>
function openWorkDetailModal(data) {
    document.getElementById('wdDate').innerText = data.date || '';
    document.getElementById('wdDesc').innerText = data.description || 'No description provided.';

    const linkWrap = document.getElementById('wdLinkWrap');
    const linkEl = document.getElementById('wdLink');
    if (data.link) {
        linkEl.href = data.link;
        linkEl.innerText = data.link;
        linkWrap.classList.remove('hidden');
    } else {
        linkWrap.classList.add('hidden');
    }

    const remarkWrap = document.getElementById('wdRemarkWrap');
    const remarkEl = document.getElementById('wdRemark');
    if (data.remark) {
        remarkEl.innerText = data.remark;
        remarkWrap.classList.remove('hidden');
    } else {
        remarkWrap.classList.add('hidden');
    }

    document.getElementById('wdStatusWrap').innerText = 'Status: ' + (data.status || '') + (data.workflow_status ? ' (' + data.workflow_status + ')' : '');

    const actionForm = document.getElementById('wdActionForm');
    const actionBtn = document.getElementById('wdActionBtn');
    if (data.can_accept) {
        actionForm.action = data.accept_url;
        actionBtn.innerText = 'Accept Work';
        actionBtn.className = 'px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition';
        actionForm.classList.remove('hidden');
    } else if (data.can_done) {
        actionForm.action = data.done_url;
        actionBtn.innerText = 'Mark Done (before 6 PM)';
        actionBtn.className = 'px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition';
        actionForm.classList.remove('hidden');
    } else {
        actionForm.classList.add('hidden');
    }

    document.getElementById('workDetailModal').classList.remove('hidden');
}

function closeWorkDetailModal() {
    document.getElementById('workDetailModal').classList.add('hidden');
}

function openSelfWorkModal(dateStr, dateLabel) {
    document.getElementById('selfWorkDate').value = dateStr;
    document.getElementById('selfDateLabel').innerText = dateLabel;
    document.getElementById('selfWorkModal').classList.remove('hidden');
}
</script>
@endsection