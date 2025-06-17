@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.receivables.index') }}" class="hover:underline hover:text-gray-700">Receivables</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Create</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Create Data Receivable</h2>

    <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
        <form action="" method="POST" class="space-y-6">
            @csrf

            <!-- Invoice Number -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-file-invoice text-gray-400 mr-1"></i> Invoice Number <span class="text-red-500">*</span>
                </label>
                <input type="text" name="invoice_number" placeholder="INV-2025-001"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('invoice_number') }}" required>
            </div>

            <!-- Amount -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-coins text-gray-400 mr-1"></i> Amount <span class="text-red-500">*</span>
                </label>
                <input type="number" step="0.01" name="amount" placeholder="0.00"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('amount') }}" required>
            </div>

            <!-- Due Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-calendar-day text-gray-400 mr-1"></i> Due Date <span class="text-red-500">*</span>
                </label>
                <input type="date" name="due_date"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('due_date') }}" required>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-flag text-gray-400 mr-1"></i> Status <span class="text-red-500">*</span>
                </label>
                <select name="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="unpaid" {{ old('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="overdue" {{ old('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                </select>
            </div>

            <!-- Create At -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-calendar-plus text-gray-400 mr-1"></i> Create At
                </label>
                <input type="datetime-local" name="create_at"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('create_at') }}">
            </div>

            <!-- Paid At -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-calendar-check text-gray-400 mr-1"></i> Paid At
                </label>
                <input type="datetime-local" name="paid_at"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('paid_at') }}">
            </div>

            <!-- Buttons -->
            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route($user->role->name . '.receivables.index') }}"
                    class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-gray-200 border border-gray-300 shadow-sm transition">
                    <i class="fas fa-times mr-2"></i> Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 shadow transition">
                    <i class="fas fa-save mr-2"></i> Simpan Request
                </button>
            </div>
        </form>
    </div>
</div>
@endsection


