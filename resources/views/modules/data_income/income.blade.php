@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-6">
    <h1 class="text-xl font-semibold mb-6">Income Summary Report</h1>
    
    <div class="bg-white shadow rounded-lg p-6 space-y-4">
        <div class="flex justify-between">
            <span>Total Income:</span>
            <span class="font-bold text-green-600">Rp {{ number_format($totalIncome, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between">
            <span>Total Paid Bills:</span>
            <span class="font-semibold">{{ $paidCount }}</span>
        </div>
        <div class="flex justify-between">
            <span>Unpaid Bills:</span>
            <span class="font-semibold text-red-500">{{ $unpaidCount }}</span>
        </div>
        <div class="flex justify-between">
            <span>Last Payment Received:</span>
            <span>{{ $latestPaidAt ? $latestPaidAt->format('d M Y') : '-' }}</span>
        </div>
    </div>
</div>
@endsection
