@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white font-extrabold text-base flex items-center justify-center shadow-sm shadow-indigo-200 shrink-0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Welcome, {{ auth()->user()->name }}</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5 flex items-center gap-2 flex-wrap">
                <span class="font-semibold text-indigo-600">{{ auth()->user()->designation }}</span>
                <span class="text-slate-300">•</span>
                <span>{{ auth()->user()->department->name ?? 'General' }}</span>
            </p>
        </div>
    </div>

    <a href="{{ route('submissions.index') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs shadow-indigo-200 w-full sm:w-fit transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
        </svg>
        <span>Upload Completed Work</span>
    </a>
</div>

@if($urgentTasks->count() > 0)
<div class="mb-6 bg-amber-50/70 border border-amber-200/80 rounded-2xl p-4 sm:p-5 shadow-2xs">
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </span>
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-amber-900">Urgent Deadlines Alert</h3>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-amber-600 text-white text-[11px] font-bold">{{ $urgentTasks->count() }}</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5 text-xs">
        @foreach($urgentTasks as $ut)
            <div class="bg-white px-3.5 py-2.5 rounded-xl border border-amber-100 shadow-2xs flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                <span class="break-words text-slate-700">
                    <strong class="text-slate-900">{{ $ut->task_code }}</strong>: {{ $ut->title }}
                    <span class="text-slate-400">({{ $ut->client->name ?? '' }})</span>
                </span>
                <span class="font-extrabold text-rose-600 shrink-0">Due: {{ $ut->deadline->format('d-M-Y') }}</span>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 sm:mb-8">
    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Assigned Clients</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $myClientsCount }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Completed Tasks</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $completedCount }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">In Progress</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $inProgressCount }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-2xs border border-slate-200/80 flex items-center justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pending Tasks</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $pendingCount }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
    <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-900">My Assigned Tasks</h3>
                <p class="text-[11px] text-slate-500">Update task progress or open task details</p>
            </div>
        </div>
        <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-xs font-bold text-slate-700 self-start sm:self-auto">
            {{ $myTasks->count() }} Tasks
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left whitespace-nowrap">
            <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                <tr>
                    <th class="py-3.5 px-4">Code</th>
                    <th class="py-3.5 px-4">Task Title</th>
                    <th class="py-3.5 px-4">Client</th>
                    <th class="py-3.5 px-4">Priority</th>
                    <th class="py-3.5 px-4">Deadline</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4">Quick Update</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($myTasks as $task)
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-4">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-bold text-xs">
                            {{ $task->task_code }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 font-bold">
                        <a href="{{ route('tasks.show', $task) }}" class="text-indigo-600 hover:underline">{{ $task->title }}</a>
                    </td>
                    <td class="py-3.5 px-4 font-medium text-slate-700">{{ $task->client->name ?? '-' }}</td>
                    <td class="py-3.5 px-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $task->priority === 'High' || $task->priority === 'Urgent' ? 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20' : ($task->priority === 'Medium' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20' : 'bg-slate-100 text-slate-600') }}">
                            {{ $task->priority }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-xs text-slate-600 font-medium">{{ $task->deadline->format('d-M-Y') }}</td>
                    <td class="py-3.5 px-4">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $task->status === 'Completed' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' : ($task->status === 'In Progress' ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20') }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $task->status === 'Completed' ? 'bg-emerald-500' : ($task->status === 'In Progress' ? 'bg-blue-500' : 'bg-amber-500') }}"></span>
                            {{ $task->status }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4">
                        <form method="POST" action="{{ route('tasks.status', $task) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="text-xs border border-slate-200 rounded-lg px-2.5 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                                <option value="Pending" {{ $task->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="In Progress" {{ $task->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="Completed" {{ $task->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                            </select>
                            <button type="submit" class="px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-lg transition">Save</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-10 text-center text-xs sm:text-sm text-slate-400">No tasks assigned yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection