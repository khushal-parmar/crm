@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 sm:gap-4 mb-5 sm:mb-6">
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Client Management</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Manage all clients, purchased packages, and assigned staff</p>
    </div>
    <a href="{{ route('clients.create') }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg w-full sm:w-fit text-center transition">
        + Add New Client
    </a>
</div>

<form method="GET" action="{{ route('clients.index') }}" class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-5 sm:mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, company, ID..." class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">

    <select name="package_id" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Packages</option>
        @foreach($packages as $pkg)
            <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }}</option>
        @endforeach
    </select>

    <select name="status" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <option value="">All Statuses</option>
        <option value="Active" {{ request('status') === 'Active' ? 'selected' : '' }}>Active</option>
        <option value="On Hold" {{ request('status') === 'On Hold' ? 'selected' : '' }}>On Hold</option>
        <option value="Inactive" {{ request('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
        <option value="Completed" {{ request('status') === 'Completed' ? 'selected' : '' }}>Completed</option>
    </select>

    <div class="flex gap-2">
        <button type="submit" class="flex-1 py-2.5 sm:py-2 bg-slate-800 text-white text-sm font-medium rounded-lg hover:bg-slate-700 transition">Filter</button>
        <a href="{{ route('clients.index') }}" class="px-4 py-2.5 sm:py-2 bg-slate-200 text-slate-700 text-sm rounded-lg hover:bg-slate-300 text-center transition">Reset</a>
    </div>
</form>

<div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
    <div class="overflow-x-auto -mx-4 sm:mx-0">
        <div class="inline-block min-w-full align-middle px-4 sm:px-0">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="py-3 px-3 sm:px-4">Client ID</th>
                        <th class="py-3 px-3 sm:px-4">Client & Company</th>
                        <th class="py-3 px-3 sm:px-4">Contact</th>
                        <th class="py-3 px-3 sm:px-4">Service Package</th>
                        <th class="py-3 px-3 sm:px-4">Assigned Staff</th>
                        <th class="py-3 px-3 sm:px-4">Status</th>
                        <th class="py-3 px-3 sm:px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($clients as $client)
                    <tr>
                        <td class="py-3 px-3 sm:px-4 font-semibold">{{ $client->client_code }}</td>
                        <td class="py-3 px-3 sm:px-4">
                            <div class="font-medium text-slate-900">{{ $client->name }}</div>
                            <div class="text-xs text-slate-500">{{ $client->company_name }}</div>
                        </td>
                        <td class="py-3 px-3 sm:px-4 text-xs">
                            <div>{{ $client->phone ?? '-' }}</div>
                            <div class="text-slate-500">{{ $client->email ?? '-' }}</div>
                        </td>
                        <td class="py-3 px-3 sm:px-4">{{ $client->package->name ?? 'None' }}</td>
                        <td class="py-3 px-3 sm:px-4">
                            @foreach($client->assignments as $assign)
                                <span class="inline-block px-2 py-0.5 bg-slate-100 text-slate-700 rounded text-xs mb-1">
                                    {{ $assign->staff->name ?? '' }}
                                </span>
                            @endforeach
                        </td>
                        <td class="py-3 px-3 sm:px-4">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $client->status === 'Active' ? 'bg-emerald-100 text-emerald-700' : ($client->status === 'On Hold' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-700') }}">
                                {{ $client->status }}
                            </span>
                        </td>
                        <td class="py-3 px-3 sm:px-4 text-right space-x-2">
                            <a href="{{ route('clients.show', $client) }}" class="text-emerald-600 hover:underline text-xs font-medium">View</a>
                            <a href="{{ route('clients.edit', $client) }}" class="text-indigo-600 hover:underline text-xs font-medium">Edit</a>
                            <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Delete this client?')" class="inline">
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
@endsection