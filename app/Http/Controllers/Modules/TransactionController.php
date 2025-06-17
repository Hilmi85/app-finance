<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Partner;
use App\Models\Journal;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['journal', 'partner'])->latest()->get();

        return view('modules.data_transaction.transactions', compact('transactions'));
    }

    public function create()
    {
        return view('modules.data_transaction.create');
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        $partners = Partner::all();
        $journals = Journal::all();

        return view('modules.data_transaction.edit', compact('transaction', 'partners', 'journals'));
    }

    public function show($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('modules.data_transaction.show', compact('transaction'));
    }

}
