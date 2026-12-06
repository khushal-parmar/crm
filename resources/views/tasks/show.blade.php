@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 mb-5 sm:mb-6">
    <div class="min-w-0">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 break-words">{{ $task->task_code }} - {{ $task->title }}</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Client: {{ $task->client->name ?? '-' }} | Assigned to: {{ $task->staff->name ?? '-' }}</p>
    </div>
    <a href="{{ route('tasks.index') }}" class="px-4 py-2.5 sm:py-2 bg-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-300 w-full sm:w-fit text-center shrink-0 transition">
        Back to Tasks
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
    <div class="lg:col-span-2 space-y-5 sm:space-y-6">
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-base font-bold text-slate-800 mb-3">Task Information</h3>
            <p class="text-xs sm:text-sm text-slate-600 mb-4 leading-relaxed break-words">{{ $task->description ?? 'No additional instructions.' }}</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 text-xs bg-slate-50 p-3.5 sm:p-4 rounded-lg">
                <div><span class="text-slate-400 block">Priority</span><strong class="text-slate-800 text-sm sm:text-xs">{{ $task->priority }}</strong></div>
                <div><span class="text-slate-400 block">Deadline</span><strong class="text-slate-800 text-sm sm:text-xs">{{ $task->deadline->format('d-M-Y') }}</strong></div>
                <div><span class="text-slate-400 block">Status</span><strong class="text-slate-800 text-sm sm:text-xs">{{ $task->status }}</strong></div>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-base font-bold text-slate-800 mb-4">Work Submissions & Client Feedback</h3>
            <div class="space-y-3">
                @forelse($task->submissions as $sub)
                    <div class="p-3.5 sm:p-4 border border-slate-200 rounded-lg bg-slate-50 text-sm">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 mb-2.5">
                            <span class="font-bold text-indigo-600 text-xs sm:text-sm">{{ $sub->submission_code }} ({{ $sub->upload_date->format('d-M-Y') }})</span>
                            <div class="flex flex-wrap gap-1.5 sm:gap-2 text-xs">
                                <span class="px-2 py-0.5 rounded bg-slate-200 font-medium">Internal: {{ $sub->review_status }}</span>
                                <span class="px-2 py-0.5 rounded {{ $sub->client_status === 'Approved' ? 'bg-emerald-100 text-emerald-700' : ($sub->client_status === 'Changes Requested' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }} font-semibold">
                                    Client: {{ $sub->client_status }}
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3 sm:gap-4">
                            @if($sub->file_path)
                                <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="text-indigo-600 text-xs font-semibold hover:underline break-all">Download File ({{ $sub->file_name }})</a>
                            @endif
                            @if($sub->work_link)
                                <a href="{{ $sub->work_link }}" target="_blank" class="text-emerald-600 text-xs font-semibold hover:underline">Open Link</a>
                            @endif
                        </div>
                        @if($sub->client_feedback)
                            <p class="mt-2.5 p-2.5 bg-white border border-slate-200 rounded text-xs text-slate-700 leading-relaxed break-words">
                                <strong>Client Note:</strong> {{ $sub->client_feedback }}
                            </p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-400">No submissions uploaded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-4">Activity Timeline</h3>
        <div class="space-y-4 border-l-2 border-indigo-200 pl-4 ml-2">
            @forelse($task->activities as $act)
                <div class="relative">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 absolute -left-[21px] top-1"></span>
                    <p class="text-xs font-bold text-slate-900 break-words">{{ $act->action }}</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $act->actor_name }} ({{ $act->actor_role }})</p>
                    <p class="text-[10px] text-slate-400">{{ $act->created_at->format('d-M-Y h:i A') }}</p>
                </div>
            @empty
                <p class="text-xs text-slate-400">No activity recorded yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection