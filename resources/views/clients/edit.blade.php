@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-4 sm:p-6 md:p-8 rounded-xl shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5 sm:mb-6">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Edit Client: {{ $client->client_code }}</h2>
        <a href="{{ route('clients.index') }}" class="text-xs sm:text-sm font-medium text-slate-500 hover:text-slate-800 w-fit">Back to List</a>
    </div>

    <form method="POST" action="{{ route('clients.update', $client) }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Client Name</label>
            <input type="text" name="name" value="{{ $client->name }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Company Name</label>
            <input type="text" name="company_name" value="{{ $client->company_name }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Login Email Address</label>
            <input type="email" name="email" value="{{ $client->email }}" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">New Password (Optional)</label>
            <input type="password" name="password" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Phone Number</label>
            <input type="text" name="phone" value="{{ $client->phone }}" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Service Package</label>
            <select name="package_id" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Select Package --</option>
                @foreach($packages as $pkg)
                    <option value="{{ $pkg->id }}" {{ $client->package_id == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }} (₹{{ number_format($pkg->price) }})</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Client Status</label>
            <select name="status" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="Active" {{ $client->status === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="On Hold" {{ $client->status === 'On Hold' ? 'selected' : '' }}>On Hold</option>
                <option value="Inactive" {{ $client->status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="Completed" {{ $client->status === 'Completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700 mb-1">Address / Notes</label>
            <textarea name="address" rows="2" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ $client->address }}</textarea>
        </div>

        <div class="md:col-span-2 pt-2">
            <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                Update Client
            </button>
        </div>
    </form>
</div>
@endsection