@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.payables.index') }}" class="hover:underline hover:text-gray-700">Payables</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Edit</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Data Payables</h2>

    <!-- Form -->
    <form action="" method="POST"
        class="space-y-6 bg-white p-6 rounded-lg shadow ring-1 ring-gray-200">
        @csrf
        {{-- @method('PUT') --}}

        <!-- Invoice Number -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-receipt mr-2 text-gray-500"></i>Invoice Number <span class="text-red-500">*</span>
            </label>
            <input type="text" name="invoice_number" placeholder="INV-2025-001"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('invoice_number') }}" required>
        </div>

        <!-- Amount -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-money-bill-wave mr-2 text-gray-500"></i>Amount <span class="text-red-500">*</span>
            </label>
            <input type="number" step="0.01" name="amount" placeholder="0.00"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('amount') }}" required>
        </div>

        <!-- Due Date -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-calendar-alt mr-2 text-gray-500"></i>Due Date <span class="text-red-500">*</span>
            </label>
            <input type="date" name="due_date"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('due_date') }}" required>
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-info-circle mr-2 text-gray-500"></i>Status <span class="text-red-500">*</span>
            </label>
            <select name="status"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition" required>
                <option value="">-- Pilih Status --</option>
                <option value="unpaid" {{ old('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="overdue" {{ old('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
            </select>
        </div>

        <!-- Paid At (Optional) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-clock mr-2 text-gray-500"></i>Paid At
            </label>
            <input type="datetime-local" name="paid_at"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('paid_at') }}">
        </div>

        <!-- Submit -->
        <div class="pt-4">
            <button type="submit"
                class="inline-flex items-center px-6 py-3 bg-gray-900 text-white font-semibold rounded-full shadow-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 transition">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
