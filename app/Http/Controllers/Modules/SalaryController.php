<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payroll;

class SalaryController extends Controller
{
    public function index()
    {
        $salaries = Payroll::latest()->get(); // Pastikan variabel ini benar
        return view('modules.data_salary.salaries', compact('salaries')); // Ganti jadi 'salaries'
    }

    public function create()
    {
        return view('modules.data_salary.create');
    }

    public function edit()
    {
        return view('modules.data_salary.edit');
    }

    public function show()
    {
        return view('modules.data_salary.show');
    }
}
