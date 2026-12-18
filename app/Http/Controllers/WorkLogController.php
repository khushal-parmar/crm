<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffWorkLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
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

        if ($workLog->work_date->gt(Carbon::today())) {
            return back()->withErrors(['work' => 'This work is not active yet.']);
        }

        if ($workLog->workflow_status === 'Done') {
            return back()->with('success', 'Work is already marked Done.');
        }

        if ($workLog->work_date->lt(Carbon::today()) || ($workLog->work_date->isToday() && now()->hour >= 18)) {
            return back()->withErrors(['work' => 'Deadline (6:00 PM) has passed for this date.']);
        }

        $workLog->update([
            'workflow_status' => 'Accepted',
            'accepted_at' => now(),
            'status' => 'Present',
        ]);

        return back()->with('success', 'Work accepted! You are marked Present. Please click Done before 6:00 PM.');
    }

    public function doneWork(StaffWorkLog $workLog)
    {
        $staff = auth()->user();

        if ($workLog->staff_id !== $staff->id) {
            abort(403);
        }

        if ($workLog->work_date->gt(Carbon::today())) {
            return back()->withErrors(['work' => 'This work is not active yet.']);
        }

        if ($workLog->workflow_status !== 'Accepted') {
            return back()->withErrors(['work' => 'Please accept the work first before marking it Done.']);
        }

        if ($workLog->work_date->lt(Carbon::today()) || ($workLog->work_date->isToday() && now()->hour >= 18)) {
            return back()->withErrors(['work' => 'The 6:00 PM deadline has passed. Status is auto-set to Absent.']);
        }

        $workLog->update([
            'workflow_status' => 'Done',
            'completed_at' => now(),
            'status' => 'Present',
        ]);

        return back()->with('success', 'Work completed! Your attendance is locked as Present.');
    }

    public function submitWork(Request $request)
    {
        $request->validate([
            'work_date' => 'required|date',
            'work_description' => 'required|string|max:2000',
            'work_link' => 'nullable|url|max:500',
        ]);

        $staff = auth()->user();
        $date = Carbon::parse($request->work_date);

        if ($date->gt(Carbon::today())) {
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
                'work_description' => $request->work_description,
                'work_link' => $request->work_link,
                'status' => 'Present',
                'workflow_status' => 'Done',
                'completed_at' => now(),
            ]
        );

        return back()->with('success', 'Work submitted & attendance marked Present for ' . $date->format('d-M-Y') . '!');
    }

    public function adminIndex(Request $request)
    {
        $staffList = Staff::orderBy('name')->get();

        // Jo staff_id select na hoy to badha staff na nana cards grid batavo
        if (!$request->filled('staff_id')) {
            $today = Carbon::today();
            $todayLogs = StaffWorkLog::whereDate('work_date', $today)->get()->keyBy('staff_id');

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

        $selectedStaff = Staff::findOrFail($request->staff_id);
        $data = $this->buildCalendarData($selectedStaff, $request->month, $request->year);
        $data['staffList'] = $staffList;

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
        ]);

        $dateStr = Carbon::parse($request->work_date)->format('Y-m-d');

        if ($request->action_mode === 'assign') {
            StaffWorkLog::updateOrCreate(
                [
                    'staff_id' => $request->staff_id,
                    'work_date' => $dateStr,
                ],
                [
                    'assigned_by' => auth()->id(),
                    'work_description' => $request->work_description,
                    'work_link' => $request->work_link,
                    'admin_remark' => $request->admin_remark,
                    'status' => 'Absent',
                    'workflow_status' => 'Assigned',
                    'accepted_at' => null,
                    'completed_at' => null,
                    'is_admin_override' => false,
                ]
            );

            return back()->with('success', 'Work assigned for ' . Carbon::parse($dateStr)->format('d-M-Y') . '. Staff will see it on that date.');
        }

        // Manual Admin Override (6:00 PM rule skip thase)
        $status = $request->status ?? 'Present';

        StaffWorkLog::updateOrCreate(
            [
                'staff_id' => $request->staff_id,
                'work_date' => $dateStr,
            ],
            [
                'assigned_by' => auth()->id(),
                'status' => $status,
                'work_description' => $request->work_description,
                'work_link' => $request->work_link,
                'admin_remark' => $request->admin_remark,
                'is_admin_override' => true,
            ]
        );

        return back()->with('success', 'Manual override saved (' . $status . ') for ' . Carbon::parse($dateStr)->format('d-M-Y') . '.');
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
        $month = (int) ($monthParam ?: now()->month);
        $year = (int) ($yearParam ?: now()->year);

        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $daysInMonth = $startOfMonth->daysInMonth;
        $today = Carbon::today();

        $monthlySalary = (float) ($staff->monthly_salary ?? 0);
        $perDaySalary = $daysInMonth > 0 ? round($monthlySalary / $daysInMonth, 2) : 0;

        $logs = StaffWorkLog::where('staff_id', $staff->id)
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
            $currentDate = Carbon::createFromDate($year, $month, $day);
            $dateStr = $currentDate->format('Y-m-d');
            $isSunday = $currentDate->isSunday();
            $log = $logs->get($dateStr);

            $resolved = $this->resolveDayStatus($log, $currentDate, $today, $isSunday);
            $status = $resolved['status'];

            $dayEarned = 0;
            $dayCut = 0;

            if ($status === 'Present' || $status === 'Holiday') {
                $dayEarned = $perDaySalary;
                if ($status === 'Present') $presentCount++;
                if ($status === 'Holiday') $holidayCount++;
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
                'is_today' => $currentDate->isToday(),
                'is_future' => $currentDate->gt($today),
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
        $isPast = $currentDate->lt($today);
        $isToday = $currentDate->isToday();
        $isFuture = $currentDate->gt($today);
        $after6PM = now()->hour >= 18;

        // 1. Admin manual override hamesha top priority par rese
        if ($log && $log->is_admin_override) {
            return [
                'status' => $log->status,
                'sub_label' => 'Admin Override',
            ];
        }

        // 2. Assigned work workflow (Assign -> Accept -> Done before 6 PM)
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

        // 3. Normal self-submitted entry
        if ($log) {
            return [
                'status' => $log->status,
                'sub_label' => $log->status,
            ];
        }

        // 4. Sunday Paid Holiday
        if ($isSunday) {
            return [
                'status' => 'Holiday',
                'sub_label' => 'Sunday Paid Off',
            ];
        }

        // 5. No log on past / today / future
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