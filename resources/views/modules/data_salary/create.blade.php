@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin |
                <a href="{{ route($user->role->name . '.salaries.index') }}" class="hover:underline hover:text-gray-700">Salaries</a>
            </span>
            <i class="fas fa-chevron-right text-gray-400"></i>
            <span class="text-blue-500 font-semibold">Create</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Create Data Salaries</h2>

    <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
        <form action="" method="POST" class="space-y-6">
            @csrf

            <!-- Employee ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-id-badge mr-1 text-gray-500"></i> Employee ID <span class="text-red-500">*</span>
                </label>
                <input type="text" name="employee_id"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('employee_id') }}" required>
            </div>

            <!-- Month -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-calendar-alt mr-1 text-gray-500"></i> Month <span class="text-red-500">*</span>
                </label>
                <input type="date" name="month"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('month') }}" required>
            </div>

            <!-- Basic Salary -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-money-bill-wave mr-1 text-gray-500"></i> Basic Salary <span class="text-red-500">*</span>
                </label>
                <input type="number" name="basic_salary"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('basic_salary') }}" required>
            </div>

            <!-- Allowances -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-hand-holding-usd mr-1 text-gray-500"></i> Allowances <span class="text-red-500">*</span>
                </label>
                <input type="number" name="allowances"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('allowances') }}" required>
            </div>

            <!-- Deductions -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-minus-circle mr-1 text-gray-500"></i> Deductions <span class="text-red-500">*</span>
                </label>
                <input type="number" name="deductions"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('deductions') }}" required>
            </div>

            <!-- Net Salary -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-wallet mr-1 text-gray-500"></i> Net Salary <span class="text-red-500">*</span>
                </label>
                <input type="number" name="net_salary"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('net_salary') }}" required>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-flag mr-1 text-gray-500"></i> Status <span class="text-red-500">*</span>
                </label>
                <select name="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="unpaid" {{ old('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="overdue" {{ old('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                </select>
            </div>

            <!-- Paid At -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-calendar-check mr-1 text-gray-500"></i> Paid At
                </label>
                <input type="datetime-local" name="paid_at"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('paid_at') }}">
            </div>

            <!-- Create At -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-clock mr-1 text-gray-500"></i> Create At
                </label>
                <input type="datetime-local" name="create_at"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('create_at') }}">
            </div>

            <!-- Buttons -->
            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route($user->role->name . '.salaries.index') }}"
                    class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-gray-200 border border-gray-300 shadow-sm transition">
                    <i class="fas fa-times mr-2 text-gray-600"></i> Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 shadow transition">
                    <i class="fas fa-save mr-2 text-white"></i> Simpan Request
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
