<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Partner;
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

        Partner::create($request->all());

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil ditambahkan.');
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

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil diperbarui.');
    }

    // Hapus vendor
    public function destroy($id)
    {
        $vendor = Partner::findOrFail($id);
        $vendor->delete();

        return redirect()->route('vendors.index')->with('success', 'Vendor berhasil dihapus.');
    }
}
