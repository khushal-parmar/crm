@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('work.admin') }}" class="px-3.5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-700 shrink-0 transition">
                &larr; All Staff
            </a>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $staff->name }} — Work &amp; Salary</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Click any date to assign multi-client work or manually override attendance</p>
            </div>
        </div>

        <form method="GET" action="{{ route('work.admin') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="hidden" name="staff_id" value="{{ $staff->id }}">
            <select name="month" class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold bg-white">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endfor
            </select>
            <select name="year" class="px-3.5 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm font-semibold bg-white">
                @for($y = now()->year - 2; $y <= now()->year + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold rounded-xl transition">
                Load
            </button>
        </form>
    </div>

    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-2xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="text-xs text-slate-600">
            <span class="font-bold text-slate-900">{{ $staff->staff_code }}</span> &bull; {{ $staff->designation ?? $staff->role }}
            <span class="block text-slate-400 mt-0.5">6:00 PM Rule active automatically unless you save a Manual Override.</span>
        </div>

        <form method="POST" action="{{ route('work.admin.salary', $staff) }}" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <label class="text-xs font-bold text-slate-600 whitespace-nowrap">Monthly Salary (₹):</label>
            <input type="number" step="0.01" name="monthly_salary" value="{{ $monthlySalary }}" required class="w-32 px-3 py-2 border border-slate-200 rounded-xl text-sm font-bold text-slate-900 bg-slate-50/60">
            <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-xl whitespace-nowrap">
                Update Salary
            </button>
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
                        <div class="min-h-[130px] bg-slate-50/40 p-2.5"></div>
                    @endfor

                    @foreach($calendarDays as $day)
                        @php
                            $boxBg = 'bg-white hover:bg-slate-50';
                            $badgeClass = 'bg-slate-100 text-slate-600';
                            if ($day['status'] === 'Present') {
                                $boxBg = 'bg-emerald-50/45 hover:bg-emerald-50/80';
                                $badgeClass = 'bg-emerald-100 text-emerald-800';
                            } elseif ($day['status'] === 'Absent') {
                                $boxBg = 'bg-rose-50/50 hover:bg-rose-50/80';
                                $badgeClass = 'bg-rose-100 text-rose-800';
                            } elseif ($day['status'] === 'Holiday') {
                                $boxBg = 'bg-indigo-50/40 hover:bg-indigo-50/70';
                                $badgeClass = 'bg-indigo-100 text-indigo-700';
                            } elseif ($day['status'] === 'Half Day') {
                                $boxBg = 'bg-amber-50/50 hover:bg-amber-50/80';
                                $badgeClass = 'bg-amber-100 text-amber-800';
                            }
                            $modeDefault = ($day['log'] && $day['log']->is_admin_override) ? 'override' : 'assign';
                            $assignedClientsPayload = $day['log']
                                ? $day['log']->clients->map(fn($wc) => [
                                    'client_id' => $wc->client_id,
                                    'name' => $wc->client->name ?? '',
                                    'work' => $wc->work_description ?? '',
                                    'status' => $wc->status,
                                    'file' => $wc->work_file ? asset('storage/' . $wc->work_file) : '',
                                ])->values()
                                : [];
                        @endphp

                        <div onclick='openAdminModal(
                                @json($day["date_str"]),
                                @json($day["date"]->format("d-M-Y")),
                                @json($modeDefault),
                                @json($day["log"]->status ?? ($day["is_sunday"] ? "Holiday" : "Present")),
                                @json($day["log"]->work_description ?? ""),
                                @json($day["log"]->work_link ?? ""),
                                @json($day["log"]->admin_remark ?? ""),
                                @json($day["log"] ? route("work.admin.destroy", $day["log"]) : ""),
                                @json($assignedClientsPayload),
                                @json($day["log"]->pending_reason ?? "")
                             )'
                             class="min-h-[130px] p-2.5 flex flex-col justify-between cursor-pointer transition {{ $boxBg }}">
                            <div class="flex items-center justify-between">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-extrabold {{ $day['is_today'] ? 'bg-indigo-600 text-white' : 'text-slate-800' }}">
                                    {{ $day['day_num'] }}
                                </span>
                                <span class="text-[11px] font-extrabold {{ $day['status'] === 'Absent' ? 'text-rose-600 line-through' : 'text-slate-700' }}">
                                    ₹{{ number_format($day['per_day_salary'], 0) }}
                                </span>
                            </div>

                            <div class="my-1.5 space-y-1">
                                @if($day['log'] && $day['log']->clients->count() > 0)
                                    <span class="inline-block px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 text-[10px] font-bold">
                                        {{ $day['log']->clients->where('status', 'Done')->count() }}/{{ $day['log']->clients->count() }} Clients Done
                                    </span>
                                @endif
                                @if($day['log'] && $day['log']->work_description)
                                    <p class="text-[11px] text-slate-700 line-clamp-2 leading-snug font-medium">
                                        {{ $day['log']->work_description }}
                                    </p>
                                @elseif($day['is_sunday'])
                                    <p class="text-[11px] text-indigo-500 font-medium">Sunday Paid Holiday</p>
                                @else
                                    <p class="text-[11px] text-slate-400">Click to assign / edit</p>
                                @endif

                                @if($day['log'] && $day['log']->workflow_status && !$day['log']->is_admin_override)
                                    <span class="inline-block px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[9px] font-bold uppercase">
                                        Flow: {{ $day['log']->workflow_status }}
                                    </span>
                                @elseif($day['log'] && $day['log']->is_admin_override)
                                    <span class="inline-block px-1.5 py-0.5 rounded bg-violet-100 text-violet-700 text-[9px] font-bold uppercase">
                                        Manual Lock
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $badgeClass }}">
                                    {{ $day['status'] }}
                                </span>
                                <span class="text-[10px] font-bold text-indigo-600">Manage</span>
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
            <p class="text-xs text-slate-500 mt-1">Rate: <strong>₹{{ number_format($perDaySalary, 2) }}</strong> / day</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Working Breakdown</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1.5">{{ $presentCount }} Present <span class="text-sm font-bold text-slate-400">+ {{ $holidayCount }} Sun</span></p>
            <p class="text-xs text-slate-500 mt-1">Absent: <strong class="text-rose-600">{{ $absentCount }}</strong> &bull; Half Day: <strong>{{ $halfDayCount }}</strong></p>
        </div>
        <div class="bg-rose-50/70 p-5 rounded-2xl border border-rose-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-rose-600">Salary Cut (Deducted)</p>
            <p class="text-2xl font-extrabold text-rose-700 mt-1.5">- ₹{{ number_format($cutSalary, 2) }}</p>
            <p class="text-xs text-rose-600/80 mt-1">Cut for {{ $absentCount }} absent day(s)</p>
        </div>
        <div class="bg-emerald-50/80 p-5 rounded-2xl border border-emerald-200/80 shadow-2xs">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Net Payable Salary</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1.5">₹{{ number_format($payableSalary, 2) }}</p>
            <p class="text-xs text-emerald-700/80 mt-1">Payout for {{ $startOfMonth->format('M Y') }}</p>
        </div>
    </div>
</div>

<div id="adminWorkModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-200 overflow-hidden my-8">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Manage Date ({{ $staff->name }})</h3>
                <p class="text-xs text-slate-500">Date: <strong id="adminDateLabel" class="text-indigo-600"></strong></p>
            </div>
            <button type="button" onclick="closeAdminModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">&times;</button>
        </div>

        <form method="POST" action="{{ route('work.admin.save') }}" class="p-5 space-y-4">
            @csrf
            <input type="hidden" name="staff_id" value="{{ $staff->id }}">
            <input type="hidden" name="work_date" id="adminWorkDate">

            <div id="pendingReasonAlert" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                <strong class="block mb-0.5">Staff Pending Reason:</strong>
                <span id="pendingReasonText"></span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Action Type</label>
                <select name="action_mode" id="adminActionMode" onchange="toggleOverrideStatus()" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold bg-slate-50/60">
                    <option value="assign">Assign Work (Staff must Accept, Done Clients &amp; Final Submit before 6 PM)</option>
                    <option value="override">Manual Override Attendance (Lock Present / Absent / Holiday)</option>
                </select>
            </div>

            <div id="overrideStatusBox" class="hidden">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Manual Attendance Status</label>
                <select name="status" id="adminStatus" class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm font-semibold bg-slate-50/60">
                    <option value="Present">Present (Full Day Paid)</option>
                    <option value="Absent">Absent (Full Day Salary Cut)</option>
                    <option value="Holiday">Holiday (Paid Off)</option>
                    <option value="Half Day">Half Day (50% Cut)</option>
                </select>
            </div>

            <div id="clientAssignSection" class="space-y-3">
                <label class="block text-xs font-semibold text-slate-700">Select Clients (One or More — work auto-fills below)</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-40 overflow-y-auto p-2.5 border border-slate-200 rounded-xl bg-slate-50/50">
                    @foreach($clients as $client)
                        <label class="flex items-start gap-2 p-2 bg-white border border-slate-200 rounded-lg cursor-pointer hover:border-indigo-400">
                            <input
                                type="checkbox"
                                name="client_ids[]"
                                value="{{ $client->id }}"
                                data-name="{{ $client->name }}"
                                data-work="{{ $client->package->name ?? '' }}"
                                onchange="syncAdminClientWorks()"
                                class="admin-client-cb mt-0.5 rounded border-slate-300 text-indigo-600">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ $client->name }}</p>
                                <p class="text-[10px] text-slate-500 truncate">{{ $client->package->name ?? 'No package' }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div id="adminClientWorkContainer" class="space-y-2"></div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">General Work Description / Instructions (Optional)</label>
                <textarea name="work_description" id="adminWorkDesc" rows="2" placeholder="Overall note for this date..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Work / Drive Link (Optional)</label>
                    <input type="text" name="work_link" id="adminWorkLink" placeholder="https://..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Admin Remark (Optional)</label>
                    <input type="text" name="admin_remark" id="adminRemark" placeholder="Any note..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50">
                </div>
            </div>

            <div class="pt-2 flex items-center justify-between gap-2">
                <div id="adminDeleteWrapper"></div>
                <div class="flex items-center gap-2 ml-auto">
                    <button type="button" onclick="closeAdminModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold">Save</button>
                </div>
            </div>
        </form>

        <form id="adminDeleteForm" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

<script>
let presetClientMap = {};

function toggleOverrideStatus() {
    const mode = document.getElementById('adminActionMode').value;
    const box = document.getElementById('overrideStatusBox');
    const clientSec = document.getElementById('clientAssignSection');
    if (mode === 'override') {
        box.classList.remove('hidden');
        clientSec.classList.add('hidden');
    } else {
        box.classList.add('hidden');
        clientSec.classList.remove('hidden');
    }
}

function syncAdminClientWorks() {
    const container = document.getElementById('adminClientWorkContainer');
    const existing = {};
    container.querySelectorAll('textarea').forEach(el => {
        existing[el.dataset.clientId] = el.value;
    });

    container.innerHTML = '';

    document.querySelectorAll('.admin-client-cb:checked').forEach(cb => {
        const cid = cb.value;
        const name = cb.dataset.name;
        const preset = presetClientMap[cid] || {};
        const workVal = existing[cid] !== undefined ? existing[cid] : (preset.work || cb.dataset.work || '');
        const fileLink = preset.file ? `<a href="${preset.file}" target="_blank" class="text-[11px] font-bold text-indigo-600 hover:underline">View Uploaded File</a>` : '';
        const statusBadge = preset.status ? `<span class="px-1.5 py-0.5 rounded text-[10px] font-bold ${preset.status === 'Done' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800'}">${preset.status}</span>` : '';

        const div = document.createElement('div');
        div.className = 'p-2.5 rounded-xl bg-indigo-50/50 border border-indigo-100 space-y-1.5';
        div.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold text-indigo-900">${name} ${statusBadge}</span>
                ${fileLink}
            </div>
            <textarea name="client_works[${cid}]" data-client-id="${cid}" rows="2" placeholder="Work details for ${name}" class="w-full px-2.5 py-1.5 border border-slate-200 bg-white rounded-lg text-xs">${workVal}</textarea>
        `;
        container.appendChild(div);
    });
}

function openAdminModal(dateStr, dateLabel, mode, status, desc, link, remark, deleteUrl, assignedClients, pendingReason) {
    document.getElementById('adminWorkDate').value = dateStr;
    document.getElementById('adminDateLabel').innerText = dateLabel;
    document.getElementById('adminActionMode').value = mode || 'assign';
    document.getElementById('adminStatus').value = status || 'Present';
    document.getElementById('adminWorkDesc').value = desc || '';
    document.getElementById('adminWorkLink').value = link || '';
    document.getElementById('adminRemark').value = remark || '';

    const prBox = document.getElementById('pendingReasonAlert');
    if (pendingReason) {
        document.getElementById('pendingReasonText').innerText = pendingReason;
        prBox.classList.remove('hidden');
    } else {
        prBox.classList.add('hidden');
    }

    presetClientMap = {};
    (assignedClients || []).forEach(item => {
        presetClientMap[String(item.client_id)] = item;
    });

    document.querySelectorAll('.admin-client-cb').forEach(cb => {
        cb.checked = !!presetClientMap[cb.value];
    });

    syncAdminClientWorks();
    toggleOverrideStatus();

    const delWrap = document.getElementById('adminDeleteWrapper');
    if (deleteUrl) {
        delWrap.innerHTML = `<button type="button" onclick="deleteWorkEntry('${deleteUrl}')" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold">Delete</button>`;
    } else {
        delWrap.innerHTML = '';
    }

    document.getElementById('adminWorkModal').classList.remove('hidden');
}

function closeAdminModal() {
    document.getElementById('adminWorkModal').classList.add('hidden');
}

function deleteWorkEntry(url) {
    if (confirm('Delete this entry?')) {
        const form = document.getElementById('adminDeleteForm');
        form.action = url;
        form.submit();
    }
}
</script>
@endsection
 