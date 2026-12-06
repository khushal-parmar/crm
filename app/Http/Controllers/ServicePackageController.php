<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServicePackage;

class ServicePackageController extends Controller
{
    public function index()
    {
        $packages = ServicePackage::withCount('clients')->latest()->get();
        return view('packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'billing_type' => 'required|in:Monthly,One-time,Quarterly,Yearly',
        ]);

        $lastId = ServicePackage::max('id') ?? 0;
        $code = 'PK' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);

        ServicePackage::create([
            'package_code' => $code,
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'billing_type' => $request->billing_type,
        ]);

        return back()->with('success', 'Service Package added successfully.');
    }

    public function update(Request $request, ServicePackage $package)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'billing_type' => 'required|in:Monthly,One-time,Quarterly,Yearly',
        ]);

        $package->update($request->only(['name', 'category', 'price', 'billing_type']));

        return back()->with('success', 'Service Package updated successfully.');
    }

    public function destroy(ServicePackage $package)
    {
        $package->delete();
        return back()->with('success', 'Service Package deleted successfully.');
    }
}