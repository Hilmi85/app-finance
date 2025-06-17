<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payable;
use Illuminate\Http\Request;

class PayableController extends Controller
{
    public function index()
    {
        $payables = Payable::latest()->get(); // Ambil semua data payable
        return view('admin.data_payable.payables', compact('payables'));
    }

    public function create()
    {
        return view('admin.data_payable.create');
    }

    public function edit()
    {
        return view('admin.data_payable.edit');
    }

    public function show()
    {
        return view('admin.data_payable.show');
    }

}
