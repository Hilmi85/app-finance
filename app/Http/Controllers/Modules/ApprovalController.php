<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Budget;

class ApprovalController extends Controller
{
    public function index()
    {
        $budgets = Budget::latest()->paginate(10);
        // View diubah ke approvals.blade.php
        return view('modules.data_approval.approvals', compact('budgets'));
    }

    public function edit($id)
    {
        $budget = Budget::findOrFail($id);
        // View untuk form edit approval
        return view('modules.data_approval.edit', compact('budget'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'approve_by' => 'required|string|max:255',
        ]);

        $budget = Budget::findOrFail($id);
        $budget->status = $request->status;
        $budget->approve_by = $request->approve_by;
        $budget->save();

        return redirect()->route('approvals.index')->with('success', 'Status approval berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $budget = Budget::findOrFail($id);
        $budget->delete();

        return redirect()->route('approvals.index')->with('success', 'Data approval berhasil dihapus.');
    }
}
