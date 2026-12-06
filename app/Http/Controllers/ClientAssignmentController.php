<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientAssignment;
use App\Models\Client;
use App\Models\Staff;

class ClientAssignmentController extends Controller
{
    public function index()
    {
        $assignments = ClientAssignment::with(['client', 'staff.department'])->latest()->get();
        $clients = Client::where('status', 'Active')->get();
        $staffList = Staff::where('status', 'Active')->where('role', '!=', 'Admin')->get();

        return view('assignments.index', compact('assignments', 'clients', 'staffList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'staff_id' => 'required|exists:staff,id',
            'work_type' => 'required|string|max:255',
            'status' => 'required|in:Active,Completed,Inactive',
        ]);

        $lastId = ClientAssignment::max('id') ?? 0;
        $code = 'AS' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        ClientAssignment::create([
            'assignment_code' => $code,
            'client_id' => $request->client_id,
            'staff_id' => $request->staff_id,
            'work_type' => $request->work_type,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Staff assigned to client successfully.');
    }

    public function update(Request $request, ClientAssignment $assignment)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'work_type' => 'required|string|max:255',
            'status' => 'required|in:Active,Completed,Inactive',
        ]);

        $assignment->update($request->only(['staff_id', 'work_type', 'status']));

        return back()->with('success', 'Assignment updated successfully.');
    }

    public function destroy(ClientAssignment $assignment)
    {
        $assignment->delete();
        return back()->with('success', 'Assignment deleted successfully.');
    }
}