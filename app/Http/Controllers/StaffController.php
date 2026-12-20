<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Department;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    private function activeCompanyId(): ?int
    {
        $user = auth()->user();

        if ($user && $user->company_id !== null) {
            return (int) $user->company_id;
        }

        if (session()->has('active_company_id')) {
            return (int) session('active_company_id');
        }

        return null;
    }

    private function authorizeStaffManage(): void
    {
        $user = auth()->user();

        if (!$user || !in_array($user->role, ['Super Admin', 'Admin'], true)) {
            abort(403, 'Only Super Admin and Admin can manage staff.');
        }
    }

    private function allowedRoles(): array
    {
        $user = auth()->user();

        if ($user && $user->role === 'Super Admin') {
            return ['Super Admin', 'Admin', 'Manager', 'Staff'];
        }

        if ($user && $user->role === 'Admin') {
            return ['Manager', 'Staff'];
        }

        return [];
    }

    private function authorizeStaff(Staff $staff): void
    {
        $companyId = $this->activeCompanyId();

        if ($companyId !== null && (int) $staff->company_id !== $companyId) {
            abort(403, 'Unauthorized access to staff record.');
        }

        $user = auth()->user();
        if ($user && $user->role === 'Admin' && in_array($staff->role, ['Super Admin', 'Admin'], true)) {
            abort(403, 'Admin cannot modify Super Admin or Admin accounts.');
        }
    }

    public function index()
    {
        $this->authorizeStaffManage();
        $companyId = $this->activeCompanyId();

        $query = Staff::with('department')
            ->withCount(['assignments', 'tasks', 'documents'])
            ->latest();

        if ($companyId !== null) {
            $query->where('company_id', $companyId);
        }

        $staff = $query->get();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        $this->authorizeStaffManage();
        $departments = Department::where('status', 'Active')->get();
        $allowedRoles = $this->allowedRoles();

        return view('staff.create', compact('departments', 'allowedRoles'));
    }

    public function store(Request $request)
    {
        $this->authorizeStaffManage();
        $allowedRoles = $this->allowedRoles();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'designation' => 'required|string|max:255',
            'role' => ['required', Rule::in($allowedRoles)],
            'joining_date' => 'nullable|date',
            'status' => 'required|in:Active,Inactive',
            'bond_duration' => 'nullable|string|max:50',
            'bond_amount' => 'nullable|numeric|min:0',
        ]);

        $companyId = $this->activeCompanyId();

        if ($companyId !== null) {
            $company = Company::find($companyId);
            if ($company) {
                $currentStaffCount = Staff::where('company_id', $companyId)->count();
                if ($currentStaffCount >= (int) $company->max_staff) {
                    return back()
                        ->withInput()
                        ->withErrors(['limit' => 'Staff limit reached (' . $company->max_staff . ' max) for your current plan. Please upgrade your plan to add more staff.']);
                }
            }
        }

        $lastId = Staff::max('id') ?? 0;
        $code = 'ST' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $bondDuration = $request->bond_duration ?? 'No Bond';
        $bondStatus = ($bondDuration !== 'No Bond') ? 'Pending' : 'Not Required';

        $branchId = $request->role === 'Super Admin' ? null : (auth()->user()->branch_id ?? session('active_branch_id'));

        Staff::create([
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'staff_code' => $code,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'department_id' => $request->department_id,
            'designation' => $request->designation,
            'role' => $request->role,
            'joining_date' => $request->joining_date,
            'status' => $request->status,
            'bond_duration' => $bondDuration,
            'bond_amount' => $bondDuration !== 'No Bond' ? ($request->bond_amount ?? 0) : 0,
            'bond_status' => $bondStatus,
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff member added successfully.');
    }

    public function show(Staff $staff)
    {
        $this->authorizeStaffManage();
        $companyId = $this->activeCompanyId();

        if ($companyId !== null && (int) $staff->company_id !== $companyId) {
            abort(403, 'Unauthorized access to staff record.');
        }

        $staff->load(['department', 'documents']);

        return view('staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        $this->authorizeStaffManage();
        $this->authorizeStaff($staff);
        $departments = Department::where('status', 'Active')->get();
        $allowedRoles = $this->allowedRoles();

        return view('staff.edit', compact('staff', 'departments', 'allowedRoles'));
    }

    public function update(Request $request, Staff $staff)
    {
        $this->authorizeStaffManage();
        $this->authorizeStaff($staff);
        $allowedRoles = $this->allowedRoles();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $staff->id,
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'designation' => 'required|string|max:255',
            'role' => ['required', Rule::in($allowedRoles)],
            'joining_date' => 'nullable|date',
            'status' => 'required|in:Active,Inactive',
            'bond_duration' => 'nullable|string|max:50',
            'bond_amount' => 'nullable|numeric|min:0',
        ]);

        $data = $request->only([
            'name',
            'email',
            'phone',
            'department_id',
            'designation',
            'role',
            'joining_date',
            'status',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $bondDuration = $request->bond_duration ?? 'No Bond';
        $data['bond_duration'] = $bondDuration;
        $data['bond_amount'] = $bondDuration !== 'No Bond' ? ($request->bond_amount ?? 0) : 0;

        if ($bondDuration === 'No Bond') {
            $data['bond_status'] = 'Not Required';
        } elseif ($staff->bond_status !== 'Signed') {
            $data['bond_status'] = 'Pending';
        }

        $staff->update($data);

        return redirect()->route('staff.index')->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        $this->authorizeStaffManage();
        $this->authorizeStaff($staff);
        $staff->delete();

        return back()->with('success', 'Staff member deleted successfully.');
    }
}