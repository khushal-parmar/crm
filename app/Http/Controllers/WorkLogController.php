<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffWorkLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WorkLogController extends Controller
{
    /**
     * Staff View: Own Monthly Calendar + Work Submit + Salary Summary
     */
    public function staffWork(Request $request)
    {
        $staff = auth()->user();
        $data = $this->buildCalendarData($staff, $request->month, $request->year);

        return view('work.staff_calendar', $data);
    }

    /**
     * Staff Action: Submit Daily Work & Mark Present
     */
    public function submitWork(Request $request)
    {
        $request->validate([
            'work_date' => 'required|date',
            'work_description' => 'required|string|max:2000',
            'work_link' => 'nullable|url|max:500',
        ]);

        $staff = auth()->user();
        $date = Carbon::parse($request->work_date);

        if ($date->isFuture() && !$date->isToday()) {
            return back()->withErrors(['work_date' => 'You cannot submit work for future dates.']);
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
            ]
        );

        return back()->with('success', 'Work submitted & attendance marked Present for ' . $date->format('d-M-Y') . '!');
    }

    /**
     * Admin View: Monitor Any Staff's Calendar, Work Logs & Edit Salary/Attendance
     */
    public function adminIndex(Request $request)
    {
        $staffList = Staff::orderBy('name')->get();
        $selectedStaffId = $request->staff_id ?? ($staffList->first()->id ?? auth()->id());
        $selectedStaff = Staff::findOrFail($selectedStaffId);

        $data = $this->buildCalendarData($selectedStaff, $request->month, $request->year);
        $data['staffList'] = $staffList;

        return view('work.admin_calendar', $data);
    }

    /**
     * Admin Action: Add or Edit Any Date's Work Log / Attendance Status
     */
    public function adminStoreOrUpdate(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'work_date' => 'required|date',
            'status' => 'required|in:Present,Absent,Holiday,Half Day',
            'work_description' => 'nullable|string|max:2000',
            'work_link' => 'nullable|string|max:500',
            'admin_remark' => 'nullable|string|max:500',
        ]);

        StaffWorkLog::updateOrCreate(
            [
                'staff_id' => $request->staff_id,
                'work_date' => Carbon::parse($request->work_date)->format('Y-m-d'),
            ],
            [
                'status' => $request->status,
                'work_description' => $request->work_description,
                'work_link' => $request->work_link,
                'admin_remark' => $request->admin_remark,
            ]
        );

        return back()->with('success', 'Work log & attendance updated successfully.');
    }

    /**
     * Admin Action: Update Staff Monthly Salary Quickly
     */
    public function adminUpdateSalary(Request $request, Staff $staff)
    {
        $request->validate([
            'monthly_salary' => 'required|numeric|min:0',
        ]);

        $staff->update(['monthly_salary' => $request->monthly_salary]);

        return back()->with('success', 'Monthly salary updated for ' . $staff->name . '.');
    }

    /**
     * Admin Action: Delete a Work Log Entry
     */
    public function adminDestroy(StaffWorkLog $workLog)
    {
        $workLog->delete();

        return back()->with('success', 'Work log entry deleted.');
    }

    /**
     * Core Calendar & Salary Calculation Engine
     */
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

            if ($log) {
                $status = $log->status;
            } elseif ($isSunday) {
                $status = 'Holiday';
            } elseif ($currentDate->lt($today)) {
                $status = 'Absent';
            } elseif ($currentDate->isToday()) {
                $status = 'Pending Today';
            } else {
                $status = 'Upcoming';
            }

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
}