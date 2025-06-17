@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.requests.index') }}" class="hover:underline hover:text-gray-700">Requests</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Edit</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Request</h2>

    <!-- Form -->
    <form action="{{ route($user->role->name . '.requests.update', $requestData->id) }}" method="POST" class="space-y-6 bg-white p-8 rounded-xl shadow-xl ring-1 ring-gray-200">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" name="title" required value="{{ old('title', $requestData->title) }}"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition">
            </div>
        </div>

        <!-- Description -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi <span class="text-red-500">*</span></label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-start pt-2 text-gray-400">
                    <i class="fas fa-pen"></i>
                </span>
                <textarea name="description" rows="4" class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition">{{ old('description', $requestData->description) }}</textarea>
            </div>
        </div>

        <!-- Vendor -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Vendor <span class="text-red-500">*</span></label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-briefcase"></i>
                </span>
                <select name="vendor_id" required
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">-- Pilih Vendor --</option>
                    @foreach ($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ old('vendor_id', $requestData->vendor_id) == $vendor->id ? 'selected' : '' }}>
                            {{ $vendor->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Status -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-tasks"></i>
                </span>
                <select name="status"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">-- Pilih Status --</option>
                    <option value="pending" {{ old('status', $requestData->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ old('status', $requestData->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ old('status', $requestData->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
        </div>

        <!-- Approved By -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Disetujui Oleh</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <i class="fas fa-user-check"></i>
                </span>
                <select name="approved_by"
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">-- Pilih Approver --</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('approved_by', $requestData->approved_by) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Approved At -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Disetujui</label>
            <input type="datetime-local" name="approved_at"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition"
                value="{{ old('approved_at', $requestData->approved_at ? \Carbon\Carbon::parse($requestData->approved_at)->format('Y-m-d\TH:i') : '') }}">
        </div>

        <!-- Buttons -->
        <div class="pt-4 flex justify-end space-x-3">
            <a href="{{ route($user->role->name . '.requests.index') }}"
                class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-gray-200 border border-gray-300 shadow-sm transition">
                <i class="fas fa-times mr-2"></i> Batal
            </a>
            <button type="submit"
                class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 shadow transition">
                <i class="fas fa-save mr-2"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
