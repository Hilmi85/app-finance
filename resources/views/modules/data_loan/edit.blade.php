@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.loans.index') }}" class="hover:underline hover:text-gray-700">Loans</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Edit</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Data Loan</h2>

    <!-- Form -->
    <form action="#" method="POST" {{-- Sementara nonaktifkan route update --}}
        class="space-y-6 bg-white p-6 rounded-lg shadow ring-1 ring-gray-200">
        @csrf
        {{-- @method('PUT') --}}

        <!-- Employee ID -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-id-card mr-2 text-gray-500"></i>Employee ID <span class="text-red-500">*</span>
            </label>
            <input type="text" name="employee_id" placeholder="EMP001"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('employee_id', $loan->employee_id ?? '') }}" required>
        </div>

        <!-- Amount -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-money-bill-wave mr-2 text-gray-500"></i>Total Amount <span class="text-red-500">*</span>
            </label>
            <input type="number" step="0.01" name="amount" placeholder="0.00"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('amount', $loan->amount ?? '') }}" required>
        </div>

        <!-- Installment per Month -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-coins mr-2 text-gray-500"></i>Installment / Month <span class="text-red-500">*</span>
            </label>
            <input type="number" step="0.01" name="installment_per_month" placeholder="0.00"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('installment_per_month', $loan->installment_per_month ?? '') }}" required>
        </div>

        <!-- Start Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-calendar-alt mr-2 text-gray-500"></i>Start Date <span class="text-red-500">*</span>
            </label>
            <input type="date" name="start_date"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('start_date', optional($loan->start_date)->format('Y-m-d')) }}" required>
        </div>

        <!-- End Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-calendar-minus mr-2 text-gray-500"></i>End Date <span class="text-red-500">*</span>
            </label>
            <input type="date" name="end_date"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('end_date', optional($loan->end_date)->format('Y-m-d')) }}" required>
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-info-circle mr-2 text-gray-500"></i>Status <span class="text-red-500">*</span>
            </label>
            <select name="status"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition" required>
                <option value="">-- Pilih Status --</option>
                <option value="active" {{ old('status', $loan->status ?? '') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="completed" {{ old('status', $loan->status ?? '') == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="defaulted" {{ old('status', $loan->status ?? '') == 'defaulted' ? 'selected' : '' }}>Defaulted</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="pt-4">
            <button type="submit"
                class="inline-flex items-center px-6 py-3 bg-blue-500 text-white font-semibold rounded-full shadow-md">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
