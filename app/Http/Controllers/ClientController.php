<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Client;
use App\Models\ServicePackage;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with(['package', 'assignments.staff']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('client_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('package_id')) {
            $query->where('package_id', $request->package_id);
        }

        $clients = $query->latest()->get();
        $packages = ServicePackage::all();

        return view('clients.index', compact('clients', 'packages'));
    }

    public function create()
    {
        $packages = ServicePackage::all();
        return view('clients.create', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'package_id' => 'nullable|exists:service_packages,id',
            'status' => 'required|in:Active,Inactive,On Hold,Completed',
        ]);

        $lastId = Client::max('id') ?? 0;
        $code = 'CL' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        Client::create([
            'client_code' => $code,
            'name' => $request->name,
            'company_name' => $request->company_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'package_id' => $request->package_id,
            'status' => $request->status,
        ]);

        return redirect()->route('clients.index')->with('success', 'Client added with portal login access.');
    }

    public function show(Client $client)
    {
        $client->load(['package', 'assignments.staff', 'invoices.payments', 'tasks.staff']);
        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        $packages = ServicePackage::all();
        return view('clients.edit', compact('client', 'packages'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'package_id' => 'nullable|exists:service_packages,id',
            'status' => 'required|in:Active,Inactive,On Hold,Completed',
        ]);

        $data = $request->only([
            'name',
            'company_name',
            'email',
            'phone',
            'address',
            'package_id',
            'status',
        ]);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $client->update($data);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return back()->with('success', 'Client deleted successfully.');
    }
}