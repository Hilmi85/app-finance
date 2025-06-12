<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;

class VendorController extends Controller
{
    public function index()
    {
        $partners = Partner::all();
        return view('admin.data_vendor.vendors', compact('partners'));
    }

    public function create()
    {
        return view('admin.data_vendor.create');
    }
}
