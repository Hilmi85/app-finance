<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['journal', 'partner'])->latest()->get();

        return view('admin.data_transaction.transactions', compact('transactions'));
    }
}
