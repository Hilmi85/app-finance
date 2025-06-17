@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none items-center">
            <span>
                Admin |
                <a href="{{ route($user->role->name . '.entries.index') }}" class="hover:underline hover:text-gray-700">
                    Entries
                </a>
            </span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">
                Create
            </span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">
        Create Data Entry
    </h2>

    <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
        <form action="{{ route($user->role->name . '.entries.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Journal ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-book mr-2 text-gray-500"></i>Journal ID <span class="text-red-500">*</span>
                </label>
                <input type="text" name="journal_id" placeholder="JRN001"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('journal_id') }}" required>
            </div>

            <!-- Account ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-file-invoice-dollar mr-2 text-gray-500"></i>Account ID <span class="text-red-500">*</span>
                </label>
                <input type="text" name="account_id" placeholder="ACC100"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('account_id') }}" required>
            </div>

            <!-- Debit -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-arrow-down mr-2 text-gray-500"></i>Debit
                </label>
                <input type="number" name="debit" step="0.01" placeholder="0.00"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('debit') }}">
            </div>

            <!-- Credit -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-arrow-up mr-2 text-gray-500"></i>Credit
                </label>
                <input type="number" name="credit" step="0.01" placeholder="0.00"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('credit') }}">
            </div>

            <!-- Memo -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-sticky-note mr-2 text-gray-500"></i>Memo
                </label>
                <textarea name="memo" rows="3" placeholder="Optional note..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition">{{ old('memo') }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route($user->role->name . '.entries.index') }}"
                    class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-gray-200 border border-gray-300 shadow-sm transition">
                    <i class="fas fa-times mr-2"></i> Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 shadow transition">
                    <i class="fas fa-save mr-2"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
