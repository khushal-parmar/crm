@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 mb-5 sm:mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Task Management</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Assign, monitor, and update client project tasks and deadlines</p>
    </div>
    @if(in_array(auth()->user()->role, ['Admin', 'Manager']))
        <a href="{{ route('tasks.create') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg w-full sm:w-fit text-center transition">
            + Assign New Task
        </a>
    @endif
</div>

<form method="GET" action="{{ route('tasks.index') }}" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-5 sm:mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
    <select name="status" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Task Statuses</option>
        <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
        <option value="In Progress" {{ request('status') === 'In Progress' ? 'selected' : '' }}>In Progress</option>
        <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
    </select>

    <select name="priority" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Priorities</option>
        <option value="High" {{ request('priority') === 'High' ? 'selected' : '' }}>High</option>
        <option value="Medium" {{ request('priority') === 'Medium' ? 'selected' : '' }}>Medium</option>
        <option value="Low" {{ request('priority') === 'Low' ? 'selected' : '' }}>Low</option>
    </select>

    <div class="flex gap-2 sm:col-span-2 lg:col-span-1">
        <button type="submit" class="flex-1 py-2.5 sm:py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition">Filter</button>
        <a href="{{ route('tasks.index') }}" class="px-4 py-2.5 sm:py-2 bg-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-300 text-center transition">Reset</a>
    </div>
</form>

<div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
    <div class="overflow-x-auto -mx-4 sm:mx-0">
        <div class="inline-block min-w-full align-middle px-4 sm:px-0">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="py-3 px-3 sm:px-4">Task ID</th>
                        <th class="py-3 px-3 sm:px-4">Task & Client</th>
                        <th class="py-3 px-3 sm:px-4">Assigned Staff</th>
                        <th class="py-3 px-3 sm:px-4">Priority</th>
                        <th class="py-3 px-3 sm:px-4">Deadline</th>
                        <th class="py-3 px-3 sm:px-4">Status</th>
                        <th class="py-3 px-3 sm:px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($tasks as $task)
                    <tr>
                        <td class="py-3 px-3 sm:px-4 font-semibold">{{ $task->task_code }}</td>
                        <td class="py-3 px-3 sm:px-4">
                            <a href="{{ route('tasks.show', $task) }}" class="font-medium text-indigo-600 hover:underline">{{ $task->title }}</a>
                            <div class="text-xs text-slate-500">Client: {{ $task->client->name ?? '-' }}</div>
                        </td>
                        <td class="py-3 px-3 sm:px-4">
                            <div>{{ $task->staff->name ?? '-' }}</div>
                            <div class="text-xs text-slate-400">{{ $task->staff->department->name ?? '' }}</div>
                        </td>
                        <td class="py-3 px-3 sm:px-4">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $task->priority === 'High' ? 'bg-rose-100 text-rose-700' : ($task->priority === 'Medium' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-700') }}">
                                {{ $task->priority }}
                            </span>
                        </td>
                        <td class="py-3 px-3 sm:px-4">{{ $task->deadline->format('d-M-Y') }}</td>
                        <td class="py-3 px-3 sm:px-4">
                            <form method="POST" action="{{ route('tasks.status', $task) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="text-xs border border-slate-300 rounded px-2 py-1.5 sm:py-1 font-medium {{ $task->status === 'Completed' ? 'bg-emerald-50 text-emerald-700' : ($task->status === 'In Progress' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700') }}">
                                    <option value="Pending" {{ $task->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="In Progress" {{ $task->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="Completed" {{ $task->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </form>
                        </td>
                        <td class="py-3 px-3 sm:px-4 text-right space-x-2">
                            <a href="{{ route('tasks.show', $task) }}" class="text-emerald-600 hover:underline text-xs font-medium">Timeline</a>
                            @if(in_array(auth()->user()->role, ['Admin', 'Manager']))
                                <a href="{{ route('tasks.edit', $task) }}" class="text-indigo-600 hover:underline text-xs font-medium">Edit</a>
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline text-xs font-medium">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection