@extends('layouts.app')

@section('content')
@php
    $staff = $user ?? auth()->guard('web')->user();
    $documents = $staff->documents()->latest()->get();
@endphp

<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">My Profile & Onboarding</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Manage your profile, password, KYC documents, and employment bond</p>
    </div>

    <!-- Pending Onboarding Alert -->
    @if($staff->bond_status === 'Pending' || $documents->isEmpty())
    <div class="p-4 bg-amber-50 border border-amber-300 rounded-xl flex items-start gap-3">
        <span class="text-amber-600 font-bold text-lg leading-none">!</span>
        <div class="text-xs sm:text-sm text-amber-900">
            <p class="font-bold">Action Required: Complete Your Onboarding</p>
            <p class="mt-0.5 text-amber-800">
                Please upload your identity documents and digitally sign your employment bond below.
            </p>
        </div>
    </div>
    @endif

    <!-- Grid 1: Basic Profile & Update Form -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">
        <!-- Staff Details Card -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-base font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Employment Details</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between py-1.5 border-b border-slate-50">
                    <span class="text-slate-500">Staff ID</span>
                    <span class="font-semibold text-slate-900">{{ $staff->staff_code }}</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-slate-50">
                    <span class="text-slate-500">Department & Role</span>
                    <span class="font-medium text-slate-800">{{ $staff->department->name ?? '-' }} ({{ $staff->role }})</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-slate-50">
                    <span class="text-slate-500">Designation</span>
                    <span class="font-medium text-slate-800">{{ $staff->designation }}</span>
                </div>
                <div class="flex justify-between py-1.5 border-b border-slate-50">
                    <span class="text-slate-500">Joining Date</span>
                    <span class="font-medium text-slate-800">{{ $staff->joining_date ? \Carbon\Carbon::parse($staff->joining_date)->format('d-M-Y') : '-' }}</span>
                </div>
                <div class="flex justify-between py-1.5">
                    <span class="text-slate-500">Bond Requirement</span>
                    <span class="font-semibold text-indigo-600">{{ $staff->bond_duration ?? 'No Bond' }}</span>
                </div>
            </div>
        </div>

        <!-- Update Profile & Password Form -->
        <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-base font-bold text-slate-800 mb-4 border-b border-slate-100 pb-2">Update Profile & Password</h3>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-3.5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $staff->name) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $staff->email) }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-medium text-slate-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">New Password (optional)</label>
                        <input type="password" name="password" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-lg transition">
                    Save Changes
                </button>
            </form>
        </div>
    </div>

    <!-- Section 2: KYC & Document Upload -->
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <h3 class="text-base sm:text-lg font-bold text-slate-800 mb-1">KYC & Personal Documents</h3>
        <p class="text-xs text-slate-500 mb-4">Upload Aadhaar Card, PAN Card, Resume, or Certificates (PDF, JPG, PNG - Max 5MB)</p>

        <form method="POST" action="{{ route('profile.documents.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-6 bg-slate-50 p-4 rounded-xl border border-slate-200">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Document Type</label>
                <select name="document_type" required class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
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
                <label class="block text-xs font-semibold text-slate-700 mb-1">Choose File</label>
                <input type="file" name="document_file" required accept=".pdf,.jpg,.jpeg,.png" class="w-full text-xs sm:text-sm text-slate-600 bg-white border border-slate-300 rounded-lg p-1.5 file:mr-3 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                    + Upload Document
                </button>
            </div>
        </form>

        <!-- Uploaded Documents Table -->
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="py-2.5 px-3 sm:px-4">Document Type</th>
                            <th class="py-2.5 px-3 sm:px-4">File Name</th>
                            <th class="py-2.5 px-3 sm:px-4">Uploaded On</th>
                            <th class="py-2.5 px-3 sm:px-4">Status</th>
                            <th class="py-2.5 px-3 sm:px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($documents as $doc)
                        <tr>
                            <td class="py-3 px-3 sm:px-4 font-semibold text-slate-800">{{ $doc->document_type }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-indigo-600 hover:underline text-xs font-medium">
                                    {{ $doc->file_name }}
                                </a>
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-xs text-slate-500">{{ $doc->created_at->format('d-M-Y') }}</td>
                            <td class="py-3 px-3 sm:px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $doc->verification_status === 'Verified' ? 'bg-emerald-100 text-emerald-700' : ($doc->verification_status === 'Rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ $doc->verification_status }}
                                </span>
                            </td>
                            <td class="py-3 px-3 sm:px-4 text-right space-x-2">
                                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" class="text-xs font-medium text-slate-600 hover:underline">View</a>
                                @if($doc->verification_status !== 'Verified')
                                <form method="POST" action="{{ route('profile.documents.destroy', $doc) }}" onsubmit="return confirm('Delete this document?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-medium text-rose-600 hover:underline">Delete</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-xs sm:text-sm text-slate-400">No documents uploaded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Section 3: Digital Employment Bond Signing -->
    @if($staff->bond_duration && $staff->bond_duration !== 'No Bond')
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-800">Employment Bond Agreement</h3>
                <p class="text-xs text-slate-500">Duration: <strong>{{ $staff->bond_duration }}</strong> | Security Amount: <strong>₹{{ number_format($staff->bond_amount, 2) }}</strong></p>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold w-fit {{ $staff->bond_status === 'Signed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                Status: {{ $staff->bond_status }}
            </span>
        </div>

        <!-- Bond Terms Box -->
        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2 leading-relaxed mb-5">
            <p class="font-bold text-slate-900">EMPLOYMENT SERVICE AGREEMENT & BOND TERMS:</p>
            <p>1. I, <strong>{{ $staff->name }}</strong> (Staff ID: <strong>{{ $staff->staff_code }}</strong>), appointed as <strong>{{ $staff->designation }}</strong>, hereby agree to serve the organization continuously for a minimum period of <strong>{{ $staff->bond_duration }}</strong> from my joining date ({{ $staff->joining_date ? \Carbon\Carbon::parse($staff->joining_date)->format('d-M-Y') : now()->format('d-M-Y') }}).</p>
            <p>2. During this bond period, I agree to maintain strict confidentiality regarding client data, source code, and internal company operations.</p>
            <p>3. In case of voluntary resignation or breach of company policies prior to completing the <strong>{{ $staff->bond_duration }}</strong> tenure, I acknowledge the bond liability of <strong>₹{{ number_format($staff->bond_amount, 2) }}</strong> towards training and administrative expenses.</p>
        </div>

        @if($staff->bond_status === 'Signed')
            <!-- Already Signed View -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-emerald-50/60 border border-emerald-200 p-4 rounded-xl">
                <div class="flex items-center gap-4">
                    @if($staff->bond_signature)
                        <div class="bg-white p-2 rounded-lg border border-slate-200">
                            <img src="{{ asset('storage/' . $staff->bond_signature) }}" alt="Signature" class="h-14 object-contain">
                        </div>
                    @endif
                    <div class="text-xs sm:text-sm">
                        <p class="font-bold text-emerald-800">Digitally Signed & Verified</p>
                        <p class="text-slate-600 mt-0.5">Signed on: {{ $staff->bond_signed_at ? $staff->bond_signed_at->format('d-M-Y h:i A') : '-' }}</p>
                    </div>
                </div>
                <a href="{{ route('staff.bond.pdf', $staff) }}" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-semibold rounded-lg text-center transition">
                    Download Signed Bond PDF
                </a>
            </div>
        @else
            <!-- Digital Signature Pad Form -->
            <form method="POST" action="{{ route('profile.bond.sign') }}" id="bondSignForm" class="space-y-4">
                @csrf
                <input type="hidden" name="signature_data" id="signatureData">

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs sm:text-sm font-semibold text-slate-700">Draw Your Signature Below (Mouse or Finger):</label>
                        <button type="button" id="clearSignatureBtn" class="text-xs font-semibold text-rose-600 hover:underline">Clear Signature</button>
                    </div>
                    <div class="border-2 border-dashed border-slate-300 rounded-xl bg-white overflow-hidden touch-none">
                        <canvas id="signatureCanvas" class="w-full h-40 sm:h-44 cursor-crosshair block"></canvas>
                    </div>
                </div>

                <label class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="agree_terms" required class="mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>I have carefully read, understood, and voluntarily agree to all terms and conditions of this Employment Bond.</span>
                </label>

                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg transition">
                    Sign & Submit Employment Bond
                </button>
            </form>
        @endif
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