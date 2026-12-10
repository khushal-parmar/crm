@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white font-extrabold text-base flex items-center justify-center shadow-sm shadow-indigo-200 shrink-0">
                {{ strtoupper(substr($staff->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $staff->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100">{{ $staff->staff_code }}</span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5 flex items-center gap-2 flex-wrap">
                    <span class="font-semibold text-slate-700">{{ $staff->designation }}</span>
                    <span class="text-slate-300">&bull;</span>
                    <span>{{ $staff->department->name ?? 'No Department' }}</span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="font-semibold text-indigo-600">{{ $staff->role }}</span>
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('staff.edit', $staff) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs shadow-indigo-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Edit Staff</span>
            </a>
            <a href="{{ route('staff.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/80 text-xs sm:text-sm font-semibold rounded-xl shadow-2xs transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Back to Staff</span>
            </a>
        </div>
    </div>

    <!-- Staff Profile & Bond Status Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Basic Details -->
        <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
            <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Employee Information</h3>
                    <p class="text-[11px] text-slate-500">Contact details, joining date, and account status</p>
                </div>
            </div>

            <div class="p-5 sm:p-6 divide-y divide-slate-100 text-sm">
                <div class="flex items-center justify-between py-3 first:pt-0 gap-3">
                    <span class="text-xs font-semibold text-slate-500 shrink-0">Email Address</span>
                    <span class="font-semibold text-slate-800 break-all text-right">{{ $staff->email }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-xs font-semibold text-slate-500">Phone Number</span>
                    <span class="font-semibold text-slate-800">{{ $staff->phone ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-xs font-semibold text-slate-500">Joining Date</span>
                    <span class="font-semibold text-slate-800">{{ $staff->joining_date ? \Carbon\Carbon::parse($staff->joining_date)->format('d-M-Y') : '-' }}</span>
                </div>
                <div class="flex items-center justify-between py-3 last:pb-0">
                    <span class="text-xs font-semibold text-slate-500">Account Status</span>
                    @if($staff->status === 'Active')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Active
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 ring-1 ring-rose-600/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            {{ $staff->status }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Employment Bond Details -->
        <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden flex flex-col justify-between">
            <div>
                <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Employment Bond Status</h3>
                            <p class="text-[11px] text-slate-500">Service agreement duration and digital sign-off</p>
                        </div>
                    </div>

                    @if($staff->bond_status === 'Signed')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Signed
                        </span>
                    @elseif($staff->bond_status === 'Pending')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Pending
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 ring-1 ring-slate-500/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                            {{ $staff->bond_status }}
                        </span>
                    @endif
                </div>

                <div class="p-5 sm:p-6 divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between py-3 first:pt-0">
                        <span class="text-xs font-semibold text-slate-500">Bond Duration</span>
                        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-xs">{{ $staff->bond_duration }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3">
                        <span class="text-xs font-semibold text-slate-500">Security Amount</span>
                        <span class="font-extrabold text-slate-900">₹{{ number_format($staff->bond_amount, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between py-3 last:pb-0">
                        <span class="text-xs font-semibold text-slate-500">Signed On</span>
                        <span class="font-semibold text-slate-800">{{ $staff->bond_signed_at ? $staff->bond_signed_at->format('d-M-Y h:i A') : 'Not Signed Yet' }}</span>
                    </div>
                </div>
            </div>

            @if($staff->bond_status === 'Signed')
            <div class="px-5 sm:px-6 py-4 bg-emerald-50/50 border-t border-emerald-100 flex flex-wrap items-center justify-between gap-3">
                @if($staff->bond_signature)
                    <div class="bg-white px-3 py-1.5 rounded-xl border border-slate-200/80 shadow-2xs">
                        <img src="{{ asset('storage/' . $staff->bond_signature) }}" alt="Signature" class="h-11 object-contain">
                    </div>
                @endif
                <a href="{{ route('staff.bond.pdf', $staff) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs shadow-emerald-200 transition ml-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Download Bond PDF</span>
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Uploaded KYC & Personal Documents Verification -->
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Uploaded KYC &amp; Personal Documents</h3>
                    <p class="text-[11px] text-slate-500">Review and verify employee identity records</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-xs font-bold text-slate-700">
                {{ $staff->documents->count() }} Files
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-4">Document Type</th>
                        <th class="py-3.5 px-4">File</th>
                        <th class="py-3.5 px-4">Uploaded Date</th>
                        <th class="py-3.5 px-4">Verification</th>
                        <th class="py-3.5 px-4 text-right">Admin Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($staff->documents as $doc)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-4 font-bold text-slate-900">{{ $doc->document_type }}</td>
                        <td class="py-3.5 px-4">
                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-indigo-600 hover:underline text-xs font-semibold">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <span>View / Download ({{ $doc->file_name }})</span>
                            </a>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-medium text-slate-500">{{ $doc->created_at->format('d-M-Y') }}</td>
                        <td class="py-3.5 px-4">
                            @if($doc->verification_status === 'Verified')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Verified
                                </span>
                            @elseif($doc->verification_status === 'Rejected')
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 ring-1 ring-rose-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    Rejected
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 ring-1 ring-amber-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    {{ $doc->verification_status }}
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center justify-end gap-2">
                                <form method="POST" action="{{ route('staff.documents.verify', $doc) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="verification_status" value="Verified">
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-2xs transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Verify</span>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('staff.documents.verify', $doc) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="verification_status" value="Rejected">
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold rounded-lg transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        <span>Reject</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-xs sm:text-sm text-slate-400">This staff member has not uploaded any documents yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection