<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\WorkSubmission;
use App\Models\Task;
use App\Models\TaskActivity;
use App\Models\CrmNotification;
use Carbon\Carbon;

class WorkSubmissionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = WorkSubmission::with(['task.client', 'staff']);

        if ($user->role === 'Staff') {
            $query->where('staff_id', $user->id);
            $tasks = Task::where('staff_id', $user->id)->get();
        } else {
            $tasks = Task::with('client')->get();
        }

        $submissions = $query->latest()->get();

        return view('submissions.index', compact('submissions', 'tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'work_file' => 'nullable|file|max:10240',
            'work_link' => 'nullable|url|max:500',
            'comments' => 'nullable|string',
        ]);

        if (!$request->hasFile('work_file') && !$request->filled('work_link')) {
            return back()->withErrors(['work_file' => 'Please upload a file or provide a work link.']);
        }

        $fileName = null;
        $filePath = null;

        if ($request->hasFile('work_file')) {
            $file = $request->file('work_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('submissions', $fileName, 'public');
        }

        $lastId = WorkSubmission::max('id') ?? 0;
        $code = 'SUB' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $submission = WorkSubmission::create([
            'submission_code' => $code,
            'task_id' => $request->task_id,
            'staff_id' => Auth::id(),
            'file_name' => $fileName,
            'file_path' => $filePath,
            'work_link' => $request->work_link,
            'upload_date' => Carbon::today(),
            'review_status' => 'Awaiting Review',
            'client_status' => 'Pending',
            'comments' => $request->comments,
        ]);

        $task = $submission->task;

        TaskActivity::create([
            'task_id' => $task->id,
            'actor_name' => Auth::user()->name,
            'actor_role' => Auth::user()->role,
            'action' => 'Uploaded work submission (' . $submission->submission_code . ')',
        ]);

        CrmNotification::create([
            'recipient_type' => 'admin_manager',
            'recipient_id' => null,
            'title' => 'Work Submitted (' . $submission->submission_code . ')',
            'message' => Auth::user()->name . ' uploaded work for task: ' . $task->title,
            'link' => route('submissions.index'),
        ]);

        CrmNotification::create([
            'recipient_type' => 'client',
            'recipient_id' => $task->client_id,
            'title' => 'New Deliverable Uploaded',
            'message' => 'Work file uploaded for your task: ' . $task->title,
            'link' => route('client.dashboard'),
        ]);

        return back()->with('success', 'Work submitted successfully.');
    }

    public function review(Request $request, WorkSubmission $submission)
    {
        $request->validate([
            'review_status' => 'required|in:Approved,Revision Requested,Awaiting Review,Submitted',
            'comments' => 'nullable|string',
        ]);

        $submission->update([
            'review_status' => $request->review_status,
            'comments' => $request->comments ?? $submission->comments,
        ]);

        if ($request->review_status === 'Approved') {
            $submission->task->update([
                'status' => 'Completed',
                'completed_date' => Carbon::today(),
            ]);
        }

        TaskActivity::create([
            'task_id' => $submission->task_id,
            'actor_name' => Auth::user()->name,
            'actor_role' => Auth::user()->role,
            'action' => 'Reviewed submission ' . $submission->submission_code . ' as ' . $request->review_status,
        ]);

        CrmNotification::create([
            'recipient_type' => 'staff',
            'recipient_id' => $submission->staff_id,
            'title' => 'Submission ' . $request->review_status,
            'message' => 'Your upload ' . $submission->submission_code . ' was marked as ' . $request->review_status,
            'link' => route('submissions.index'),
        ]);

        return back()->with('success', 'Submission review updated.');
    }

    public function destroy(WorkSubmission $submission)
    {
        if ($submission->file_path && Storage::disk('public')->exists($submission->file_path)) {
            Storage::disk('public')->delete($submission->file_path);
        }

        $submission->delete();
        return back()->with('success', 'Submission deleted.');
    }
}