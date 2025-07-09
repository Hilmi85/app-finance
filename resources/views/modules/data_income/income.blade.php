@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 mb-20">
        <h1 class="text-lg sm:text-xl font-semibold mb-6">Income Summary Report</h1>

        <div class="bg-white shadow rounded-lg p-4 sm:p-6 divide-y divide-slate-200 text-sm sm:text-base">
            <div class="py-2 flex flex-col sm:flex-row justify-between gap-1 sm:gap-4">
                <span>Total Paid (Gross Income):</span>
                <span class="font-bold text-green-600 text-right sm:text-left">Rp {{ number_format($totalPaid, 0, ',', '.') }}</span>
            </div>

            <div class="py-2 flex flex-col sm:flex-row justify-between gap-1 sm:gap-4">
                <span>Total Budget Used:</span>
                <span class="text-right sm:text-left">Rp{{ number_format($totalBudgetUsed, 0, ',', '.') }}</span>
            </div>

            <div class="py-2 flex flex-col sm:flex-row justify-between gap-1 sm:gap-4">
                <span>Net Income (after Budget):</span>
                <span class="font-bold text-blue-600 text-right sm:text-left">Rp{{ number_format($netIncome, 0, ',', '.') }}</span>
            </div>

            <div class="py-2 flex flex-col sm:flex-row justify-between gap-1 sm:gap-4">
                <span>Last Payment Received:</span>
                <span class="text-right sm:text-left">{{ $latestPaidAt ? $latestPaidAt->format('d M Y') : '-' }}</span>
            </div>
        </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
