<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Receivable;
use Illuminate\Http\Request;

class ReceivableController extends Controller
{
    public function index()
    {
        $receivables = Receivable::latest()->get();
        return view('admin.data_receivable.receivables', compact('receivables'));
    }

    public function create()
    {
        return view('admin.data_receivable.create');
    }

    public function edit()
    {
        return view('admin.data_receivable.edit');
    }

    public function show()
    {
        return view('admin.data_receivable.show');
    }
}


