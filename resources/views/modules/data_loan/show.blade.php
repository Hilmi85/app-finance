@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-4xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.loans.index') }}" class="hover:underline hover:text-gray-700">Loans</a></span>
            <span class="text-[#3B82F6]">›</span>
            <span class="text-[#3B82F6] font-semibold">Detail</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Detail Data Loan</h2>

    <!-- Detail Table -->
    <div class="bg-white rounded-lg shadow ring-1 ring-gray-200 overflow-hidden">
        <table class="table-auto w-full text-sm text-left text-gray-700 border">
            <tbody>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50 w-48">Employee ID</th>
                    <td class="px-6 py-3">{{ $loan->employee_id }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Total Amount</th>
                    <td class="px-6 py-3">Rp {{ number_format($loan->amount, 0, ',', '.') }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Installment / Month</th>
                    <td class="px-6 py-3">Rp {{ number_format($loan->installment_per_month, 0, ',', '.') }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Start Date</th>
                    <td class="px-6 py-3">{{ $loan->start_date }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">End Date</th>
                    <td class="px-6 py-3">{{ $loan->end_date }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Status</th>
                    <td class="px-6 py-3 capitalize font-semibold">{{ $loan->status }}</td>
                </tr>
                <tr>
                    <th class="px-6 py-3 font-medium bg-gray-50">Created At</th>
                    <td class="px-6 py-3">{{ $loan->created_at }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Action Buttons -->
    <div class="mt-6 flex justify-end gap-3">
        <a href="{{ route($user->role->name . '.loans.index') }}"
           class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 border border-gray-300 rounded hover:bg-gray-200">
            Kembali
        </a>
        <a href="{{ route($user->role->name . '.loans.edit', $loan->id) }}"
           class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">
            Edit
        </a>
    </div>
</div>
@endsection
