@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">My Work &amp; Attendance Calendar</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Accept assigned work &bull; Upload &amp; mark each client Done &bull; Final Submit before 6:00 PM</p>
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

                            $canManage = (!$isFuture && $log && !$log->is_admin_override && $isToday && $before6PM && $log->workflow_status === 'Accepted');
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
                                @elseif($log)
                                    @if($log->clients->count() > 0)
                                        <span class="inline-block px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10px] font-bold">
                                            {{ $log->clients->where('status', 'Done')->count() }}/{{ $log->clients->count() }} Done
                                        </span>
                                    @endif
                                    @if($log->work_description)
                                        <p class="text-[11px] text-slate-700 line-clamp-2 leading-snug font-medium">
                                            {{ $log->work_description }}
                                        </p>
                                    @endif
                                    <button type="button"
                                        onclick="document.getElementById('detailModal-{{ $log->id }}').classList.remove('hidden')"
                                        class="text-[10px] font-bold text-indigo-600 hover:text-indigo-800 hover:underline block">
                                        View / Manage Work &rarr;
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
                                        <button type="button" onclick="document.getElementById('detailModal-{{ $log->id }}').classList.remove('hidden')" class="w-full py-1 px-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-bold transition">
                                            Open Checklist
                                        </button>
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

                        @if(!$isFuture && $log)
                            @php
                                $pendingCount = $log->clients->where('status', 'Pending')->count();
                            @endphp
                            <div id="detailModal-{{ $log->id }}" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
                                <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-200 overflow-hidden my-8">
                                    <div class="px-5 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
                                        <div>
                                            <h3 class="text-base font-extrabold text-slate-900">Work Details &amp; Client Checklist</h3>
                                            <p class="text-xs text-indigo-600 font-semibold mt-0.5">{{ $day['date']->format('d-M-Y (l)') }} &bull; {{ $day['status'] }} ({{ $log->workflow_status }})</p>
                                        </div>
                                        <button type="button" onclick="document.getElementById('detailModal-{{ $log->id }}').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">&times;</button>
                                    </div>

                                    <div class="p-5 space-y-4">
                                        @if($log->work_description)
                                            <div>
                                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">General Note</span>
                                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs sm:text-sm text-slate-800 whitespace-pre-line">{{ $log->work_description }}</div>
                                            </div>
                                        @endif

                                        @if($log->clients->count() > 0)
                                            <div class="space-y-2.5">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Assigned Clients ({{ $log->clients->where('status', 'Done')->count() }}/{{ $log->clients->count() }} Done)</span>
                                                </div>

                                                @foreach($log->clients as $wc)
                                                    <div class="p-3.5 rounded-xl border {{ $wc->status === 'Done' ? 'bg-emerald-50/40 border-emerald-200' : 'bg-white border-slate-200' }} space-y-2">
                                                        <div class="flex items-start justify-between gap-2">
                                                            <div class="min-w-0">
                                                                <p class="text-sm font-extrabold text-slate-900">{{ $wc->client->name ?? 'Client' }}</p>
                                                                <p class="text-xs text-slate-600 mt-0.5">{{ $wc->work_description ?: 'No details provided.' }}</p>
                                                            </div>
                                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0 {{ $wc->status === 'Done' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                                                {{ $wc->status }}
                                                            </span>
                                                        </div>

                                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-2 border-t border-slate-100">
                                                            <div class="flex items-center gap-2 flex-wrap">
                                                                @if($wc->work_file)
                                                                    <a href="{{ asset('storage/' . $wc->work_file) }}" target="_blank" class="text-xs font-bold text-indigo-600 hover:underline">
                                                                        View File
                                                                    </a>
                                                                @endif

                                                                @if($canManage)
                                                                    <form method="POST" action="{{ route('work.clients.upload', [$log, $wc]) }}" enctype="multipart/form-data" class="flex items-center gap-1.5">
                                                                        @csrf
                                                                        <input type="file" name="work_file" required class="text-[11px] text-slate-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-indigo-50 file:text-indigo-700">
                                                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-[11px] font-bold">Upload</button>
                                                                    </form>
                                                                @endif
                                                            </div>

                                                            @if($canManage)
                                                                <form method="POST" action="{{ route('work.clients.toggle', [$log, $wc]) }}">
                                                                    @csrf
                                                                    <button type="submit" class="px-3 py-1 rounded-lg text-[11px] font-bold transition {{ $wc->status === 'Done' ? 'bg-amber-100 text-amber-900 hover:bg-amber-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                                                                        {{ $wc->status === 'Done' ? 'Mark Pending' : 'Mark Done' }}
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if($log->work_link)
                                            <div>
                                                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Reference Link</span>
                                                <a href="{{ $log->work_link }}" target="_blank" class="text-xs font-semibold text-indigo-600 hover:underline break-all">{{ $log->work_link }}</a>
                                            </div>
                                        @endif

                                        @if($log->admin_remark)
                                            <p class="p-3 rounded-xl bg-amber-50 border border-amber-200/80 text-xs text-amber-900"><strong>Admin Remark:</strong> {{ $log->admin_remark }}</p>
                                        @endif

                                        @if($log->pending_reason)
                                            <p class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900"><strong>Pending Reason:</strong> {{ $log->pending_reason }}</p>
                                        @endif

                                        @if($canManage)
                                            <form method="POST" action="{{ route('work.done', $log) }}" class="pt-3 border-t border-slate-100 space-y-3">
                                                @csrf
                                                @if($pendingCount > 0)
                                                    <div>
                                                        <label class="block text-xs font-bold text-rose-700 mb-1">
                                                            Reason for {{ $pendingCount }} Pending Client(s) <span class="text-rose-500">*</span>
                                                        </label>
                                                        <textarea name="pending_reason" rows="2" required placeholder="Type reason why remaining client work is not done..." class="w-full px-3 py-2 border border-rose-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-rose-500/20"></textarea>
                                                    </div>
                                                @endif
                                                <div class="flex items-center justify-end gap-2">
                                                    <button type="button" onclick="document.getElementById('detailModal-{{ $log->id }}').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700">Close</button>
                                                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Final Submit</button>
                                                </div>
                                            </form>
                                        @else
                                            <div class="flex justify-end pt-2 border-t border-slate-100">
                                                <button type="button" onclick="document.getElementById('detailModal-{{ $log->id }}').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700">Close</button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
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
function openSelfWorkModal(dateStr, dateLabel) {
    document.getElementById('selfWorkDate').value = dateStr;
    document.getElementById('selfDateLabel').innerText = dateLabel;
    document.getElementById('selfWorkModal').classList.remove('hidden');
}
</script>
@endsection
 