@extends('layouts.app')

@section('content')
<div class="mb-5 sm:mb-6">
    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Welcome, {{ auth()->user()->name }}</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ auth()->user()->designation }} | {{ auth()->user()->department->name ?? 'General' }}</p>
</div>

@if($urgentTasks->count() > 0)
<div class="mb-5 sm:mb-6 bg-amber-50 border border-amber-200 rounded-xl p-4">
    <h3 class="text-xs font-bold uppercase text-amber-800 mb-2">Urgent Deadlines Alert ({{ $urgentTasks->count() }})</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
        @foreach($urgentTasks as $ut)
            <div class="bg-white px-3 py-2 rounded-lg border border-amber-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1">
                <span class="break-words"><strong>{{ $ut->task_code }}</strong>: {{ $ut->title }} ({{ $ut->client->name ?? '' }})</span>
                <span class="font-bold text-rose-600 shrink-0">Due: {{ $ut->deadline->format('d-M-Y') }}</span>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8">
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Assigned Clients</p>
        <p class="text-xl sm:text-2xl font-bold text-indigo-600 mt-1">{{ $myClientsCount }}</p>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Completed Tasks</p>
        <p class="text-xl sm:text-2xl font-bold text-emerald-600 mt-1">{{ $completedCount }}</p>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">In Progress</p>
        <p class="text-xl sm:text-2xl font-bold text-blue-600 mt-1">{{ $inProgressCount }}</p>
    </div>
    <div class="bg-white p-4 sm:p-5 rounded-xl shadow-sm border border-slate-200">
        <p class="text-xs font-semibold text-slate-500 uppercase">Pending Tasks</p>
        <p class="text-xl sm:text-2xl font-bold text-amber-600 mt-1">{{ $pendingCount }}</p>
    </div>
</div>

<div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <h3 class="text-base sm:text-lg font-bold text-slate-800">My Assigned Tasks</h3>
        <a href="{{ route('submissions.index') }}" class="px-4 py-2.5 sm:py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 w-full sm:w-fit text-center transition">
            Upload Completed Work
        </a>
    </div>

    <div class="overflow-x-auto -mx-4 sm:mx-0">
        <div class="inline-block min-w-full align-middle px-4 sm:px-0">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="py-3 px-3 sm:px-4">Code</th>
                        <th class="py-3 px-3 sm:px-4">Task Title</th>
                        <th class="py-3 px-3 sm:px-4">Client</th>
                        <th class="py-3 px-3 sm:px-4">Priority</th>
                        <th class="py-3 px-3 sm:px-4">Deadline</th>
                        <th class="py-3 px-3 sm:px-4">Status</th>
                        <th class="py-3 px-3 sm:px-4">Quick Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($myTasks as $task)
                    <tr>
                        <td class="py-3 px-3 sm:px-4 font-semibold">{{ $task->task_code }}</td>
                        <td class="py-3 px-3 sm:px-4">
                            <a href="{{ route('tasks.show', $task) }}" class="text-indigo-600 font-medium hover:underline">{{ $task->title }}</a>
                        </td>
                        <td class="py-3 px-3 sm:px-4">{{ $task->client->name ?? '-' }}</td>
                        <td class="py-3 px-3 sm:px-4">{{ $task->priority }}</td>
                        <td class="py-3 px-3 sm:px-4">{{ $task->deadline->format('d-M-Y') }}</td>
                        <td class="py-3 px-3 sm:px-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $task->status === 'Completed' ? 'bg-emerald-100 text-emerald-700' : ($task->status === 'In Progress' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $task->status }}
                            </span>
                        </td>
                        <td class="py-3 px-3 sm:px-4">
                            <form method="POST" action="{{ route('tasks.status', $task) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="text-xs border border-slate-300 rounded px-2 py-1.5 sm:py-1 bg-white">
                                    <option value="Pending" {{ $task->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="In Progress" {{ $task->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Completed" {{ $task->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                                <button type="submit" class="px-2.5 py-1.5 sm:py-1 bg-slate-800 text-white text-xs rounded hover:bg-slate-700 transition">Save</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-6 text-center text-slate-400">No tasks assigned yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection