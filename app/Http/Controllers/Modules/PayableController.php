<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Payable;
use App\Models\Partner;
use App\Models\ProjectRequest;
use App\Models\Transaction;
use App\Models\Journal;
use App\Models\JournalEntry;

class PayableController extends Controller
{
    public function index()
    {
        $payables = Payable::latest()->get();
        return view('modules.data_payable.payables', compact('payables'));
    }

    public function edit($id)
    {
        $payable = Payable::findOrFail($id);
        $vendors = Partner::all();
        return view('modules.data_payable.edit', compact('payable', 'vendors'));
    }

    public function show($id)
    {
        $payable = Payable::with('partner')->findOrFail($id);
        return view('modules.data_payable.show', compact('payable'));
    }

    public function create(Request $request)
    {
        $projectRequest = ProjectRequest::find($request->project_request_id);
        return view('modules.data_payable.create', compact('projectRequest'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required',
            'amount' => 'required|numeric',
            'due_date' => 'required|date',
            'status' => 'required|string',
        ]);

        Payable::create([
            'partner_id' => $request->partner_id,
            'project_request_id' => $request->project_request_id,
            'invoice_number' => $request->invoice_number,
            'amount' => $request->amount,
            'due_date' => $request->due_date,
            'status' => $request->status,
        ]);

        return redirect()->route('payables.index')->with('success', 'Payable created.');
    }

    public function update(Request $request, $id)
    {
        $payable = Payable::findOrFail($id);

        Log::info('PAYABLE UPDATE REQUEST:', $request->all());

        $validated = $request->validate([
            'invoice_number' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,paid',
        ]);

        $validated['paid_at'] = $validated['status'] === 'paid' ? now() : null;

        DB::beginTransaction();

        try {
            $payable->update($validated);
            Log::info('PAYABLE STATUS AFTER update():', ['status' => $payable->status]);

            if ($validated['status'] === 'paid') {
                // Log sebelum create
                Log::info('CREATING TRANSACTION', [
                    'partner_id' => $payable->partner_id,
                    'amount' => $payable->amount
                ]);

                $transaction = Transaction::create([
                    'partner_id'     => $payable->partner_id,
                    'amount'         => $payable->amount,
                    'type'           => 'income',
                    'status'         => 'approved',
                    'payment_method' => 'manual',
                ]);

                $journal = Journal::create([
                    'transaction_id' => $transaction->id,
                    'description'    => 'Auto journal for payable #' . $payable->id,
                    'created_by'     => Auth::id(),
                    'date'           => now(),
                    'status'         => 'approved',
                ]);

                JournalEntry::create([
                    'journal_id' => $journal->id,
                    'account_id' => 6, // ID akun Bank (Kas)
                    'debit'      => $payable->amount,
                    'credit'     => 0,
                ]);

                JournalEntry::create([
                    'journal_id' => $journal->id,
                    'account_id' => 7, // ID akun Piutang Usaha
                    'debit'      => 0,
                    'credit'     => $payable->amount,
                ]);

                $payable->transaction_id = $transaction->id;
                $payable->save();
                Log::info('PAYABLE AFTER UPDATE:', $payable->refresh()->toArray());
            }

            // Update remaining_budget
            if ($payable->projectRequest) {
                $projectRequest = $payable->projectRequest;
                $totalPaid = $projectRequest->payables()->where('status', 'paid')->sum('amount');
                $totalBudgetUsed = $projectRequest->budgets()->where('status', 'approved')->sum('amount');
                $projectRequest->remaining_budget = $totalPaid - $totalBudgetUsed;
                $projectRequest->save();
            }

            DB::commit();
            Log::info('COMMIT SUCCEEDED');
            return redirect()->route(Auth::user()->role->name . '.payables.index')
                             ->with('success', 'Data payable berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('ROLLBACK DUE TO:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }
}
