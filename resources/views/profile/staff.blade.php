@extends('layouts.app')

@section('content')
@php
    $staff = $user ?? auth()->guard('web')->user();
    $documents = $staff->documents()->latest()->get();
@endphp

<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 text-white font-extrabold text-base flex items-center justify-center shadow-sm shadow-indigo-200 shrink-0">
                {{ strtoupper(substr($staff->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">My Profile & Onboarding</h2>
                    <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100">{{ $staff->staff_code }}</span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage your profile, password, KYC documents, and digital employment bond</p>
            </div>
        </div>
    </div>

    <!-- Pending Onboarding Alert -->
    @if($staff->bond_status === 'Pending' || $documents->isEmpty())
    <div class="p-4 sm:p-5 bg-amber-50/80 border border-amber-200/80 rounded-2xl flex items-start gap-3.5 shadow-2xs">
        <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div class="text-xs sm:text-sm text-amber-900">
            <p class="font-extrabold text-amber-950">Action Required: Complete Your Onboarding</p>
            <p class="mt-0.5 text-amber-800 leading-relaxed">
                Please upload your identity documents and digitally sign your employment bond below to complete HR verification.
            </p>
        </div>
    </div>
    @endif

    <!-- Grid 1: Basic Profile & Update Form -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Staff Details Card -->
        <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden h-fit">
            <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Employment Details</h3>
                    <p class="text-[11px] text-slate-500">Official staff record, role, and tenure terms</p>
                </div>
            </div>

            <div class="p-5 sm:p-6 divide-y divide-slate-100 text-sm">
                <div class="flex items-center justify-between py-3 first:pt-0">
                    <span class="text-xs font-semibold text-slate-500">Staff ID</span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-800 font-bold text-xs">{{ $staff->staff_code }}</span>
                </div>
                <div class="flex items-center justify-between py-3 gap-3">
                    <span class="text-xs font-semibold text-slate-500 shrink-0">Department & Role</span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-indigo-50/70 text-indigo-700 text-xs font-semibold">
                        {{ $staff->department->name ?? '-' }} ({{ $staff->role }})
                    </span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-xs font-semibold text-slate-500">Designation</span>
                    <span class="font-semibold text-slate-800">{{ $staff->designation }}</span>
                </div>
                <div class="flex items-center justify-between py-3">
                    <span class="text-xs font-semibold text-slate-500">Joining Date</span>
                    <span class="font-semibold text-slate-800">{{ $staff->joining_date ? \Carbon\Carbon::parse($staff->joining_date)->format('d-M-Y') : '-' }}</span>
                </div>
                <div class="flex items-center justify-between py-3 last:pb-0">
                    <span class="text-xs font-semibold text-slate-500">Bond Requirement</span>
                    <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-xs">{{ $staff->bond_duration ?? 'No Bond' }}</span>
                </div>
            </div>
        </div>

        <!-- Update Profile & Password Form -->
        <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
            <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Update Profile & Password</h3>
                    <p class="text-[11px] text-slate-500">Modify personal contact details or change login password</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="p-5 sm:p-6 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input type="text" name="name" value="{{ old('name', $staff->name) }}" required class="w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email', $staff->email) }}" required class="w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Phone Number</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" placeholder="+91 98765 43210" class="w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">New Password <span class="text-slate-400 font-normal">(optional)</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <input type="password" name="password" placeholder="••••••••" class="w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full pl-10 pr-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl shadow-2xs transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Save Changes</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Section 2: KYC & Document Upload -->
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">KYC & Personal Documents</h3>
                    <p class="text-[11px] text-slate-500">Upload Aadhaar Card, PAN Card, Resume, or Certificates (PDF, JPG, PNG &bull; Max 5MB)</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200/80 text-xs font-bold text-slate-700 self-start sm:self-auto">
                {{ $documents->count() }} Uploaded
            </span>
        </div>

        <div class="p-5 sm:p-6">
            <form method="POST" action="{{ route('profile.documents.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 bg-slate-50/80 p-4 sm:p-5 rounded-2xl border border-slate-200/80">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Document Type</label>
                    <select name="document_type" required class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                        <option value="">-- Select Type --</option>
                        <option value="Aadhaar Card">Aadhaar Card</option>
                        <option value="PAN Card">PAN Card</option>
                        <option value="Resume / CV">Resume / CV</option>
                        <option value="Educational Certificate">Educational Certificate</option>
                        <option value="Passport Size Photo">Passport Size Photo</option>
                        <option value="Other Document">Other Document</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Choose File</label>
                    <input type="file" name="document_file" required accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs sm:text-sm text-slate-600 bg-white border border-slate-200 rounded-xl p-1.5 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                </div>

                <div class="flex items-end">
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-xs shadow-indigo-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span>Upload Document</span>
                    </button>
                </div>
            </form>

            <!-- Uploaded Documents Table -->
            <div class="overflow-x-auto -mx-5 sm:-mx-6">
                <div class="inline-block min-w-full align-middle">
                    <table class="min-w-full text-sm text-left whitespace-nowrap">
                        <thead class="bg-slate-50/80 text-slate-500 uppercase text-[11px] font-bold tracking-wider border-y border-slate-100">
                            <tr>
                                <th class="py-3 px-5 sm:px-6">Document Type</th>
                                <th class="py-3 px-4">File Name</th>
                                <th class="py-3 px-4">Uploaded On</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-5 sm:px-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($documents as $doc)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5 sm:px-6 font-bold text-slate-900">{{ $doc->document_type }}</td>
                                <td class="py-3.5 px-4">
                                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-indigo-600 hover:underline text-xs font-semibold">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                        </svg>
                                        <span>{{ $doc->file_name }}</span>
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
                                <td class="py-3.5 px-5 sm:px-6 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200/80 transition">
                                            View
                                        </a>
                                        @if($doc->verification_status !== 'Verified')
                                        <form method="POST" action="{{ route('profile.documents.destroy', $doc) }}" onsubmit="return confirm('Delete this document?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                                Delete
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-xs sm:text-sm text-slate-400">No documents uploaded yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 3: Digital Employment Bond Signing -->
    @if($staff->bond_duration && $staff->bond_duration !== 'No Bond')
    <div class="bg-white rounded-2xl shadow-2xs border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 bg-slate-50/70 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-slate-800 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Employment Bond Agreement</h3>
                    <p class="text-[11px] text-slate-500">Duration: <strong class="text-slate-700">{{ $staff->bond_duration }}</strong> &bull; Security Amount: <strong class="text-slate-700">₹{{ number_format($staff->bond_amount, 2) }}</strong></p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold w-fit {{ $staff->bond_status === 'Signed' ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $staff->bond_status === 'Signed' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                Status: {{ $staff->bond_status }}
            </span>
        </div>

        <div class="p-5 sm:p-6 space-y-5">
            <!-- Bond Terms Box -->
            <div class="bg-slate-50/90 p-4 sm:p-5 rounded-2xl border border-slate-200/80 text-xs sm:text-sm text-slate-700 space-y-2.5 leading-relaxed">
                <p class="text-xs font-extrabold uppercase tracking-wider text-slate-900">Employment Service Agreement &amp; Bond Terms</p>
                <p>1. I, <strong>{{ $staff->name }}</strong> (Staff ID: <strong>{{ $staff->staff_code }}</strong>), appointed as <strong>{{ $staff->designation }}</strong>, hereby agree to serve the organization continuously for a minimum period of <strong>{{ $staff->bond_duration }}</strong> from my joining date ({{ $staff->joining_date ? \Carbon\Carbon::parse($staff->joining_date)->format('d-M-Y') : now()->format('d-M-Y') }}).</p>
                <p>2. During this bond period, I agree to maintain strict confidentiality regarding client data, source code, and internal company operations.</p>
                <p>3. In case of voluntary resignation or breach of company policies prior to completing the <strong>{{ $staff->bond_duration }}</strong> tenure, I acknowledge the bond liability of <strong>₹{{ number_format($staff->bond_amount, 2) }}</strong> towards training and administrative expenses.</p>
            </div>

            @if($staff->bond_status === 'Signed')
                <!-- Already Signed View -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-emerald-50/60 border border-emerald-200/80 p-4 sm:p-5 rounded-2xl">
                    <div class="flex items-center gap-4">
                        @if($staff->bond_signature)
                            <div class="bg-white p-2.5 rounded-xl border border-slate-200/80 shadow-2xs">
                                <img src="{{ asset('storage/' . $staff->bond_signature) }}" alt="Signature" class="h-14 object-contain">
                            </div>
                        @endif
                        <div class="text-xs sm:text-sm">
                            <p class="font-extrabold text-emerald-800">Digitally Signed &amp; Verified</p>
                            <p class="text-slate-600 mt-0.5">Signed on: <strong class="text-slate-800">{{ $staff->bond_signed_at ? $staff->bond_signed_at->format('d-M-Y h:i A') : '-' }}</strong></p>
                        </div>
                    </div>
                    <a href="{{ route('staff.bond.pdf', $staff) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold rounded-xl shadow-xs shadow-indigo-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Download Signed Bond PDF</span>
                    </a>
                </div>
            @else
                <!-- Digital Signature Pad Form -->
                <form method="POST" action="{{ route('profile.bond.sign') }}" id="bondSignForm" class="space-y-4">
                    @csrf
                    <input type="hidden" name="signature_data" id="signatureData">

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs sm:text-sm font-bold text-slate-800">Draw Your Signature Below (Mouse or Finger):</label>
                            <button type="button" id="clearSignatureBtn" class="inline-flex items-center gap-1 text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span>Clear Signature</span>
                            </button>
                        </div>
                        <div class="border-2 border-dashed border-slate-300 hover:border-indigo-400 rounded-2xl bg-slate-50/40 overflow-hidden touch-none transition">
                            <canvas id="signatureCanvas" class="w-full h-40 sm:h-44 cursor-crosshair block"></canvas>
                        </div>
                    </div>

                    <label class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-700 cursor-pointer select-none">
                        <input type="checkbox" name="agree_terms" required class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span>I have carefully read, understood, and voluntarily agree to all terms and conditions of this Employment Bond.</span>
                    </label>

                    <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-xs shadow-emerald-200 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Sign &amp; Submit Employment Bond</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
    @endif
</div>

<!-- Signature Pad JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('signatureCanvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const clearBtn = document.getElementById('clearSignatureBtn');
    const form = document.getElementById('bondSignForm');
    const signatureInput = document.getElementById('signatureData');

    let isDrawing = false;
    let hasSigned = false;

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width * ratio;
        canvas.height = rect.height * ratio;
        ctx.scale(ratio, ratio);
        ctx.strokeStyle = '#0f172a';
        ctx.lineWidth = 2.2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
    }

    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return {
            x: clientX - rect.left,
            y: clientY - rect.top
        };
    }

    function startDraw(e) {
        isDrawing = true;
        hasSigned = true;
        const pos = getPos(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    function draw(e) {
        if (!isDrawing) return;
        e.preventDefault();
        const pos = getPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }

    function stopDraw() {
        isDrawing = false;
    }

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', draw);
    window.addEventListener('mouseup', stopDraw);

    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    canvas.addEventListener('touchend', stopDraw);

    clearBtn.addEventListener('click', function () {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasSigned = false;
        signatureInput.value = '';
    });

    form.addEventListener('submit', function (e) {
        if (!hasSigned) {
            e.preventDefault();
            alert('Please draw your signature in the signature box before submitting.');
            return;
        }
        signatureInput.value = canvas.toDataURL('image/png');
    });
});
</script>
@endsection