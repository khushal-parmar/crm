@extends('layouts.app')

@section('content')
<div class="mb-5 sm:mb-6">
    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Client Assignments</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">Assign staff members to specific clients and work categories</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-4">Assign Staff to Client</h3>
        <form method="POST" action="{{ route('assignments.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Select Client</label>
                <select name="client_id" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Choose Client --</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">{{ $client->client_code }} - {{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Select Staff Member</label>
                <select name="staff_id" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Choose Staff --</option>
                    @foreach($staffList as $st)
                        <option value="{{ $st->id }}">{{ $st->staff_code }} - {{ $st->name }} ({{ $st->designation }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Work Type</label>
                <input type="text" name="work_type" required placeholder="e.g. Digital Marketing, SEO, Web Dev" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Active">Active</option>
                    <option value="Completed">Completed</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <button type="submit" class="w-full py-2.5 sm:py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                Assign Staff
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
                            <th class="py-3 px-3 sm:px-4">Client</th>
                            <th class="py-3 px-3 sm:px-4">Assigned Staff</th>
                            <th class="py-3 px-3 sm:px-4">Work Type</th>
                            <th class="py-3 px-3 sm:px-4">Status</th>
                            <th class="py-3 px-3 sm:px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($assignments as $assign)
                        <tr>
                            <td class="py-3 px-3 sm:px-4 font-semibold">{{ $assign->assignment_code }}</td>
                            <td class="py-3 px-3 sm:px-4 font-medium">{{ $assign->client->name ?? '-' }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <div>{{ $assign->staff->name ?? '-' }}</div>
                                <div class="text-xs text-slate-400">{{ $assign->staff->department->name ?? '' }}</div>
                            </td>
                            <td class="py-3 px-3 sm:px-4">{{ $assign->work_type }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $assign->status === 'Active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $assign->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-right">
                                <form method="POST" action="{{ route('assignments.destroy', $assign) }}" onsubmit="return confirm('Remove this assignment?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline text-xs font-medium">Remove</button>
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