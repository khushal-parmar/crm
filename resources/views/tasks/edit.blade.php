@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-4 sm:p-6 md:p-8 rounded-xl shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5 sm:mb-6">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Edit Task: {{ $task->task_code }}</h2>
        <a href="{{ route('tasks.index') }}" class="text-xs sm:text-sm font-medium text-slate-500 hover:text-slate-800 w-fit">Back</a>
    </div>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Client</label>
            <select name="client_id" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ $task->client_id == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Assign To Staff</label>
            <select name="staff_id" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @foreach($staffList as $st)
                    <option value="{{ $st->id }}" {{ $task->staff_id == $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Task Title</label>
            <input type="text" name="title" value="{{ $task->title }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Priority</label>
            <select name="priority" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="Low" {{ $task->priority === 'Low' ? 'selected' : '' }}>Low</option>
                <option value="Medium" {{ $task->priority === 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="High" {{ $task->priority === 'High' ? 'selected' : '' }}>High</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Deadline</label>
            <input type="date" name="deadline" value="{{ $task->deadline->format('Y-m-d') }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
            <select name="status" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="Pending" {{ $task->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="In Progress" {{ $task->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                <option value="Completed" {{ $task->status === 'Completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ $task->description }}</textarea>
        </div>

        <div class="md:col-span-2 pt-2">
            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                Update Task
            </button>
        </div>
    </form>
</div>
@endsection