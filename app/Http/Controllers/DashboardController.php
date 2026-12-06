<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Client;
use App\Models\Staff;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Task;
use App\Models\Department;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        if ($user->role === 'Staff') {
            $myTasks = Task::with(['client', 'submissions'])->where('staff_id', $user->id)->latest()->get();
            $myClientsCount = $user->assignments()->where('status', 'Active')->count();
            $completedCount = $myTasks->where('status', 'Completed')->count();
            $inProgressCount = $myTasks->where('status', 'In Progress')->count();
            $pendingCount = $myTasks->where('status', 'Pending')->count();
            $urgentTasks = Task::with('client')
                ->where('staff_id', $user->id)
                ->where('status', '!=', 'Completed')
                ->where('deadline', '<=', Carbon::today()->addDays(2))
                ->orderBy('deadline')
                ->get();

            return view('dashboard.staff', compact(
                'myTasks',
                'myClientsCount',
                'completedCount',
                'inProgressCount',
                'pendingCount',
                'urgentTasks'
            ));
        }

        $invoiceQuery = Invoice::query();
        $paymentQuery = Payment::query();
        $taskQuery = Task::query();

        if ($fromDate && $toDate) {
            $invoiceQuery->whereBetween('invoice_date', [$fromDate, $toDate]);
            $paymentQuery->whereBetween('payment_date', [$fromDate, $toDate]);
            $taskQuery->whereBetween('deadline', [$fromDate, $toDate]);
        }

        $totalClients = Client::count();
        $totalStaff = Staff::where('status', 'Active')->count();
        $totalInvoiced = (clone $invoiceQuery)->sum('total_amount');
        $totalRevenue = (clone $paymentQuery)->sum('amount_paid');
        $pendingAmount = max(0, $totalInvoiced - $totalRevenue);
        $overdueInvoices = Invoice::where('due_date', '<', Carbon::today())
            ->whereIn('status', ['Pending', 'Partially Paid', 'Overdue'])
            ->count();

        $overdueInvoiceList = Invoice::with('client')
            ->where('due_date', '<', Carbon::today())
            ->where('status', '!=', 'Paid')
            ->orderBy('due_date')
            ->get();

        $urgentTaskList = Task::with(['client', 'staff'])
            ->where('status', '!=', 'Completed')
            ->where('deadline', '<=', Carbon::today()->addDays(2))
            ->orderBy('deadline')
            ->get();

        $clientStatusData = Client::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $monthlyRevenueData = Payment::select(
                DB::raw("DATE_FORMAT(payment_date, '%b %Y') as month"),
                DB::raw('SUM(amount_paid) as total'),
                DB::raw('MIN(payment_date) as sort_date')
            )
            ->groupBy('month')
            ->orderBy('sort_date')
            ->pluck('total', 'month')
            ->toArray();

        $paymentStatusData = [
            'Received' => (float) $totalRevenue,
            'Pending' => (float) max(0, Invoice::where('due_date', '>=', Carbon::today())->sum('total_amount') - Payment::whereHas('invoice', function ($q) {
                $q->where('due_date', '>=', Carbon::today());
            })->sum('amount_paid')),
            'Overdue' => (float) Invoice::where('due_date', '<', Carbon::today())->where('status', '!=', 'Paid')->get()->sum(function ($inv) {
                return $inv->pending_amount;
            }),
        ];

        $departments = Department::withCount(['staff as tasks_count' => function ($query) {
            $query->join('tasks', 'staff.id', '=', 'tasks.staff_id');
        }])->get();
        $deptTaskLabels = $departments->pluck('name')->toArray();
        $deptTaskCounts = $departments->pluck('tasks_count')->toArray();

        $taskStatusData = [
            'Completed' => (clone $taskQuery)->where('status', 'Completed')->count(),
            'In Progress' => (clone $taskQuery)->where('status', 'In Progress')->count(),
            'Pending' => (clone $taskQuery)->where('status', 'Pending')->count(),
        ];

        $staffList = Staff::where('role', '!=', 'Admin')->get();
        $staffNames = $staffList->pluck('name')->toArray();
        $staffCompletedTasks = $staffList->map(fn($s) => $s->tasks()->where('status', 'Completed')->count())->toArray();
        $staffPendingTasks = $staffList->map(fn($s) => $s->tasks()->where('status', '!=', 'Completed')->count())->toArray();

        $clientsWithInvoices = Client::with('invoices.payments')->get();
        $clientOutstandingLabels = [];
        $clientOutstandingValues = [];
        foreach ($clientsWithInvoices as $c) {
            $pending = $c->invoices->sum(fn($inv) => $inv->pending_amount);
            if ($pending > 0) {
                $clientOutstandingLabels[] = $c->name;
                $clientOutstandingValues[] = $pending;
            }
        }

        $serviceRevenue = DB::table('payments')
            ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->join('service_packages', 'clients.package_id', '=', 'service_packages.id')
            ->select('service_packages.category', DB::raw('SUM(payments.amount_paid) as total'))
            ->groupBy('service_packages.category')
            ->pluck('total', 'category')
            ->toArray();

        $onTimeTasks = Task::where('status', 'Completed')
            ->whereColumn('completed_date', '<=', 'deadline')
            ->count();
        $lateTasks = Task::where('status', 'Completed')
            ->whereColumn('completed_date', '>', 'deadline')
            ->count();
        $overdueOpenTasks = Task::where('status', '!=', 'Completed')
            ->where('deadline', '<', Carbon::today())
            ->count();

        $monthlyTasksTrend = Task::where('status', 'Completed')
            ->whereNotNull('completed_date')
            ->select(
                DB::raw("DATE_FORMAT(completed_date, '%b %Y') as month"),
                DB::raw('COUNT(*) as total'),
                DB::raw('MIN(completed_date) as sort_date')
            )
            ->groupBy('month')
            ->orderBy('sort_date')
            ->pluck('total', 'month')
            ->toArray();

        $recentTasks = Task::with(['client', 'staff'])->latest()->take(5)->get();
        $upcomingInvoices = Invoice::with('client')->where('status', '!=', 'Paid')->orderBy('due_date')->take(5)->get();

        return view('dashboard.admin', compact(
            'fromDate',
            'toDate',
            'totalClients',
            'totalStaff',
            'totalInvoiced',
            'totalRevenue',
            'pendingAmount',
            'overdueInvoices',
            'overdueInvoiceList',
            'urgentTaskList',
            'clientStatusData',
            'monthlyRevenueData',
            'paymentStatusData',
            'deptTaskLabels',
            'deptTaskCounts',
            'taskStatusData',
            'staffNames',
            'staffCompletedTasks',
            'staffPendingTasks',
            'clientOutstandingLabels',
            'clientOutstandingValues',
            'serviceRevenue',
            'onTimeTasks',
            'lateTasks',
            'overdueOpenTasks',
            'monthlyTasksTrend',
            'recentTasks',
            'upcomingInvoices'
        ));
    }
}