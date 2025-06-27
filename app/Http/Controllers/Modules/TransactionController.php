<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Partner;
use App\Models\Journal;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\Log;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['journal', 'partner'])->latest()->get();

        return view('modules.data_transaction.transactions', compact('transactions'));
    }

public function create()
{
    $partners = Partner::all();
    $accounts = Account::all(); // asumsi: kamu sudah punya model Account

    return view('modules.data_transaction.create', compact('partners', 'accounts'));
}

public function store(Request $request)
{
    // Ambil role user yang login (admin, finance, dll.)
    $role = Auth::user()->role;

    // Validasi input dari form
    $request->validate([
        'partner_id' => 'required|exists:partners,id',
        'amount' => 'required|numeric|min:1',
        'type' => 'required|string',
        'status' => 'required|string',
        'payment_method' => 'required|string',
        'debit_account_id' => 'required|exists:accounts,id',
        'credit_account_id' => 'required|exists:accounts,id',
    ]);

    DB::beginTransaction();

    try {
        // Step 1: Simpan transaksi
        $transaction = Transaction::create([
            'partner_id'      => $request->partner_id,
            'amount'          => $request->amount,
            'type'            => $request->type,
            'status'          => $request->status,
            'payment_method'  => $request->payment_method,
        ]);
        Log::info('Step 1: Transaction created', ['transaction_id' => $transaction->id]);
Log::info('Auth ID is', ['id' => Auth::id(), 'type' => gettype(Auth::id())]);

        // Step 2: Simpan jurnal header
        $journal = Journal::create([
            'transaction_id' => $transaction->id,
            'description'    => 'Auto journal for transaction #' . $transaction->id,
'created_by'     => Auth::id(),
            'date'           => now(),
        ]);
        Log::info('Step 2: Journal created', ['journal_id' => $journal->id]);

        // Step 3: Simpan jurnal entry (debit)
        JournalEntry::create([
            'journal_id' => $journal->id,
            'account_id' => $request->debit_account_id,
            'debit'      => $request->amount,
            'credit'     => 0,
        ]);
        Log::info('Step 3: Debit entry created');

        // Step 4: Simpan jurnal entry (kredit)
        JournalEntry::create([
            'journal_id' => $journal->id,
            'account_id' => $request->credit_account_id,
            'debit'      => 0,
            'credit'     => $request->amount,
        ]);
        Log::info('Step 4: Credit entry created');

        // Step 5: Update transaksi dengan ID jurnal
        $transaction->update([
            'journal_id' => $journal->id,
        ]);
        Log::info('Step 5: Transaction updated with journal_id');

        DB::commit(); // Commit hanya kalau semua sukses
        return redirect()->route($role . '.transactions.index')->with('success', 'Transaksi & jurnal berhasil disimpan.');

    } catch (\Exception $e) {
        DB::rollBack(); // Batalkan semua jika ada error

        // Log error ke file
        Log::error('Gagal menyimpan transaksi', [
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
        ]);

        // Tampilkan pesan ke user
        return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan transaksi. Silakan coba lagi.');
    }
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

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();
        $role = Auth::user()->role->name;

        return redirect()->route($role . '.transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }

}
