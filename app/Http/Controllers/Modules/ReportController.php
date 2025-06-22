<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payable;

class ReportController extends Controller
{
        //
    public function incomeSummary()
    {
        $totalIncome = Payable::where('status', 'paid')->sum('amount');
        $paidCount   = Payable::where('status', 'paid')->count();
        $unpaidCount = Payable::where('status', '!=', 'paid')->count();
        
        $latestPaid = Payable::where('status', 'paid')->latest('paid_at')->first();
        $latestPaidAt = $latestPaid?->paid_at;

        return view('modules.data_income.income', compact(
            'totalIncome', 'paidCount', 'unpaidCount', 'latestPaidAt'
        ));
    }

}
