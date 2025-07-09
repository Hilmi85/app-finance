@extends('layouts.app')

@php
    $user = Auth::user();
    // $projects = $user->role->name === 'admin' ? \App\Models\Project::all() : $user->projects;
@endphp
@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
                <span> Admin | <a href="{{ route($user->role->name . '.journals.index') }}" class="hover:underline hover:text-gray-700"> Journal</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
                <span class="text-[#3B82F6] font-semibold"> Create </span>
            </div>
        </nav>

        <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                Create Data Journal
            </h2>
            <form action="{{ route($user->role->name .'.journals.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Date <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="date"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                        value="{{ old('date') }}" required>
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                        required>{{ old('description') }}</textarea>
                </div>

                <!-- Reference -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Reference
                    </label>
                    <input type="text" name="reference" placeholder="REF-001"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                        value="{{ old('reference') }}">
                </div>

                <!-- Product ID -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Product ID
                    </label>
                    <input type="text" name="product_id" placeholder="PRD123"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                        value="{{ old('product_id') }}">
                </div>

                <!-- Created By -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Created By
                    </label>
                    <input type="text" name="created_by" placeholder="Admin"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                        value="{{ old('created_by') }}">
                </div>

                <!-- Approved By -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Approved By
                    </label>
                    <input type="text" name="approved_by" placeholder="Manager"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                        value="{{ old('approved_by') }}">
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end">
                    <div class="flex flex-row gap-2 sm:gap-3">
                        <a href="{{ route($user->role->name . '.journals.index') }}"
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
        </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
