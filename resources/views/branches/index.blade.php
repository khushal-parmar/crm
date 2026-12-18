@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">All Branches</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Select any branch to open its separate CRM workspace, or add/edit branches with their Admin login</p>
        </div>

        <button type="button" onclick="openBranchModal()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl shadow-xs transition">
            <span>+ Add Branch</span>
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($branches as $branch)
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs hover:shadow-md hover:border-indigo-300 transition flex flex-col justify-between gap-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <span class="px-2.5 py-0.5 rounded-lg bg-indigo-50 text-indigo-700 text-[11px] font-bold border border-indigo-100">{{ $branch->code }}</span>
                        <h3 class="text-lg font-extrabold text-slate-900 mt-2">{{ $branch->name }}</h3>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $branch->city ?? 'Location not set' }}</p>
                        @if($branch->admin_email)
                            <p class="text-[11px] text-indigo-600 font-semibold mt-1.5 truncate">Admin: {{ $branch->admin_email }}</p>
                        @else
                            <p class="text-[11px] text-amber-600 font-semibold mt-1.5">Admin login not set</p>
                        @endif
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0 {{ $branch->status === 'Active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                        {{ $branch->status }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2 py-3 border-y border-slate-100 text-center">
                    <div>
                        <span class="text-base font-extrabold text-slate-900 block">{{ $branch->staff_count }}</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Staff</span>
                    </div>
                    <div>
                        <span class="text-base font-extrabold text-slate-900 block">{{ $branch->clients_count }}</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Clients</span>
                    </div>
                    <div>
                        <span class="text-base font-extrabold text-slate-900 block">{{ $branch->tasks_count }}</span>
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Tasks</span>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('branches.enter', $branch) }}" class="flex-1 text-center py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl transition">
                        Open CRM &rarr;
                    </a>

                    <button type="button"
                        onclick="openBranchModal({{ json_encode($branch) }})"
                        class="py-2 px-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                        Edit
                    </button>

                    <form method="POST" action="{{ route('branches.destroy', $branch) }}" onsubmit="return confirm('Delete {{ $branch->name }} branch?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="py-2 px-3 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold rounded-xl transition">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-400">
                No branches found. Click "+ Add Branch" to create one.
            </div>
        @endforelse
    </div>
</div>

<div id="branchModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-slate-200 overflow-hidden my-auto">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-100 flex items-center justify-between">
            <h3 id="branchModalTitle" class="text-base font-extrabold text-slate-900">Add New Branch</h3>
            <button type="button" onclick="closeBranchModal()" class="text-slate-400 hover:text-slate-700 text-lg font-bold px-2">&times;</button>
        </div>

        <form id="branchForm" method="POST" action="{{ route('branches.store') }}" class="p-5 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="branchMethod" value="POST">

            <div class="grid grid-cols-3 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Branch Name</label>
                    <input type="text" name="name" id="bName" required placeholder="e.g. Rajkot" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Code</label>
                    <input type="text" name="code" id="bCode" required placeholder="RJK" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm uppercase">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">City</label>
                    <input type="text" name="city" id="bCity" placeholder="Rajkot" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone</label>
                    <input type="text" name="phone" id="bPhone" placeholder="+91..." class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Address</label>
                <textarea name="address" id="bAddress" rows="2" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                <select name="status" id="bStatus" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm font-semibold">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Branch Admin Login</p>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Admin Name <span class="text-slate-400 font-normal">(Optional)</span></label>
                    <input type="text" name="admin_name" id="bAdminName" placeholder="e.g. Rajkot Admin" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Admin Email <span class="text-rose-500">*</span></label>
                    <input type="email" name="admin_email" id="bAdminEmail" required placeholder="rajkot@crm.com" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Admin Password <span id="bPassHint" class="text-rose-500">*</span></label>
                    <input type="password" name="admin_password" id="bAdminPassword" required minlength="6" placeholder="Minimum 6 characters" class="w-full px-3.5 py-2 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeBranchModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold">Save Branch</button>
            </div>
        </form>
    </div>
</div>

<script>
function openBranchModal(branch = null) {
    const form = document.getElementById('branchForm');
    const passInput = document.getElementById('bAdminPassword');
    const passHint = document.getElementById('bPassHint');

    if (branch) {
        document.getElementById('branchModalTitle').innerText = 'Edit Branch & Admin';
        form.action = '/branches/' + branch.id;
        document.getElementById('branchMethod').value = 'PUT';
        document.getElementById('bName').value = branch.name || '';
        document.getElementById('bCode').value = branch.code || '';
        document.getElementById('bCity').value = branch.city || '';
        document.getElementById('bPhone').value = branch.phone || '';
        document.getElementById('bAddress').value = branch.address || '';
        document.getElementById('bStatus').value = branch.status || 'Active';
        document.getElementById('bAdminName').value = branch.admin_name || '';
        document.getElementById('bAdminEmail').value = branch.admin_email || '';
        passInput.value = '';
        passInput.required = false;
        passInput.placeholder = 'Leave blank to keep current password';
        passHint.innerText = '(Optional)';
        passHint.className = 'text-slate-400 font-normal';
    } else {
        document.getElementById('branchModalTitle').innerText = 'Add New Branch';
        form.action = "{{ route('branches.store') }}";
        document.getElementById('branchMethod').value = 'POST';
        form.reset();
        passInput.required = true;
        passInput.placeholder = 'Minimum 6 characters';
        passHint.innerText = '*';
        passHint.className = 'text-rose-500';
    }
    document.getElementById('branchModal').classList.remove('hidden');
}

function closeBranchModal() {
    document.getElementById('branchModal').classList.add('hidden');
}
</script>
@endsection