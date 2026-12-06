@extends('layouts.app')

@section('content')
<div class="mb-5 sm:mb-6">
    <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Services & Packages</h2>
    <p class="text-xs sm:text-sm text-slate-500 mt-1">Manage service offerings, pricing, and billing cycles</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 sm:gap-6">
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200 h-fit">
        <h3 class="text-base font-bold text-slate-800 mb-4">Add Service Package</h3>
        <form method="POST" action="{{ route('packages.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Package Name</label>
                <input type="text" name="name" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Service Category</label>
                <select name="category" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Digital Marketing">Digital Marketing</option>
                    <option value="Graphic Design">Graphic Design</option>
                    <option value="Website Development">Website Development</option>
                    <option value="Data Analytics">Data Analytics</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Price (₹)</label>
                <input type="number" step="0.01" name="price" required class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Billing Type</label>
                <select name="billing_type" class="w-full px-3 py-2.5 sm:py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="Monthly">Monthly</option>
                    <option value="One-time">One-time</option>
                    <option value="Quarterly">Quarterly</option>
                    <option value="Yearly">Yearly</option>
                </select>
            </div>

            <button type="submit" class="w-full py-2.5 sm:py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg transition">
                Save Package
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <div class="inline-block min-w-full align-middle px-4 sm:px-0">
                <table class="min-w-full text-sm text-left whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                        <tr>
                            <th class="py-3 px-3 sm:px-4">ID</th>
                            <th class="py-3 px-3 sm:px-4">Package Name</th>
                            <th class="py-3 px-3 sm:px-4">Category</th>
                            <th class="py-3 px-3 sm:px-4">Price</th>
                            <th class="py-3 px-3 sm:px-4">Billing</th>
                            <th class="py-3 px-3 sm:px-4">Clients</th>
                            <th class="py-3 px-3 sm:px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($packages as $pkg)
                        <tr>
                            <td class="py-3 px-3 sm:px-4 font-semibold">{{ $pkg->package_code }}</td>
                            <td class="py-3 px-3 sm:px-4 font-medium">{{ $pkg->name }}</td>
                            <td class="py-3 px-3 sm:px-4">{{ $pkg->category }}</td>
                            <td class="py-3 px-3 sm:px-4 font-semibold text-emerald-600">₹{{ number_format($pkg->price, 2) }}</td>
                            <td class="py-3 px-3 sm:px-4">{{ $pkg->billing_type }}</td>
                            <td class="py-3 px-3 sm:px-4">{{ $pkg->clients_count }}</td>
                            <td class="py-3 px-3 sm:px-4 text-right">
                                <form method="POST" action="{{ route('packages.destroy', $pkg) }}" onsubmit="return confirm('Delete this package?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:underline text-xs font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection