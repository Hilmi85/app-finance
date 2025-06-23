<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payable;
use App\Models\Budget;

class ReportController extends Controller
{
    public function incomeSummary()
    {
        $totalPaid = Payable::where('status', 'paid')->sum('amount');
        $totalBudgetUsed = Budget::where('status', 'approved')->sum('amount');
        $netIncome = $totalPaid - $totalBudgetUsed;
        $paidCount = Payable::where('status', 'paid')->count();
        $unpaidCount = Payable::where('status', '!=', 'paid')->count();
        $latestPaid = Payable::where('status', 'paid')->latest('paid_at')->first();
        $latestPaidAt = $latestPaid?->paid_at;

        return view('modules.data_income.income', compact(
            'totalPaid',
            'totalBudgetUsed',
            'netIncome',
            'paidCount',
            'unpaidCount',
            'latestPaidAt'
        ));
    }
}
