@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Staff Management</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage employees, roles, bond status, and KYC documents</p>
    </div>
    <a href="{{ route('staff.create') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg w-full sm:w-fit text-center transition">
        + Add Staff Member
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm text-left whitespace-nowrap">
            <thead class="bg-slate-50 text-slate-600 uppercase text-xs border-b border-slate-200">
                <tr>
                    <th class="py-3.5 px-4">Code</th>
                    <th class="py-3.5 px-4">Name & Contact</th>
                    <th class="py-3.5 px-4">Department / Role</th>
                    <th class="py-3.5 px-4">Bond Status</th>
                    <th class="py-3.5 px-4">Docs</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($staff as $member)
                <tr class="hover:bg-slate-50/70">
                    <td class="py-3.5 px-4 font-bold text-indigo-600">{{ $member->staff_code }}</td>
                    <td class="py-3.5 px-4">
                        <p class="font-semibold text-slate-900">{{ $member->name }}</p>
                        <p class="text-xs text-slate-500">{{ $member->email }}</p>
                    </td>
                    <td class="py-3.5 px-4">
                        <p class="font-medium text-slate-800">{{ $member->designation }}</p>
                        <p class="text-xs text-slate-500">{{ $member->department->name ?? '-' }} • {{ $member->role }}</p>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $member->bond_status === 'Signed' ? 'bg-emerald-100 text-emerald-700' : ($member->bond_status === 'Pending' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                            {{ $member->bond_status }}
                        </span>
                        @if($member->bond_duration !== 'No Bond')
                            <span class="block text-[11px] text-slate-400 mt-0.5">{{ $member->bond_duration }}</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-xs font-semibold text-slate-700">
                        {{ $member->documents_count ?? $member->documents->count() }} Files
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $member->status === 'Active' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $member->status }}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-right space-x-3 text-xs font-semibold">
                        <a href="{{ route('staff.show', $member) }}" class="text-emerald-600 hover:underline">Docs & Bond</a>
                        <a href="{{ route('staff.edit', $member) }}" class="text-indigo-600 hover:underline">Edit</a>
                        @if($member->id !== auth()->id())
                        <form method="POST" action="{{ route('staff.destroy', $member) }}" onsubmit="return confirm('Delete this staff member?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-slate-400">No staff members found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection