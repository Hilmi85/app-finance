<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Models\Vendor; // Jika nanti ambil data dari database

class VendorController extends Controller
{
    public function index()
    {
        // Nanti bisa ditambahkan: $vendors = Vendor::all();
        return view('admin.data_vendor.vendors');
    }
}
