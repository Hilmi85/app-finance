<?php

namespace App\Http\Controllers\Modules;

use App\Http\Controllers\Controller;
use App\Models\Payable;
use App\Models\Partner;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIncome = Payable::where('status', 'paid')->sum('amount');
        $paidCount   = Payable::where('status', 'paid')->count();
        $unpaidCount = Payable::where('status', '!=', 'paid')->count();
        $latestPaid  = Payable::where('status', 'paid')->latest('paid_at')->first();
        $latestPaidAt = $latestPaid?->paid_at;
        $clientCount = Partner::count();
        $transactionCount = Payable::where('status', 'paid')
            ->whereMonth('paid_at', Carbon::now()->month)
            ->whereYear('paid_at', Carbon::now()->year)
            ->count();

        // 📊 Tambahan untuk grafik pendapatan per bulan
        $months = collect();
        $monthlyIncomes = collect();

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $label = $monthDate->format('M Y');
            $income = Payable::where('status', 'paid')
                ->whereYear('paid_at', $monthDate->year)
                ->whereMonth('paid_at', $monthDate->month)
                ->sum('amount');

            $months->push($label);
            $monthlyIncomes->push((float) $income); // 👈 pastikan float agar grafik bisa baca
        }

        return view('modules.dashboard', compact(
            'totalIncome',
            'paidCount',
            'unpaidCount',
            'latestPaidAt',
            'clientCount',
            'transactionCount',
            'months',
            'monthlyIncomes'
        ));
    }
}
