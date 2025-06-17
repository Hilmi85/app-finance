@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-12 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span>
                Admin |
                <a href="{{ route($user->role->name . '.budgets.index') }}" class="hover:underline hover:text-gray-700">
                    Budgets
                </a>
            </span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Add</span>
        </div>
    </nav>
    <h2 class="text-2xl font-semibold text-slate-800">Create</h2>

    <!-- Error Message -->
    @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle mr-1"></i>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="" class="space-y-8">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label for="project" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-project-diagram mr-1 text-gray-500"></i>Nama Project
                </label>
                <input type="text" name="project" id="project" value="{{ old('project') }}"
                    placeholder="Masukkan nama project"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>

            <div>
                <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-heading mr-1 text-gray-500"></i>Judul Anggaran
                </label>
                <input type="text" name="judul" id="judul" value="{{ old('judul') }}"
                    placeholder="Masukkan judul anggaran"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-money-bill-wave mr-1 text-gray-500"></i>Jumlah Anggaran (Rp)
                </label>
                <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah') }}"
                    placeholder="Contoh: 100000000"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-toggle-on mr-1 text-gray-500"></i>Status
                </label>
                <select name="status" id="status"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm text-sm bg-white focus:outline-none focus:ring-2 focus:ring-gray-900 transition">
                    <option value="">-- Pilih status --</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label for="dibuat" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-user-edit mr-1 text-gray-500"></i>Dibuat Oleh
                </label>
                <input type="text" name="dibuat" id="dibuat" value="{{ old('dibuat') }}"
                    placeholder="Nama pembuat"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>

            <div>
                <label for="disetujui" class="block text-sm font-semibold text-gray-700 mb-1">
                    <i class="fas fa-user-check mr-1 text-gray-500"></i>Disetujui Oleh
                </label>
                <input type="text" name="disetujui" id="disetujui" value="{{ old('disetujui') }}"
                    placeholder="Nama penyetuju"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end space-x-4 pt-4">
            <button type="reset"
                class="flex items-center gap-2 px-6 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold hover:bg-gray-100 transition">
                <i class="fas fa-times-circle"></i>Batal
            </button>
            <button type="submit"
                class="flex items-center gap-2 bg-gray-900 text-white px-8 py-3 rounded-full font-semibold hover:bg-gray-700 transition">
                <i class="fas fa-save"></i>Simpan
            </button>
        </div>
    </form>
</div>
@endsection
