@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-4 sm:p-6 md:p-8 rounded-xl shadow-sm border border-slate-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6 border-b border-slate-100 pb-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Add New Staff Member</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Create a staff account and configure employment bond terms</p>
        </div>
        <a href="{{ route('staff.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs sm:text-sm font-medium rounded-lg w-fit transition">
            Back to Staff
        </a>
    </div>

    <form method="POST" action="{{ route('staff.store') }}" class="space-y-4 sm:space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Password *</label>
                <input type="password" name="password" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Department</label>
                <select name="department_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Select Department --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Designation *</label>
                <input type="text" name="designation" value="{{ old('designation') }}" placeholder="e.g. Web Developer" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">System Role *</label>
                <select name="role" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Staff" {{ old('role') === 'Staff' ? 'selected' : '' }}>Staff</option>
                    <option value="Manager" {{ old('role') === 'Manager' ? 'selected' : '' }}>Manager</option>
                    <option value="Admin" {{ old('role') === 'Admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Joining Date</label>
                <input type="date" name="joining_date" value="{{ old('joining_date', date('Y-m-d')) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Account Status *</label>
                <select name="status" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Active" {{ old('status', 'Active') === 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
        </div>

        <!-- Employment Bond Section -->
        <div class="pt-4 border-t border-slate-200">
            <h3 class="text-sm font-bold text-slate-800 mb-3">Employment Bond Configuration</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200">
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Bond Duration</label>
                    <select name="bond_duration" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="No Bond" {{ old('bond_duration') === 'No Bond' ? 'selected' : '' }}>No Bond</option>
                        <option value="6 Months" {{ old('bond_duration') === '6 Months' ? 'selected' : '' }}>6 Months</option>
                        <option value="1 Year" {{ old('bond_duration') === '1 Year' ? 'selected' : '' }}>1 Year</option>
                        <option value="2 Years" {{ old('bond_duration') === '2 Years' ? 'selected' : '' }}>2 Years</option>
                        <option value="3 Years" {{ old('bond_duration') === '3 Years' ? 'selected' : '' }}>3 Years</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Bond Security Amount (₹)</label>
                    <input type="number" step="0.01" name="bond_amount" value="{{ old('bond_amount', 0) }}" placeholder="e.g. 25000" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row gap-3">
            <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                Save Staff Member
            </button>
            <a href="{{ route('staff.index') }}" class="w-full sm:w-auto px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg text-center transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection