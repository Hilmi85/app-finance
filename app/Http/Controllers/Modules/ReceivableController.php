<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Receivable;
use Illuminate\Http\Request;

class ReceivableController extends Controller
{
    public function index()
    {
        $receivables = Receivable::latest()->get();
        return view('modules.data_receivable.receivables', compact('receivables'));
    }

    public function create()
    {
        return view('modules.data_receivable.create');
    }

    public function edit()
    {
        return view('modules.data_receivable.edit');
    }

    public function show()
    {
        return view('modules.data_receivable.show');
    }
}


