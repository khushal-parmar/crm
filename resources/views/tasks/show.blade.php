@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex items-start sm:items-center gap-3.5 min-w-0">
        <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0 mt-0.5 sm:mt-0">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
        </div>
        <div class="min-w-0">
            <div class="flex items-center gap-2.5 flex-wrap">
                <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100 shrink-0">
                    {{ $task->task_code }}
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight break-words">{{ $task->title }}</h2>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 flex items-center gap-2 flex-wrap">
                <span>Client: <strong class="text-slate-700">{{ $task->client->name ?? '-' }}</strong></span>
                <span class="text-slate-300">&bull;</span>
                <span>Assigned to: <strong class="text-slate-700">{{ $task->staff->name ?? '-' }}</strong></span>
            </p>
        </div>
    </div>

    <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/80 text-xs sm:text-sm font-semibold shadow-2xs w-full sm:w-fit shrink-0 transition">
        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        <span>Back to Tasks</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <!-- Task Information Card -->
        <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
            <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Task Information &amp; Parameters</h3>
                    <p class="text-[11px] text-slate-500">Deliverable instructions, priority level, deadline, and current status</p>
                </div>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                <div class="bg-slate-50/80 p-4 rounded-xl border border-slate-200/70">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Instructions &amp; Description</p>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed break-words">{{ $task->description ?? 'No additional instructions.' }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-200/70">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1.5">Priority</span>
                        @if($task->priority === 'High')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 ring-1 ring-rose-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                High
                            </span>
                        @elseif($task->priority === 'Medium')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Medium
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 ring-1 ring-slate-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                {{ $task->priority }}
                            </span>
                        @endif
                    </div>

                    <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-200/70">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1.5">Deadline</span>
                        <div class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-slate-800">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ $task->deadline->format('d-M-Y') }}</span>
                        </div>
                    </div>

                    <div class="p-3.5 bg-slate-50/70 rounded-xl border border-slate-200/70">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1.5">Current Status</span>
                        @if($task->status === 'Completed')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Completed
                            </span>
                        @elseif($task->status === 'In Progress')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                In Progress
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                {{ $task->status }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Work Submissions & Client Feedback Card -->
        <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
            <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Work Submissions &amp; Client Feedback</h3>
                        <p class="text-[11px] text-slate-500">Deliverable uploads, external review links, and approval notes</p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-xs font-bold text-slate-700">
                    {{ $task->submissions->count() }} Submissions
                </span>
            </div>

            <div class="p-5 sm:p-6 space-y-4">
                @forelse($task->submissions as $sub)
                    <div class="p-4 sm:p-5 border border-slate-200/80 rounded-2xl bg-slate-50/60 hover:bg-slate-50 transition">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2.5 mb-3">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 font-bold text-xs">
                                    {{ $sub->submission_code }}
                                </span>
                                <span class="text-xs font-medium text-slate-500">
                                    Uploaded {{ $sub->upload_date->format('d-M-Y') }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold bg-slate-200/80 text-slate-700">
                                    Internal: {{ $sub->review_status }}
                                </span>

                                @if($sub->client_status === 'Approved')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Client: Approved
                                    </span>
                                @elseif($sub->client_status === 'Changes Requested')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-semibold bg-rose-50 text-rose-700 ring-1 ring-rose-600/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Client: Changes Requested
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full font-semibold bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Client: {{ $sub->client_status }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            @if($sub->file_path)
                                <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-indigo-50 text-indigo-600 border border-slate-200/80 text-xs font-semibold shadow-2xs transition break-all">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span>Download File ({{ $sub->file_name }})</span>
                                </a>
                            @endif

                            @if($sub->work_link)
                                <a href="{{ $sub->work_link }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-emerald-50 text-emerald-700 border border-slate-200/80 text-xs font-semibold shadow-2xs transition">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    <span>Open Work Link</span>
                                </a>
                            @endif
                        </div>

                        @if($sub->client_feedback)
                            <div class="mt-3 p-3 bg-white border border-slate-200/80 rounded-xl text-xs text-slate-700 leading-relaxed break-words flex items-start gap-2">
                                <svg class="w-4 h-4 text-indigo-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                </svg>
                                <div>
                                    <strong class="text-slate-900">Client Note:</strong> {{ $sub->client_feedback }}
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-8 text-center">
                        <p class="text-xs sm:text-sm text-slate-400">No submissions uploaded yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Activity Timeline Card -->
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden h-fit">
        <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Activity Timeline</h3>
                <p class="text-[11px] text-slate-500">Chronological audit trail of task updates</p>
            </div>
        </div>

        <div class="p-5 sm:p-6">
            @if($task->activities->isNotEmpty())
                <div class="space-y-5 border-l-2 border-indigo-100 pl-4 ml-2">
                    @foreach($task->activities as $act)
                        <div class="relative">
                            <span class="w-3 h-3 rounded-full bg-indigo-600 ring-4 ring-indigo-50 absolute -left-[23px] top-0.5"></span>
                            <p class="text-xs font-bold text-slate-900 break-words leading-snug">{{ $act->action }}</p>
                            <p class="text-[11px] font-medium text-slate-600 mt-1">
                                {{ $act->actor_name }} <span class="text-indigo-600">({{ $act->actor_role }})</span>
                            </p>
                            <p class="text-[10px] text-slate-400 mt-0.5">{{ $act->created_at->format('d-M-Y h:i A') }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400 text-center py-6">No activity recorded yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection