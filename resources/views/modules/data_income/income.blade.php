@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-6">
    <h1 class="text-xl font-semibold mb-6">Income Summary Report</h1>
    
    <div class="bg-white shadow rounded-lg p-6 space-y-4">
        <div class="flex justify-between">
            <span>Total Paid (Gross Income):</span>
            <span class="font-bold text-green-600">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between">
            <span>Total Budget Used:</span>
            <span>Rp{{ number_format($totalBudgetUsed, 0, ',', '.') }}</span>
        </div>

        <div class="flex justify-between">
            <span>Net Income (after Budget):</span>
            <span class="font-bold text-blue-600">Rp{{ number_format($netIncome, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Last Payment Received:</span>
            <span>{{ $latestPaidAt ? $latestPaidAt->format('d M Y') : '-' }}</span>
        </div>
    </div>
</div>
@endsection
