@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
                <span>
                    Admin |
                    <a href="{{ route($user->role->name . '.entries.index') }}" class="hover:underline hover:text-gray-700"> Entries</a>
                </span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
                <span class="text-[#3B82F6] font-semibold">Edit</span>
            </div>
        </nav>

        <!-- Form -->
        @if(isset($entry))
        <form action="{{ route($user->role->name . '.entries.update', $entry->id) }}" method="POST"
            class="space-y-6 bg-white p-6 rounded-lg shadow ring-1 ring-gray-200">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Data Journal Entry</h2>
            @csrf
            @method('PUT')

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Description <span class="text-red-500">*</span>
                </label>
                <input type="text" name="description"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('description', $entry->description) }}" required>
            </div>

            <!-- Debit -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Debit <span class="text-red-500">*</span>
                </label>
                <input type="number" step="0.01" name="debit"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('debit', $entry->debit) }}" required>
            </div>

            <!-- Credit -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Credit
                </label>
                <input type="number" step="0.01" name="credit"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('credit', $entry->credit) }}">
            </div>

            <!-- Created At -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Created At
                </label>
                <input type="date" name="created_at" readonly
                    class="w-full px-4 py-2 border border-gray-300 bg-gray-100 text-gray-700 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ optional($entry->created_at)->format('Y-m-d') }}">
            </div>

            <!-- Buttons -->
                <div class="flex justify-end">
                    <div class="flex flex-row gap-2 sm:gap-3">
                        <a href="{{ route($user->role->name . '.entries.index') }}"
                        class="inline-flex items-center justify-center px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full border border-gray-900 text-gray-900 text-xs sm:text-sm font-semibold hover:bg-gray-100 transition">
                            <i class="fas fa-arrow-left mr-1"></i>Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center bg-gray-900 text-white px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full font-semibold text-xs sm:text-sm hover:bg-gray-700 transition">
                            <i class="fas fa-save mr-1"></i>Simpan
                        </button>
                    </div>
                </div>
        </form>
        @else
            <p class="text-red-500">Data entry tidak ditemukan.</p>
        @endif
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
