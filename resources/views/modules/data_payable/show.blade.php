@extends('layouts.app')

@php
    $user = Auth::user();
@endphp

@section('content')
    <div class="container mx-auto px-6 py-10 max-w-4xl">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
                <span> Admin |
                    <a href="{{ route($user->role->name . '.payables.index') }}" class="hover:underline hover:text-gray-700">Payables</a>
                </span>
                <span class="text-[#3B82F6]">›</span>
                <span class="text-[#3B82F6] font-semibold">Detail</span>
            </div>
        </nav>

        <!-- Title -->
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Detail Data Payable</h2>

        <!-- Detail Table -->
        <div class="bg-white rounded-lg shadow ring-1 ring-gray-200 overflow-hidden">
            <table class="table-auto w-full text-sm text-left text-gray-700 border">
                <tbody>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50 w-48">Invoice Number</th>
                        <td class="px-6 py-3">{{ $payable->invoice_number }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Vendor</th>
                        <td class="px-6 py-3">{{ $payable->partner?->name ?? '-' }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Amount</th>
                        <td class="px-6 py-3">Rp {{ number_format($payable->amount, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Due Date</th>
                        <td class="px-6 py-3">{{ \Carbon\Carbon::parse($payable->due_date)->format('d M Y') }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Status</th>
                        <td class="px-6 py-3 capitalize font-semibold">{{ $payable->status }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Created At</th>
                        <td class="px-6 py-3">{{ \Carbon\Carbon::parse($payable->created_at)->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th class="px-6 py-3 font-medium bg-gray-50">Paid At</th>
                        <td class="px-6 py-3">
                            {{ $payable->paid_at ? \Carbon\Carbon::parse($payable->paid_at)->format('d M Y H:i') : '-' }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Actions -->
        <div class="mt-6 flex justify-end">
            <!-- Buttons -->
            <div class="flex flex-row gap-2 sm:gap-3">
                <a href="{{ route($user->role->name . '.payables.index') }}"
                    class="inline-flex items-center justify-center px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full border border-gray-900 text-gray-900 text-xs sm:text-sm font-semibold hover:bg-gray-100 transition">
                    <i class="fas fa-arrow-left mr-1"></i>Batal
                </a>
                <a href="{{ route($user->role->name . '.payables.edit', $payable->id) }}"
                    class="inline-flex items-center bg-gray-900 text-white px-3 py-1.5 sm:px-3 sm:py-1.5 text-xs sm:text-sm rounded-full font-semibold hover:bg-gray-700 transition">
                    <i class="fas fa-pen mr-2"></i>Edit
                </a>
            </div>
        </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
