<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Client;
use App\Models\Staff;
use App\Models\TaskActivity;
use App\Models\CrmNotification;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Task::with(['client', 'staff.department', 'submissions']);

        if ($user->role === 'Staff') {
            $query->where('staff_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->latest()->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $clients = Client::where('status', 'Active')->get();
        $staffList = Staff::where('status', 'Active')->where('role', '!=', 'Admin')->get();
        return view('tasks.create', compact('clients', 'staffList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'staff_id' => 'required|exists:staff,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:Low,Medium,High',
            'deadline' => 'required|date',
            'status' => 'required|in:Pending,In Progress,Completed',
        ]);

        $lastId = Task::max('id') ?? 0;
        $code = 'TK' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $task = Task::create([
            'task_code' => $code,
            'client_id' => $request->client_id,
            'staff_id' => $request->staff_id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'completed_date' => $request->status === 'Completed' ? Carbon::today() : null,
        ]);

        TaskActivity::create([
            'task_id' => $task->id,
            'actor_name' => Auth::user()->name,
            'actor_role' => Auth::user()->role,
            'action' => 'Created task and assigned to ' . ($task->staff->name ?? 'Staff'),
        ]);

        CrmNotification::create([
            'recipient_type' => 'staff',
            'recipient_id' => $task->staff_id,
            'title' => 'New Task Assigned (' . $task->task_code . ')',
            'message' => $task->title . ' (Deadline: ' . $task->deadline->format('d-M-Y') . ')',
            'link' => route('tasks.show', $task),
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task assigned successfully.');
    }

    public function show(Task $task)
    {
        $task->load(['client', 'staff', 'submissions.staff', 'activities']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $clients = Client::all();
        $staffList = Staff::where('status', 'Active')->where('role', '!=', 'Admin')->get();
        return view('tasks.edit', compact('task', 'clients', 'staffList'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'staff_id' => 'required|exists:staff,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:Low,Medium,High',
            'deadline' => 'required|date',
            'status' => 'required|in:Pending,In Progress,Completed',
        ]);

        $completedDate = $task->completed_date;
        if ($request->status === 'Completed' && !$completedDate) {
            $completedDate = Carbon::today();
        } elseif ($request->status !== 'Completed') {
            $completedDate = null;
        }

        $task->update([
            'client_id' => $request->client_id,
            'staff_id' => $request->staff_id,
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'completed_date' => $completedDate,
        ]);

        TaskActivity::create([
            'task_id' => $task->id,
            'actor_name' => Auth::user()->name,
            'actor_role' => Auth::user()->role,
            'action' => 'Updated task details (Status: ' . $task->status . ')',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed',
        ]);

        $task->update([
            'status' => $request->status,
            'completed_date' => $request->status === 'Completed' ? Carbon::today() : null,
        ]);

        TaskActivity::create([
            'task_id' => $task->id,
            'actor_name' => Auth::user()->name,
            'actor_role' => Auth::user()->role,
            'action' => 'Changed task status to ' . $request->status,
        ]);

        return back()->with('success', 'Task status updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Task deleted successfully.');
    }
}