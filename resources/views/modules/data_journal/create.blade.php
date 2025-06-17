@extends('layouts.app')

@php
    $user = Auth::user();
    // $projects = $user->role->name === 'admin' ? \App\Models\Project::all() : $user->projects;
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none items-center">
            <span>
                Admin |
                <a href="{{ route($user->role->name .'.journals.index') }}" class="hover:underline hover:text-gray-700">
                    Journals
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
        Create Data Journal
    </h2>

    <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
        <form action="{{ route($user->role->name .'.journals.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Date -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-calendar mr-2 text-gray-500"></i>Date <span class="text-red-500">*</span>
                </label>
                <input type="date" name="date"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('date') }}" required>
            </div>

            <!-- Description -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-align-left mr-2 text-gray-500"></i>Description <span class="text-red-500">*</span>
                </label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    required>{{ old('description') }}</textarea>
            </div>

            <!-- Reference -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-link mr-2 text-gray-500"></i>Reference
                </label>
                <input type="text" name="reference" placeholder="REF-001"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('reference') }}">
            </div>

            <!-- Product ID -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-box mr-2 text-gray-500"></i>Product ID
                </label>
                <input type="text" name="product_id" placeholder="PRD123"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('product_id') }}">
            </div>

            <!-- Created By -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-user-edit mr-2 text-gray-500"></i>Created By
                </label>
                <input type="text" name="created_by" placeholder="Admin"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('created_by') }}">
            </div>

            <!-- Approved By -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-user-check mr-2 text-gray-500"></i>Approved By
                </label>
                <input type="text" name="approved_by" placeholder="Manager"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                    value="{{ old('approved_by') }}">
            </div>

            <!-- Status -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    <i class="fas fa-info-circle mr-2 text-gray-500"></i>Status <span class="text-red-500">*</span>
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
            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route($user->role->name . '.journals.index') }}"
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
