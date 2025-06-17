@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-4xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.receivables.index') }}" class="hover:underline hover:text-gray-700">Receivables</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Detail</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Detail Data</h2>

    <!-- Detail Table -->
    <div class="bg-white rounded-lg shadow ring-1 ring-gray-200 overflow-hidden">
        <table class="table-auto w-full text-sm text-left text-gray-700 border">
            <tbody>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50 w-48">Invoice Number</th>
                    <td class="px-6 py-3">haha{{-- {{ $transaction->invoice_number ?? '-' }} --}}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Amount</th>
                    <td class="px-6 py-3">
                        {{-- Rp {{ number_format($transaction->amount, 0, ',', '.') }} --}}
                    </td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Due Date</th>
                    <td class="px-6 py-3">
                        {{-- {{ $transaction->due_date }} --}}
                    </td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Status</th>
                    <td class="px-6 py-3 capitalize">
                        {{-- {{ $transaction->status }} --}}
                    </td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Created At</th>
                    <td class="px-6 py-3">
                        {{-- {{ $transaction->created_at }} --}}
                    </td>
                </tr>
                <tr>
                    <th class="px-6 py-3 font-medium bg-gray-50">Paid At</th>
                    <td class="px-6 py-3">
                        {{-- {{ $transaction->paid_at ?? '-' }} --}}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Actions -->
    <div class="mt-6 flex justify-end gap-3">
        <a href="{{ route($user->role->name . '.receivables.index') }}"
        class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded hover:bg-gray-200">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>

        <a href="{{ route($user->role->name . '.receivables.edit', ['receivable' => 1]) }}"
        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            <i class="fas fa-edit mr-2"></i> Edit
        </a>
    </div>

</div>
@endsection
