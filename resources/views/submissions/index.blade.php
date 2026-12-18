@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Work Submissions</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Upload task deliverables, share work links, and track client approval status</p>
            </div>
        </div>
    </div>

    <!-- Submit New Work Form -->
    @if(isset($tasks) && $tasks->count() > 0)
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Upload New Work Submission</h3>
                <p class="text-[11px] text-slate-500">Select an assigned task and attach deliverable file or external link</p>
            </div>
        </div>

        <form method="POST" action="{{ route('submissions.store') }}" enctype="multipart/form-data" class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Select Task <span class="text-rose-500">*</span></label>
                <select name="task_id" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                    <option value="">-- Choose Assigned Task --</option>
                    @foreach($tasks as $task)
                        <option value="{{ $task->id }}">{{ $task->task_code }} - {{ $task->title }} ({{ $task->client->name ?? 'Client' }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deliverable File <span class="text-slate-400 font-normal">(Optional)</span></label>
                <input type="file" name="file" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs sm:text-sm bg-slate-50/50 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Work / Drive / Live Link <span class="text-slate-400 font-normal">(Optional)</span></label>
                <input type="url" name="work_link" placeholder="https://..." class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
            </div>

            <div class="md:col-span-3 flex justify-end pt-1">
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-xs shadow-indigo-200 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    <span>Submit Work</span>
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Submissions History Table -->
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Submitted Deliverables Log</h3>
                    <p class="text-[11px] text-slate-500">All uploaded files, review statuses, and client feedback</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-xs font-bold text-slate-700">
                {{ $submissions->count() }} Submissions
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-4">Submission ID</th>
                        <th class="py-3.5 px-4">Task &amp; Client</th>
                        <th class="py-3.5 px-4">Submitted By</th>
                        <th class="py-3.5 px-4">File / Link</th>
                        <th class="py-3.5 px-4">Internal Review</th>
                        <th class="py-3.5 px-4">Client Status</th>
                        <th class="py-3.5 px-4 text-right">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($submissions as $sub)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 font-bold text-xs">
                                {{ $sub->submission_code }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            @if($sub->task)
                                <a href="{{ route('tasks.show', $sub->task) }}" class="font-bold text-slate-900 hover:text-indigo-600 hover:underline">
                                    {{ $sub->task->task_code }} - {{ $sub->task->title }}
                                </a>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    Client: <span class="font-medium text-slate-700">{{ $sub->task->client->name ?? '-' }}</span>
                                </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-700">
                            {{ $sub->staff->name ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex flex-wrap items-center gap-2">
                                @if($sub->file_path)
                                    <a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-semibold transition">
                                        <span>File ({{ $sub->file_name }})</span>
                                    </a>
                                @endif
                                @if($sub->work_link)
                                    <a href="{{ $sub->work_link }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold transition">
                                        <span>Open Link</span>
                                    </a>
                                @endif
                                @if(!$sub->file_path && !$sub->work_link)
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            @if(in_array(auth()->user()->role, ['Admin', 'Manager']))
                                <form method="POST" action="{{ route('submissions.review', $sub) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="review_status" onchange="this.form.submit()" class="text-xs rounded-xl px-2.5 py-1.5 font-semibold border border-slate-200 bg-slate-50 cursor-pointer">
                                        <option value="Pending" {{ $sub->review_status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Approved" {{ $sub->review_status === 'Approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="Rejected" {{ $sub->review_status === 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </form>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                    {{ $sub->review_status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            @if($sub->client_status === 'Approved')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Approved
                                </span>
                            @elseif($sub->client_status === 'Changes Requested')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 ring-1 ring-rose-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Changes Requested
                                </span> 
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    {{ $sub->client_status ?? 'Pending' }}
                                </span>
                            @endif

                            @if($sub->client_feedback)
                                <p class="text-[11px] text-slate-500 mt-1 max-w-xs truncate" title="{{ $sub->client_feedback }}">
                                    Note: {{ $sub->client_feedback }}
                                </p>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right text-xs font-medium text-slate-500">
                            {{ $sub->upload_date ? \Carbon\Carbon::parse($sub->upload_date)->format('d-M-Y') : $sub->created_at->format('d-M-Y') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-xs sm:text-sm text-slate-400">
                            No work submissions found yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection