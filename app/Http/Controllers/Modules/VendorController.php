<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class VendorController extends Controller
{
public function index()
{
    $vendors = Partner::paginate(10); // tampilkan 10 per halaman
    return view('modules.data_vendor.vendors', compact('vendors'));
}

    public function create()
    {
        return view('modules.data_vendor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'type'            => 'required|in:supplier,client,mitra',
            'contact_person'  => 'nullable|string|max:255',
            'email'           => 'nullable|email|max:255',
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string|max:500',
        ]);
        $data = $request->only(['name', 'type', 'contact_person', 'email', 'phone', 'address']);

        Partner::create($data);

        $role = Auth::user()->role->name ?? 'admin'; 
        return redirect()->route($role . '.vendors.index')->with('success', 'Vendor berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $vendor = Partner::findOrFail($id);
        return view('modules.data_vendor.edit', compact('vendor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'            => 'required|string|max:255',
            'type'            => 'required|in:supplier,client,mitra',
            'contact_person'  => 'nullable|string|max:255',
            'email'           => 'nullable|email|max:255',
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string|max:500',
        ]);

        $vendor = Partner::findOrFail($id);
        $vendor->update($request->all());
        $role = Auth::user()->role->name;
        return redirect()->route($role . '.vendors.index')->with('success', 'Vendor berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $vendor = Partner::findOrFail($id);
        $vendor->delete();
        $role = Auth::user()->role->name;
        return redirect()->route($role . '.vendors.index')->with('success', 'Vendor berhasil dihapus.');
    }
}
