@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $staff->name }} ({{ $staff->staff_code }})</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ $staff->designation }} • {{ $staff->department->name ?? 'No Department' }} ({{ $staff->role }})</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('staff.edit', $staff) }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-medium rounded-lg transition">
                Edit Staff
            </a>
            <a href="{{ route('staff.index') }}" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs sm:text-sm font-medium rounded-lg transition">
                Back to Staff
            </a>
        </div>
    </div>

    <!-- Staff Profile & Bond Status Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">
        <!-- Basic Details -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-base font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Employee Information</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Email</span>
                    <span class="font-medium text-slate-800 break-all">{{ $staff->email }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Phone</span>
                    <span class="font-medium text-slate-800">{{ $staff->phone ?? '-' }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-500">Joining Date</span>
                    <span class="font-medium text-slate-800">{{ $staff->joining_date ? \Carbon\Carbon::parse($staff->joining_date)->format('d-M-Y') : '-' }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-slate-500">Account Status</span>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $staff->status === 'Active' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                        {{ $staff->status }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Employment Bond Details -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-2">
                    <h3 class="text-base font-bold text-slate-800">Employment Bond Status</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $staff->bond_status === 'Signed' ? 'bg-emerald-100 text-emerald-700' : ($staff->bond_status === 'Pending' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                        {{ $staff->bond_status }}
                    </span>
                </div>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Bond Duration</span>
                        <strong class="text-slate-800">{{ $staff->bond_duration }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Security Amount</span>
                        <strong class="text-slate-800">₹{{ number_format($staff->bond_amount, 2) }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Signed On</span>
                        <span class="text-slate-800">{{ $staff->bond_signed_at ? $staff->bond_signed_at->format('d-M-Y h:i A') : 'Not Signed Yet' }}</span>
                    </div>
                </div>
            </div>

            @if($staff->bond_status === 'Signed')
            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                @if($staff->bond_signature)
                    <img src="{{ asset('storage/' . $staff->bond_signature) }}" alt="Signature" class="h-12 border border-slate-200 rounded p-1 bg-slate-50">
                @endif
                <a href="{{ route('staff.bond.pdf', $staff) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold rounded-lg transition">
                    Download Bond PDF
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Uploaded KYC & Personal Documents Verification -->
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <h3 class="text-base sm:text-lg font-bold text-slate-800 mb-4">Uploaded KYC & Personal Documents ({{ $staff->documents->count() }})</h3>

        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="py-2.5 px-3 sm:px-4">Document Type</th>
                            <th class="py-2.5 px-3 sm:px-4">File</th>
                            <th class="py-2.5 px-3 sm:px-4">Uploaded Date</th>
                            <th class="py-2.5 px-3 sm:px-4">Verification</th>
                            <th class="py-2.5 px-3 sm:px-4 text-right">Admin Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($staff->documents as $doc)
                        <tr>
                            <td class="py-3 px-3 sm:px-4 font-semibold text-slate-800">{{ $doc->document_type }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-indigo-600 hover:underline text-xs font-semibold">
                                    View / Download ({{ $doc->file_name }})
                                </a>
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-xs text-slate-500">{{ $doc->created_at->format('d-M-Y') }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $doc->verification_status === 'Verified' ? 'bg-emerald-100 text-emerald-700' : ($doc->verification_status === 'Rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $doc->verification_status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('staff.documents.verify', $doc) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="verification_status" value="Verified">
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium rounded transition">
                                            Verify
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('staff.documents.verify', $doc) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="verification_status" value="Rejected">
                                        <button type="submit" class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium rounded transition">
                                            Reject
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-xs sm:text-sm text-slate-400">This staff member has not uploaded any documents yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection