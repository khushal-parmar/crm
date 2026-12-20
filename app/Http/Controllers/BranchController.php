<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branch::orderBy('name')->get()->map(function ($branch) {
            $branch->staff_count = DB::table('staff')->where('branch_id', $branch->id)->count();
            $branch->clients_count = DB::table('clients')->where('branch_id', $branch->id)->count();
            $branch->tasks_count = DB::table('tasks')->where('branch_id', $branch->id)->count();
            $branchAdmin = DB::table('staff')
                ->where('branch_id', $branch->id)
                ->where('role', 'Admin')
                ->orderBy('id')
                ->first();
            $branch->admin_email = $branchAdmin->email ?? null;
            $branch->admin_name = $branchAdmin->name ?? null;
            return $branch;
        });

        return view('branches.index', compact('branches'));
    }

    public function store(Request $request)
    {
        $companyId = auth()->user()->company_id ?? session('active_company_id');
if ($companyId) {
    $company = \App\Models\Company::find($companyId);
    if ($company && $company->branches()->count() >= $company->max_branches) {
        return back()->withErrors(['branch' => 'Branch limit reached for your plan (Max: ' . $company->max_branches . ').']);
    }
}
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'code' => 'required|string|max:20|unique:branches,code',
            'city' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:Active,Inactive',
            'admin_name' => 'nullable|string|max:120',
            'admin_email' => 'required|email|max:255|unique:staff,email',
            'admin_password' => 'required|string|min:6',
        ]);

        $data['code'] = strtoupper($data['code']);

        DB::transaction(function () use ($data) {
            $branch = Branch::create([
                'name' => $data['name'],
                'code' => $data['code'],
                'city' => $data['city'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => $data['status'],
            ]);

            $staffCode = 'ADM-' . $branch->code;
            if (Staff::withoutGlobalScopes()->where('staff_code', $staffCode)->exists()) {
                $staffCode = 'ADM-' . $branch->code . '-' . $branch->id;
            }

            Staff::withoutGlobalScopes()->create([
                'branch_id' => $branch->id,
                'staff_code' => $staffCode,
                'name' => $data['admin_name'] ?: ($branch->name . ' Admin'),
                'email' => $data['admin_email'],
                'password' => Hash::make($data['admin_password']),
                'role' => 'Admin',
                'designation' => 'Branch Admin',
                'status' => $data['status'],
            ]);
        });

        return back()->with('success', 'Branch and Branch Admin created successfully.');
    }

    public function update(Request $request, Branch $branch)
    {
        $branchAdmin = Staff::withoutGlobalScopes()
            ->where('branch_id', $branch->id)
            ->where('role', 'Admin')
            ->orderBy('id')
            ->first();

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'code' => 'required|string|max:20|unique:branches,code,' . $branch->id,
            'city' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'status' => 'required|in:Active,Inactive',
            'admin_name' => 'nullable|string|max:120',
            'admin_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('staff', 'email')->ignore($branchAdmin?->id),
            ],
            'admin_password' => 'nullable|string|min:6',
        ]);

        $data['code'] = strtoupper($data['code']);

        DB::transaction(function () use ($branch, $branchAdmin, $data) {
            $branch->update([
                'name' => $data['name'],
                'code' => $data['code'],
                'city' => $data['city'] ?? null,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'status' => $data['status'],
            ]);

            if ($branchAdmin) {
                $updateData = [
                    'name' => $data['admin_name'] ?: $branchAdmin->name,
                    'email' => $data['admin_email'],
                    'status' => $data['status'],
                ];

                if (!empty($data['admin_password'])) {
                    $updateData['password'] = Hash::make($data['admin_password']);
                }

                $branchAdmin->update($updateData);
            } else {
                $staffCode = 'ADM-' . $branch->code;
                if (Staff::withoutGlobalScopes()->where('staff_code', $staffCode)->exists()) {
                    $staffCode = 'ADM-' . $branch->code . '-' . $branch->id;
                }

                Staff::withoutGlobalScopes()->create([
                    'branch_id' => $branch->id,
                    'staff_code' => $staffCode,
                    'name' => $data['admin_name'] ?: ($branch->name . ' Admin'),
                    'email' => $data['admin_email'],
                    'password' => Hash::make($data['admin_password'] ?? '12345678'),
                    'role' => 'Admin',
                    'designation' => 'Branch Admin',
                    'status' => $data['status'],
                ]);
            }
        });

        if (session('active_branch_id') == $branch->id) {
            session(['active_branch_name' => $branch->name]);
        }

        return back()->with('success', 'Branch and Branch Admin updated successfully.');
    }

    public function destroy(Branch $branch)
    {
        if (session('active_branch_id') == $branch->id) {
            session()->forget(['active_branch_id', 'active_branch_name']);
        }

        $branch->delete();

        return back()->with('success', 'Branch deleted successfully.');
    }

    public function enter(Branch $branch)
    {
        session([
            'active_branch_id' => $branch->id,
            'active_branch_name' => $branch->name,
        ]);

        return redirect()->route('dashboard')->with('success', 'Opened ' . $branch->name . ' branch CRM.');
    }

    public function exit()
    {
        session()->forget(['active_branch_id', 'active_branch_name']);

        return redirect()->route('branches.index');
    }
}