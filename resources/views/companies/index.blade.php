@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">All Companies (Master Panel)</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Manage client companies, subscriptions, expiry dates, and open any company CRM</p>
        </div>

        <button type="button" onclick="openAddCompanyModal()"
            class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-bold shadow-xs transition w-fit">
            + Add New Company
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        @forelse($companies as $company)
            @php
                $isActive = $company->isSubscriptionActive();
                $isExpired = $company->isExpired();
                $badgeClass = $isActive
                    ? 'bg-emerald-100 text-emerald-700'
                    : ($company->status === 'Suspended' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800');
                $badgeText = $isActive ? 'Active' : ($company->status === 'Suspended' ? 'Suspended' : 'Expired');
            @endphp

            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold uppercase">
                            {{ $company->code }}
                        </span>
                        <h3 class="text-base font-extrabold text-slate-900 truncate mt-1">{{ $company->name }}</h3>
                        <p class="text-xs text-slate-500 truncate">{{ $company->email }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold shrink-0 {{ $badgeClass }}">
                        {{ $badgeText }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2.5 text-xs bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Plan</span>
                        <span class="font-bold text-slate-800">{{ $company->plan_name }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Expiry</span>
                        <span class="font-bold {{ $isExpired ? 'text-rose-600' : 'text-slate-800' }}">
                            {{ $company->subscription_end ? $company->subscription_end->format('d M Y') : 'Unlimited' }}
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Branches</span>
                        <span class="font-bold text-slate-800">{{ $company->branches_count }} / {{ $company->max_branches }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-400 block">Staff</span>
                        <span class="font-bold text-slate-800">{{ $company->staff_count }} / {{ $company->max_staff }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 text-xs bg-indigo-50/60 rounded-xl p-2.5 border border-indigo-100">
                    <div>
                        <span class="text-[10px] font-bold uppercase text-slate-500 block">Total</span>
                        <span class="font-extrabold text-slate-900">₹{{ number_format($company->plan_price, 0) }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-emerald-600 block">Paid</span>
                        <span class="font-extrabold text-emerald-700">₹{{ number_format($company->paid_amount, 0) }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] font-bold uppercase text-rose-500 block">Pending</span>
                        <span class="font-extrabold {{ $company->pending_amount > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            ₹{{ number_format($company->pending_amount, 0) }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
                    <div class="flex items-center gap-2">
                        <button type="button"
                            onclick='openEditCompanyModal(@json($company))'
                            class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                            Edit
                        </button>
                        <form method="POST" action="{{ route('companies.destroy', $company) }}" onsubmit="return confirm('Delete this company and all its data?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition">
                                Delete
                            </button>
                        </form>
                    </div>

                    <a href="{{ route('companies.enter', $company) }}"
                        class="px-3.5 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition">
                        Open CRM &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-400">
                No companies added yet. Click "+ Add New Company" to onboard your first client.
            </div>
        @endforelse
    </div>
</div>

<div id="companyModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-xl border border-slate-200 overflow-hidden my-8">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <h3 id="companyModalTitle" class="text-base font-extrabold text-slate-900">Add New Company</h3>
            <button type="button" onclick="closeCompanyModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">&times;</button>
        </div>

        <form id="companyForm" method="POST" action="{{ route('companies.store') }}" class="p-5 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="companyFormMethod" value="POST">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Company Name</label>
                    <input type="text" name="name" id="c_name" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Company Code</label>
                    <input type="text" name="code" id="c_code" required placeholder="ACME" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm uppercase">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Company Email</label>
                    <input type="email" name="email" id="c_email" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone</label>
                    <input type="text" name="phone" id="c_phone" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Plan Name</label>
                    <input type="text" name="plan_name" id="c_plan" value="Standard" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                    <select name="status" id="c_status" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                        <option value="Active">Active</option>
                        <option value="Suspended">Suspended</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Max Branches</label>
                    <input type="number" name="max_branches" id="c_max_branches" value="5" min="1" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Max Staff</label>
                    <input type="number" name="max_staff" id="c_max_staff" value="50" min="1" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Subscription Start</label>
                    <input type="date" name="subscription_start" id="c_start" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Subscription End</label>
                    <input type="date" name="subscription_end" id="c_end" required class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Total CRM Price (₹)</label>
                    <input type="number" step="0.01" min="0" name="plan_price" id="c_plan_price" value="0" required oninput="calcPending()" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Paid Amount (₹)</label>
                    <input type="number" step="0.01" min="0" name="paid_amount" id="c_paid_amount" value="0" required oninput="calcPending()" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pending Amount (₹)</label>
                    <input type="text" id="c_pending_preview" value="0.00" readonly class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-xl text-sm font-bold text-rose-600">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Address</label>
                <input type="text" name="address" id="c_address" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
            </div>

            <div id="adminLoginFields" class="pt-3 border-t border-slate-100">
                <p class="text-xs font-extrabold text-indigo-600 uppercase tracking-wider mb-3">Company Super Admin Login</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Admin Name</label>
                        <input type="text" name="admin_name" id="c_admin_name" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Admin Email</label>
                        <input type="email" name="admin_email" id="c_admin_email" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                        <input type="password" name="admin_password" id="c_admin_password" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeCompanyModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold">Save Company</button>
            </div>
        </form>
    </div>
</div>

<script>
function calcPending() {
    const total = parseFloat(document.getElementById('c_plan_price').value) || 0;
    const paid = parseFloat(document.getElementById('c_paid_amount').value) || 0;
    const pending = Math.max(0, total - paid);
    document.getElementById('c_pending_preview').value = pending.toFixed(2);
}

function openAddCompanyModal() {
    document.getElementById('companyModalTitle').innerText = 'Add New Company';
    document.getElementById('companyForm').action = "{{ route('companies.store') }}";
    document.getElementById('companyFormMethod').value = 'POST';
    document.getElementById('c_name').value = '';
    document.getElementById('c_code').value = '';
    document.getElementById('c_email').value = '';
    document.getElementById('c_phone').value = '';
    document.getElementById('c_address').value = '';
    document.getElementById('c_plan').value = 'Standard';
    document.getElementById('c_status').value = 'Active';
    document.getElementById('c_max_branches').value = 5;
    document.getElementById('c_max_staff').value = 50;
    document.getElementById('c_start').value = "{{ now('Asia/Kolkata')->format('Y-m-d') }}";
    document.getElementById('c_end').value = "{{ now('Asia/Kolkata')->addYear()->format('Y-m-d') }}";
    document.getElementById('c_plan_price').value = 0;
    document.getElementById('c_paid_amount').value = 0;
    calcPending();
    document.getElementById('adminLoginFields').classList.remove('hidden');
    document.getElementById('c_admin_name').required = true;
    document.getElementById('c_admin_email').required = true;
    document.getElementById('c_admin_password').required = true;
    document.getElementById('companyModal').classList.remove('hidden');
}

function openEditCompanyModal(company) {
    document.getElementById('companyModalTitle').innerText = 'Edit Company (' + company.name + ')';
    document.getElementById('companyForm').action = '/companies/' + company.id;
    document.getElementById('companyFormMethod').value = 'PUT';
    document.getElementById('c_name').value = company.name || '';
    document.getElementById('c_code').value = company.code || '';
    document.getElementById('c_email').value = company.email || '';
    document.getElementById('c_phone').value = company.phone || '';
    document.getElementById('c_address').value = company.address || '';
    document.getElementById('c_plan').value = company.plan_name || 'Standard';
    document.getElementById('c_status').value = company.status || 'Active';
    document.getElementById('c_max_branches').value = company.max_branches || 5;
    document.getElementById('c_max_staff').value = company.max_staff || 50;
    document.getElementById('c_start').value = (company.subscription_start || '').substring(0, 10);
    document.getElementById('c_end').value = (company.subscription_end || '').substring(0, 10);
    document.getElementById('c_plan_price').value = company.plan_price || 0;
    document.getElementById('c_paid_amount').value = company.paid_amount || 0;
    calcPending();
    document.getElementById('adminLoginFields').classList.add('hidden');
    document.getElementById('c_admin_name').required = false;
    document.getElementById('c_admin_email').required = false;
    document.getElementById('c_admin_password').required = false;
    document.getElementById('companyModal').classList.remove('hidden');
}

function closeCompanyModal() {
    document.getElementById('companyModal').classList.add('hidden');
}
</script>
@endsection