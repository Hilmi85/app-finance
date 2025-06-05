<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        // Ambil semua transaksi beserta relasi journal dan vendor
        $transactions = Transaction::with(['journal', 'vendor'])->latest()->get();

        // Kirim ke view
        return view('admin.data_transaction.transactions', compact('transactions'));
    }
}
