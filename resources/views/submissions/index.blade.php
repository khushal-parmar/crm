@extends('layouts.app')

@section('content')
<div class="mb-5 sm:mb-6">
    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Work Submissions & Uploads</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">Staff work file uploads, manager reviews, and client approvals</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-4">Submit Completed Work</h3>
        <form method="POST" action="{{ route('submissions.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Select Task</label>
                <select name="task_id" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Choose Task --</option>
                    @foreach($tasks as $task)
                        <option value="{{ $task->id }}">{{ $task->task_code }} - {{ $task->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Upload File (PNG, PDF, XLSX, ZIP)</label>
                <input type="file" name="work_file" class="w-full text-xs sm:text-sm text-slate-600 border border-slate-300 rounded-lg p-1.5 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Or Share Work Link (Drive/Figma/URL)</label>
                <input type="url" name="work_link" placeholder="https://..." class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Submission Notes</label>
                <textarea name="comments" rows="2" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                Upload & Submit Work
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="py-3 px-3 sm:px-4">ID</th>
                            <th class="py-3 px-3 sm:px-4">Task & Staff</th>
                            <th class="py-3 px-3 sm:px-4">File / Link</th>
                            <th class="py-3 px-3 sm:px-4">Manager Review</th>
                            <th class="py-3 px-3 sm:px-4">Client Approval</th>
                            <th class="py-3 px-3 sm:px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($submissions as $sub)
                        <tr>
                            <td class="py-3 px-3 sm:px-4 font-semibold">{{ $sub->submission_code }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <div class="font-medium text-slate-900">{{ $sub->task->title ?? '-' }}</div>
                                <div class="text-xs text-slate-500">By: {{ $sub->staff->name ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-xs space-y-1">
                                @if($sub->file_path)
                                    <div><a href="{{ asset('storage/' . $sub->file_path) }}" target="_blank" class="text-indigo-600 font-medium hover:underline">{{ $sub->file_name }}</a></div>
                                @endif
                                @if($sub->work_link)
                                    <div><a href="{{ $sub->work_link }}" target="_blank" class="text-emerald-600 font-medium hover:underline">External Link</a></div>
                                @endif
                            </td>
                            <td class="py-3 px-3 sm:px-4">
                                @if(in_array(auth()->user()->role, ['Admin', 'Manager']))
                                    <form method="POST" action="{{ route('submissions.review', $sub) }}">
                                        @csrf
                                        @method('PATCH')
                                        <select name="review_status" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded px-2 py-1.5 sm:py-1 font-medium {{ $sub->review_status === 'Approved' ? 'bg-emerald-50 text-emerald-700' : ($sub->review_status === 'Revision Requested' ? 'bg-rose-50 text-rose-700' : 'bg-amber-50 text-amber-700') }}">
                                            <option value="Submitted" {{ $sub->review_status === 'Submitted' ? 'selected' : '' }}>Submitted</option>
                                            <option value="Awaiting Review" {{ $sub->review_status === 'Awaiting Review' ? 'selected' : '' }}>Awaiting Review</option>
                                            <option value="Approved" {{ $sub->review_status === 'Approved' ? 'selected' : '' }}>Approved</option>
                                            <option value="Revision Requested" {{ $sub->review_status === 'Revision Requested' ? 'selected' : '' }}>Revision Requested</option>
                                        </select>
                                    </form>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100">{{ $sub->review_status }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-xs whitespace-normal min-w-[160px]">
                                <span class="inline-block px-2 py-0.5 rounded-full font-semibold {{ $sub->client_status === 'Approved' ? 'bg-emerald-100 text-emerald-700' : ($sub->client_status === 'Changes Requested' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600') }}">
                                    {{ $sub->client_status }}
                                </span>
                                @if($sub->client_feedback)
                                    <div class="text-[11px] text-slate-500 mt-1 italic">"{{ $sub->client_feedback }}"</div>
                                @endif
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-right">
                                <form method="POST" action="{{ route('submissions.destroy', $sub) }}" onsubmit="return confirm('Delete this submission?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline text-xs font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection