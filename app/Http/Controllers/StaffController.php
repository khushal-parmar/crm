<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Staff;
use App\Models\Department;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with('department')
            ->withCount(['assignments', 'tasks', 'documents'])
            ->latest()
            ->get();

        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        $departments = Department::where('status', 'Active')->get();
        return view('staff.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'designation' => 'required|string|max:255',
            'role' => 'required|in:Admin,Manager,Staff',
            'joining_date' => 'nullable|date',
            'status' => 'required|in:Active,Inactive',
            'bond_duration' => 'nullable|string|max:50',
            'bond_amount' => 'nullable|numeric|min:0',
        ]);

        $lastId = Staff::max('id') ?? 0;
        $code = 'ST' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        $bondDuration = $request->bond_duration ?? 'No Bond';
        $bondStatus = ($bondDuration !== 'No Bond') ? 'Pending' : 'Not Required';

        Staff::create([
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
        $staff->load(['department', 'documents']);
        return view('staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        $departments = Department::where('status', 'Active')->get();
        return view('staff.edit', compact('staff', 'departments'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:staff,email,' . $staff->id,
            'phone' => 'nullable|string|max:20',
            'department_id' => 'nullable|exists:departments,id',
            'designation' => 'required|string|max:255',
            'role' => 'required|in:Admin,Manager,Staff',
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

        // Bond વિગતો અપડેટ લોજિક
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
        $staff->delete();
        return back()->with('success', 'Staff member deleted successfully.');
    }
}