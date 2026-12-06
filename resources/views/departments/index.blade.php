@extends('layouts.app')

@section('content')
<div class="mb-5 sm:mb-6">
    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Departments Management</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">Manage company departments and department heads</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-4">Add New Department</h3>
        <form method="POST" action="{{ route('departments.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Department Name</label>
                <input type="text" name="name" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Department Head</label>
                <select name="head_staff_id" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Select Head --</option>
                    @foreach($staffList as $st)
                        <option value="{{ $st->id }}">{{ $st->name }} ({{ $st->staff_code }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <button type="submit" class="w-full py-2.5 sm:py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                Save Department
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="py-3 px-3 sm:px-4">Dept ID</th>
                            <th class="py-3 px-3 sm:px-4">Department Name</th>
                            <th class="py-3 px-3 sm:px-4">Department Head</th>
                            <th class="py-3 px-3 sm:px-4">Staff Count</th>
                            <th class="py-3 px-3 sm:px-4">Status</th>
                            <th class="py-3 px-3 sm:px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($departments as $dept)
                        <tr>
                            <td class="py-3 px-3 sm:px-4 font-semibold">{{ $dept->dept_code }}</td>
                            <td class="py-3 px-3 sm:px-4 font-medium">{{ $dept->name }}</td>
                            <td class="py-3 px-3 sm:px-4">{{ $dept->head->name ?? 'Not Assigned' }}</td>
                            <td class="py-3 px-3 sm:px-4">{{ $dept->staff_count }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $dept->status === 'Active' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $dept->status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-right">
                                <form method="POST" action="{{ route('departments.destroy', $dept) }}" onsubmit="return confirm('Delete this department?')" class="inline">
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