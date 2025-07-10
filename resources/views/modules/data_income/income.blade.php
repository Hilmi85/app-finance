@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-4xl px-6 py-16">
    <div class="mb-12">
        <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight leading-snug">
        Income Summary Report
        </h1>
        <p class="text-gray-500 mt-2 text-base">Latest overview of your income performance</p>
    </div>

    <div class="grid gap-6">
        {{-- Total Paid --}}
        <div class="bg-white border-l-4 border-green-500 shadow-sm rounded-xl p-6 hover:shadow-md transition">
            <div class="text-sm text-gray-500 mb-1">Total Paid (Gross)</div>
            <div class="text-2xl font-semibold text-green-700 tracking-tight">
                Rp {{ number_format($totalPaid, 0, ',', '.') }}
            </div>
        </div>

        {{-- Budget Used --}}
        <div class="bg-white border-l-4 border-yellow-400 shadow-sm rounded-xl p-6 hover:shadow-md transition">
            <div class="text-sm text-gray-500 mb-1">Total Budget Used</div>
            <div class="text-xl font-medium text-gray-800">
                Rp{{ number_format($totalBudgetUsed, 0, ',', '.') }}
            </div>
        </div>

        {{-- Net Income --}}
        <div class="bg-white border-l-4 border-blue-500 shadow-sm rounded-xl p-6 hover:shadow-md transition">
            <div class="text-sm text-gray-500 mb-1">Net Income (After Budget)</div>
            <div class="text-2xl font-semibold text-blue-700 tracking-tight">
                Rp{{ number_format($netIncome, 0, ',', '.') }}
            </div>
        </div>

        {{-- Last Payment --}}
        <div class="bg-white border-l-4 border-purple-500 shadow-sm rounded-xl p-6 hover:shadow-md transition">
            <div class="text-sm text-gray-500 mb-1">Last Payment Received</div>
            <div class="text-base text-gray-700">
                {{ $latestPaidAt ? $latestPaidAt->format('d M Y') : '-' }}
            </div>
        </div>
    </div>

    <div class="mt-10 text-sm text-gray-400 text-center">
        Report generated on {{ now()->format('d M Y') }}
    </div>
</div>

<div class="mt-24">
    @include('layouts.footer')
</div>
@endsection
