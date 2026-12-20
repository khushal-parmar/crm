<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    private function authorizeMaster(): void
    {
        if (!auth()->check() || !auth()->user()->isMasterAdmin()) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function index()
    {
        $this->authorizeMaster();

        $companies = Company::withCount(['branches', 'staff'])
            ->latest()
            ->get();

        return view('companies.index', compact('companies'));
    }

    public function store(Request $request)
    {
        $this->authorizeMaster();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:companies,code',
            'email' => 'required|email|max:255|unique:companies,email',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'plan_name' => 'required|string|max:100',
            'max_branches' => 'required|integer|min:1',
            'max_staff' => 'required|integer|min:1',
            'subscription_start' => 'required|date',
            'subscription_end' => 'required|date|after_or_equal:subscription_start',
            'status' => 'required|in:Active,Suspended',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255|unique:staff,email',
            'admin_password' => 'required|string|min:6',
            'plan_price' => 'required|numeric|min:0',
    'paid_amount' => 'required|numeric|min:0|lte:plan_price',
        ]);

        DB::transaction(function () use ($validated) {
            $company = Company::create([
                'name' => $validated['name'],
                'code' => strtoupper($validated['code']),
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'plan_name' => $validated['plan_name'],
                'max_branches' => $validated['max_branches'],
                'max_staff' => $validated['max_staff'],
                'subscription_start' => $validated['subscription_start'],
                'subscription_end' => $validated['subscription_end'],
                'status' => $validated['status'],
                'plan_price' => $validated['plan_price'],
    'paid_amount' => $validated['paid_amount'],
            ]);

            Staff::create([
                'company_id' => $company->id,
                'branch_id' => null,
                'staff_code' => strtoupper($validated['code']) . '-SA',
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['admin_password']),
                'role' => 'Super Admin',
                'designation' => 'Company Owner',
                'phone' => $validated['phone'] ?? null,
            ]);
        });

        return back()->with('success', 'Company and Company Super Admin login created successfully.');
    }

    public function update(Request $request, Company $company)
    {
        $this->authorizeMaster();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:companies,code,' . $company->id,
            'email' => 'required|email|max:255|unique:companies,email,' . $company->id,
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'plan_name' => 'required|string|max:100',
            'max_branches' => 'required|integer|min:1',
            'max_staff' => 'required|integer|min:1',
            'subscription_start' => 'required|date',
            'subscription_end' => 'required|date|after_or_equal:subscription_start',
            'status' => 'required|in:Active,Suspended',
            'plan_price' => 'required|numeric|min:0',
    'paid_amount' => 'required|numeric|min:0|lte:plan_price',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $company->update($validated);

        return back()->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        $this->authorizeMaster();

        if (session('active_company_id') == $company->id) {
            session()->forget(['active_company_id', 'active_branch_id']);
        }

        $company->delete();

        return back()->with('success', 'Company deleted successfully.');
    }

    public function enter(Company $company)
    {
        $this->authorizeMaster();

        session()->forget('active_branch_id');
        session(['active_company_id' => $company->id]);

        return redirect()->route('branches.index')
            ->with('success', 'Entered ' . $company->name . ' CRM.');
    }

    public function exit()
    {
        $this->authorizeMaster();

        session()->forget(['active_company_id', 'active_branch_id']);

        return redirect()->route('companies.index');
    }
}