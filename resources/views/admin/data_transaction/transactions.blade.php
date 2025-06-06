@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
<div class="container mx-auto px-6 py-12">
    <nav class="text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route('dashboard') }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Transaction</span>
        </div>
    </nav>

    {{-- Heading --}}
    <h2 class="font-semibold text-[#1E293B] mb-4"> Transaction</h2>

    <div class="bg-white rounded-2xl p-6 shadow-md mt-10 border border-transparent hover:border-blue-600 transition-colors duration-300">
        @if($transactions->isEmpty())
            <p class="text-center text-gray-400 text-lg py-10">Belum ada data transaksi.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse table-auto text-gray-700 text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                            <th class="border-b border-gray-300 px-4 py-3 text-left">#</th>
                            <th class="border-b border-gray-300 px-4 py-3 text-left">Journal</th>
                            <th class="border-b border-gray-300 px-4 py-3 text-left">Type</th>
                            <th class="border-b border-gray-300 px-4 py-3 text-left">Amount</th>
                            <th class="border-b border-gray-300 px-4 py-3 text-left">Payment Method</th>
                            <th class="border-b border-gray-300 px-4 py-3 text-left">Vendor</th>
                            <th class="border-b border-gray-300 px-4 py-3 text-left">File</th>
                            <th class="border-b border-gray-300 px-4 py-3 text-left">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-4 py-3">{{ $transaction->id }}</td>
                                <td class="px-4 py-3">{{ $transaction->journal->name ?? '-' }}</td>
                                <td class="px-4 py-3 capitalize">{{ $transaction->type }}</td>
                                <td class="px-4 py-3 font-mono">Rp {{ number_format($transaction->amount, 2, ',', '.') }}</td>
                                <td class="px-4 py-3 capitalize">{{ $transaction->payment_method }}</td>
                                <td class="px-4 py-3">{{ $transaction->vendor->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    @if($transaction->file_url)
                                        <a href="{{ $transaction->file_url }}" target="_blank" class="text-blue-600 hover:underline font-semibold">Lihat File</a>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
