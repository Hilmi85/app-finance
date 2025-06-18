<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    // Tampilkan semua partner/vendor/client
    public function index()
    {
        $vendors = Partner::all();
        return view('modules.data_vendor.vendors', compact('vendors'));
    }

    // Tampilkan form create
    public function create()
    {
        return view('modules.data_vendor.create');
    }

    // Simpan data baru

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

        // Ambil hanya field yang boleh disimpan
        $data = $request->only(['name', 'type', 'contact_person', 'email', 'phone', 'address']);

        Partner::create($data);

        $role = Auth::user()->role->name ?? 'admin'; // pastikan role->name, bukan objek langsung
        return redirect()->route($role . '.vendors.index')->with('success', 'Vendor berhasil ditambahkan.');
    }


    // Tampilkan form edit
    public function edit($id)
    {
        $vendor = Partner::findOrFail($id);
        return view('modules.data_vendor.edit', compact('vendor'));
    }

    // Update data vendor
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

    // Hapus vendor
    public function destroy($id)
    {
        $vendor = Partner::findOrFail($id);
        $vendor->delete();
        $role = Auth::user()->role->name;
        return redirect()->route($role . '.vendors.index')->with('success', 'Vendor berhasil dihapus.');
    }
}
