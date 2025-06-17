<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Loan;

class LoanController extends Controller
{
public function index()
    {
        $loans = Loan::latest()->get();
        return view('modules.data_loan.loans', compact('loans'));
    }

    public function create()
    {
        return view('modules.data_loan.create');
    }

    public function edit()
    {
        $loan = Loan::first();
        return view('modules.data_loan.edit', compact('loan'));
    }

    public function show()
    {
        $loan = Loan::first();
        return view('modules.data_loan.show', compact('loan'));
    }
}
