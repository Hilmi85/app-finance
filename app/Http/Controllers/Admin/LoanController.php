<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;

class LoanController extends Controller
{
public function index()
    {
        $loans = Loan::latest()->get();
        return view('admin.data_loan.loans', compact('loans'));
    }

    public function create()
    {
        return view('admin.data_loan.create');
    }

    public function edit()
    {
        $loan = Loan::first();
        return view('admin.data_loan.edit', compact('loan'));
    }

    public function show()
    {
        $loan = Loan::first();
        return view('admin.data_loan.show', compact('loan'));
    }
}
