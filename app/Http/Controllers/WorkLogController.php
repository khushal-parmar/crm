<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Staff;
use App\Models\StaffWorkLog;
use App\Models\WorkLogClient;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
    private string $tz = 'Asia/Kolkata';

    private function activeCompanyId(): ?int
    {
        $user = auth()->user();

        if ($user && $user->company_id !== null) {
            return (int) $user->company_id;
        }

        if (session()->has('active_company_id')) {
            return (int) session('active_company_id');
        }

        return null;
    }

    public function staffWork(Request $request)
    {
        $staff = auth()->user();
        $data = $this->buildCalendarData($staff, $request->month, $request->year);

        return view('work.staff_calendar', $data);
    }

    public function acceptWork(StaffWorkLog $workLog)
    {
        $staff = auth()->user();

        if ($workLog->staff_id !== $staff->id) {
            abort(403);
        }

        $today = Carbon::today($this->tz);
        $now = Carbon::now($this->tz);
        $workDate = $workLog->work_date->copy()->timezone($this->tz)->startOfDay();

        if ($workDate->gt($today)) {
            return back()->withErrors(['work' => 'This work is not active yet.']);
        }

        if ($workLog->workflow_status === 'Done') {
            return back()->with('success', 'Work is already marked Done.');
        }

        if ($workDate->lt($today) || ($workDate->isSameDay($today) && $now->hour >= 18)) {
            return back()->withErrors(['work' => 'Deadline (6:00 PM) has passed for this date.']);
        }

        $workLog->update([
            'workflow_status' => 'Accepted',
            'accepted_at' => $now,
            'status' => 'Present',
        ]);

        return back()->with('success', 'Work accepted! You are marked Present. Please complete clients and Final Submit before 6:00 PM.');
    }

    public function toggleClientDone(StaffWorkLog $workLog, WorkLogClient $workLogClient)
    {
        $staff = auth()->user();

        if ($workLog->staff_id !== $staff->id || $workLogClient->staff_work_log_id !== $workLog->id) {
            abort(403);
        }

        $newStatus = $workLogClient->status === 'Done' ? 'Pending' : 'Done';

        $workLogClient->update([
            'status' => $newStatus,
            'completed_at' => $newStatus === 'Done' ? Carbon::now($this->tz) : null,
        ]);

        return back()->with('success', ($workLogClient->client->name ?? 'Client') . ' marked as ' . $newStatus . '.');
    }

    public function uploadClientWork(Request $request, StaffWorkLog $workLog, WorkLogClient $workLogClient)
    {
        $staff = auth()->user();

        if ($workLog->staff_id !== $staff->id || $workLogClient->staff_work_log_id !== $workLog->id) {
            abort(403);
        }

        $request->validate([
            'work_file' => 'required|file|max:10240',
        ]);

        $path = $request->file('work_file')->store('work_log_clients', 'public');

        $workLogClient->update([
            'work_file' => $path,
        ]);

        return back()->with('success', 'File uploaded for ' . ($workLogClient->client->name ?? 'Client') . '.');
    }

    public function doneWork(Request $request, StaffWorkLog $workLog)
    {
        $staff = auth()->user();

        if ($workLog->staff_id !== $staff->id) {
            abort(403);
        }

        $today = Carbon::today($this->tz);
        $now = Carbon::now($this->tz);
        $workDate = $workLog->work_date->copy()->timezone($this->tz)->startOfDay();

        if ($workDate->gt($today)) {
            return back()->withErrors(['work' => 'This work is not active yet.']);
        }

        if ($workLog->workflow_status !== 'Accepted') {
            return back()->withErrors(['work' => 'Please accept the work first before Final Submit.']);
        }

        if ($workDate->lt($today) || ($workDate->isSameDay($today) && $now->hour >= 18)) {
            return back()->withErrors(['work' => 'The 6:00 PM deadline has passed. Status is auto-set to Absent.']);
        }

        $pendingCount = $workLog->clients()->where('status', 'Pending')->count();

        if ($pendingCount > 0) {
            $request->validate([
                'pending_reason' => 'required|string|min:3|max:1000',
            ], [
                'pending_reason.required' => 'Some clients are still pending. Please enter a reason before Final Submit.',
            ]);
        }

        $workLog->update([
            'workflow_status' => 'Done',
            'completed_at' => $now,
            'submitted_at' => $now,
            'pending_reason' => $pendingCount > 0 ? $request->pending_reason : null,
            'status' => 'Present',
        ]);

        return back()->with('success', $pendingCount === 0
            ? 'All client work completed & Final Submitted! Attendance locked as Present.'
            : 'Final Submitted with pending reason. Attendance locked as Present.');
    }

    public function submitWork(Request $request)
    {
        $request->validate([
            'work_date' => 'required|date',
            'work_description' => 'required|string|max:2000',
            'work_link' => 'nullable|url|max:500',
        ]);

        $staff = auth()->user();
        $today = Carbon::today($this->tz);
        $date = Carbon::parse($request->work_date, $this->tz)->startOfDay();

        if ($date->gt($today)) {
            return back()->withErrors(['work_date' => 'You cannot submit work for future dates.']);
        }

        $existing = StaffWorkLog::where('staff_id', $staff->id)
            ->whereDate('work_date', $date->format('Y-m-d'))
            ->first();

        if ($existing && $existing->is_admin_override) {
            return back()->withErrors(['work_date' => 'Admin has locked this date manually.']);
        }

        StaffWorkLog::updateOrCreate(
            [
                'staff_id' => $staff->id,
                'work_date' => $date->format('Y-m-d'),
            ],
            [
                'company_id' => $staff->company_id ?? $this->activeCompanyId(),
                'branch_id' => $staff->branch_id,
                'work_description' => $request->work_description,
                'work_link' => $request->work_link,
                'status' => 'Present',
                'workflow_status' => 'Done',
                'completed_at' => Carbon::now($this->tz),
                'submitted_at' => Carbon::now($this->tz),
            ]
        );

        return back()->with('success', 'Work submitted & attendance marked Present for ' . $date->format('d-M-Y') . '!');
    }

    public function adminIndex(Request $request)
    {
        $companyId = $this->activeCompanyId();

        $staffQuery = Staff::orderBy('name');
        if ($companyId !== null) {
            $staffQuery->where('company_id', $companyId);
        }
        $staffList = $staffQuery->get();

        if (!$request->filled('staff_id')) {
            $today = Carbon::today($this->tz);
            $todayLogs = StaffWorkLog::whereDate('work_date', $today->format('Y-m-d'))->get()->keyBy('staff_id');

            $staffSummaries = $staffList->map(function ($member) use ($todayLogs, $today) {
                $log = $todayLogs->get($member->id);
                $resolved = $this->resolveDayStatus($log, $today, $today, $today->isSunday());

                return [
                    'staff' => $member,
                    'today_status' => $resolved['status'],
                    'workflow_status' => $log?->workflow_status,
                ];
            });

            return view('work.admin_index', compact('staffSummaries'));
        }

        $selectedStaffQuery = Staff::query();
        if ($companyId !== null) {
            $selectedStaffQuery->where('company_id', $companyId);
        }
        $selectedStaff = $selectedStaffQuery->findOrFail($request->staff_id);

        $data = $this->buildCalendarData($selectedStaff, $request->month, $request->year);
        $data['staffList'] = $staffList;

        $clientsQuery = Client::with('package')->where('status', 'Active')->orderBy('name');
        if ($companyId !== null) {
            $clientsQuery->where('company_id', $companyId);
        }
        $data['clients'] = $clientsQuery->get();

        return view('work.admin_calendar', $data);
    }

    public function adminStoreOrUpdate(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'work_date' => 'required|date',
            'action_mode' => 'required|in:assign,override',
            'status' => 'nullable|in:Present,Absent,Holiday,Half Day',
            'work_description' => 'nullable|string|max:2000',
            'work_link' => 'nullable|string|max:500',
            'admin_remark' => 'nullable|string|max:500',
            'client_ids' => 'nullable|array',
            'client_ids.*' => 'exists:clients,id',
            'client_works' => 'nullable|array',
        ]);

        $companyId = $this->activeCompanyId();
        $targetStaffQuery = Staff::query();
        if ($companyId !== null) {
            $targetStaffQuery->where('company_id', $companyId);
        }
        $targetStaff = $targetStaffQuery->findOrFail($request->staff_id);

        $dateStr = Carbon::parse($request->work_date, $this->tz)->format('Y-m-d');

        if ($request->action_mode === 'assign') {
            $workLog = StaffWorkLog::updateOrCreate(
                [
                    'staff_id' => $targetStaff->id,
                    'work_date' => $dateStr,
                ],
                [
                    'company_id' => $targetStaff->company_id ?? $companyId,
                    'branch_id' => $targetStaff->branch_id,
                    'assigned_by' => auth()->id(),
                    'work_description' => $request->work_description,
                    'work_link' => $request->work_link,
                    'admin_remark' => $request->admin_remark,
                    'status' => 'Absent',
                    'workflow_status' => 'Assigned',
                    'accepted_at' => null,
                    'completed_at' => null,
                    'submitted_at' => null,
                    'pending_reason' => null,
                    'is_admin_override' => false,
                ]
            );

            $clientIds = $request->input('client_ids', []);
            $workLog->clients()->delete();
            foreach ($clientIds as $cid) {
                WorkLogClient::create([
                    'staff_work_log_id' => $workLog->id,
                    'client_id' => $cid,
                    'work_description' => $request->input("client_works.$cid", ''),
                    'status' => 'Pending',
                ]);
            }

            return back()->with('success', 'Work assigned for ' . Carbon::parse($dateStr, $this->tz)->format('d-M-Y') . ' with ' . count($clientIds) . ' client(s).');
        }

        $status = $request->status ?? 'Present';

        StaffWorkLog::updateOrCreate(
            [
                'staff_id' => $targetStaff->id,
                'work_date' => $dateStr,
            ],
            [
                'company_id' => $targetStaff->company_id ?? $companyId,
                'branch_id' => $targetStaff->branch_id,
                'assigned_by' => auth()->id(),
                'status' => $status,
                'work_description' => $request->work_description,
                'work_link' => $request->work_link,
                'admin_remark' => $request->admin_remark,
                'is_admin_override' => true,
            ]
        );

        return back()->with('success', 'Manual override saved (' . $status . ') for ' . Carbon::parse($dateStr, $this->tz)->format('d-M-Y') . '.');
    }

    public function adminUpdateSalary(Request $request, Staff $staff)
    {
        $request->validate([
            'monthly_salary' => 'required|numeric|min:0',
        ]);

        $staff->update(['monthly_salary' => $request->monthly_salary]);

        return back()->with('success', 'Monthly salary updated for ' . $staff->name . '.');
    }

    public function adminDestroy(StaffWorkLog $workLog)
    {
        $workLog->delete();

        return back()->with('success', 'Work log entry deleted.');
    }

    private function buildCalendarData(Staff $staff, $monthParam = null, $yearParam = null): array
    {
        $now = Carbon::now($this->tz);
        $today = Carbon::today($this->tz);

        $month = (int) ($monthParam ?: $now->month);
        $year = (int) ($yearParam ?: $now->year);

        $startOfMonth = Carbon::createFromDate($year, $month, 1, $this->tz)->startOfMonth();
        $daysInMonth = $startOfMonth->daysInMonth;

        $monthlySalary = (float) ($staff->monthly_salary ?? 0);
        $perDaySalary = $daysInMonth > 0 ? round($monthlySalary / $daysInMonth, 2) : 0;

        $logs = StaffWorkLog::with('clients.client')
            ->where('staff_id', $staff->id)
            ->whereYear('work_date', $year)
            ->whereMonth('work_date', $month)
            ->get()
            ->keyBy(fn ($item) => $item->work_date->format('Y-m-d'));

        $calendarDays = [];
        $presentCount = 0;
        $holidayCount = 0;
        $halfDayCount = 0;
        $absentCount = 0;
        $payableSalary = 0;
        $cutSalary = 0;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = Carbon::createFromDate($year, $month, $day, $this->tz)->startOfDay();
            $dateStr = $currentDate->format('Y-m-d');
            $isSunday = $currentDate->isSunday();
            $isToday = $currentDate->isSameDay($today);
            $isFuture = $currentDate->gt($today);
            $log = $logs->get($dateStr);

            $resolved = $this->resolveDayStatus($log, $currentDate, $today, $isSunday);
            $status = $resolved['status'];

            $dayEarned = 0;
            $dayCut = 0;

            if ($status === 'Present' || $status === 'Holiday') {
                $dayEarned = $perDaySalary;
                if ($status === 'Present') {
                    $presentCount++;
                }
                if ($status === 'Holiday') {
                    $holidayCount++;
                }
            } elseif ($status === 'Half Day') {
                $dayEarned = round($perDaySalary / 2, 2);
                $dayCut = round($perDaySalary / 2, 2);
                $halfDayCount++;
            } elseif ($status === 'Absent') {
                $dayEarned = 0;
                $dayCut = $perDaySalary;
                $absentCount++;
            }

            $payableSalary += $dayEarned;
            $cutSalary += $dayCut;

            $calendarDays[] = [
                'date' => $currentDate,
                'date_str' => $dateStr,
                'day_num' => $day,
                'day_name' => $currentDate->format('D'),
                'is_sunday' => $isSunday,
                'is_today' => $isToday,
                'is_future' => $isFuture,
                'status' => $status,
                'sub_label' => $resolved['sub_label'],
                'per_day_salary' => $perDaySalary,
                'day_earned' => $dayEarned,
                'day_cut' => $dayCut,
                'log' => $log,
            ];
        }

        if ($absentCount === 0 && $halfDayCount === 0 && $startOfMonth->lt($today->copy()->startOfMonth())) {
            $payableSalary = $monthlySalary;
        }

        return [
            'staff' => $staff,
            'month' => $month,
            'year' => $year,
            'startOfMonth' => $startOfMonth,
            'firstDayOfWeek' => $startOfMonth->dayOfWeek,
            'daysInMonth' => $daysInMonth,
            'calendarDays' => $calendarDays,
            'monthlySalary' => $monthlySalary,
            'perDaySalary' => $perDaySalary,
            'presentCount' => $presentCount,
            'holidayCount' => $holidayCount,
            'halfDayCount' => $halfDayCount,
            'absentCount' => $absentCount,
            'payableSalary' => round($payableSalary, 2),
            'cutSalary' => round($cutSalary, 2),
        ];
    }

    private function resolveDayStatus(?StaffWorkLog $log, Carbon $currentDate, Carbon $today, bool $isSunday): array
    {
        $dayStart = $currentDate->copy()->startOfDay();
        $todayStart = $today->copy()->startOfDay();

        $isPast = $dayStart->lt($todayStart);
        $isToday = $dayStart->isSameDay($todayStart);
        $isFuture = $dayStart->gt($todayStart);
        $after6PM = Carbon::now($this->tz)->hour >= 18;

        if ($log && $log->is_admin_override) {
            return [
                'status' => $log->status,
                'sub_label' => 'Admin Override',
            ];
        }

        if ($log && $log->workflow_status) {
            if ($log->workflow_status === 'Done') {
                return [
                    'status' => 'Present',
                    'sub_label' => 'Done',
                ];
            }

            if ($log->workflow_status === 'Accepted') {
                if ($isPast || ($isToday && $after6PM)) {
                    return [
                        'status' => 'Absent',
                        'sub_label' => 'Missed 6 PM Done',
                    ];
                }

                return [
                    'status' => 'Present',
                    'sub_label' => 'Accepted (Done before 6 PM)',
                ];
            }

            if ($log->workflow_status === 'Assigned') {
                if ($isFuture) {
                    return [
                        'status' => 'Upcoming',
                        'sub_label' => 'Assigned (Upcoming)',
                    ];
                }

                return [
                    'status' => 'Absent',
                    'sub_label' => 'Pending Accept',
                ];
            }
        }

        if ($log) {
            return [
                'status' => $log->status,
                'sub_label' => $log->status,
            ];
        }

        if ($isSunday) {
            return [
                'status' => 'Holiday',
                'sub_label' => 'Sunday Paid Off',
            ];
        }

        if ($isPast) {
            return [
                'status' => 'Absent',
                'sub_label' => 'No work submitted',
            ];
        }

        if ($isToday) {
            return [
                'status' => 'Pending Today',
                'sub_label' => 'Pending Today',
            ];
        }

        return [
            'status' => 'Upcoming',
            'sub_label' => 'Upcoming',
        ];
    }
}