<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Staff;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('head')->withCount('staff')->latest()->get();
        $staffList = Staff::where('status', 'Active')->get();
        return view('departments.index', compact('departments', 'staffList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'head_staff_id' => 'nullable|exists:staff,id',
            'status' => 'required|in:Active,Inactive',
        ]);

        $lastId = Department::max('id') ?? 0;
        $code = 'DP' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        Department::create([
            'dept_code' => $code,
            'name' => $request->name,
            'head_staff_id' => $request->head_staff_id,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Department added successfully.');
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'head_staff_id' => 'nullable|exists:staff,id',
            'status' => 'required|in:Active,Inactive',
        ]);

        $department->update($request->only(['name', 'head_staff_id', 'status']));

        return back()->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return back()->with('success', 'Department deleted successfully.');
    }
}