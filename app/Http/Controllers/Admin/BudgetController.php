<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        // Nanti bisa diisi data budget dari database
        // Contoh: $budgets = Budget::all();
        // return view('admin.budgets', compact('budgets'));

        return view('admin.data_budget.budgets');
    }

    public function create()
    {
        return view('admin.data_budget.create');
    }

        public function edit()
    {
        // $product = Product::findOrFail($id);
        return view('admin.data_budget.edit');
    }
}
