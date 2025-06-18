@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none items-center">
            <span>Admin |
                <a href="{{ route($user->role->name . '.vendors.index') }}" class="hover:underline hover:text-gray-700">
                    Vendors
                </a>
            </span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">
                Add
            </span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-2xl font-bold text-[#1E293B] mb-8">
        Tambah Vendor
    </h2>

    <!-- Form -->
    <form action="{{ route($user->role->name . '.vendors.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow ring-1 ring-gray-200 space-y-6">
        @csrf

        <!-- Nama Partner -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-building mr-2 text-gray-500"></i>Nama Vendor
            </label>
            <input type="text" name="name" id="name"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="Contoh: PT Maju Jaya" required>
        </div>

        <!-- Tipe Partner -->
        <div>
            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-tags mr-2 text-gray-500"></i>Tipe
            </label>
            <select name="type" id="type"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="partner">Partner</option>
                <option value="client">Client</option>
            </select>
        </div>

        <!-- Kontak Person -->
        <div>
            <label for="contact_person" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-user mr-2 text-gray-500"></i>Kontak Person
            </label>
            <input type="text" name="contact_person" id="contact_person"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="Contoh: Budi Santoso">
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-envelope mr-2 text-gray-500"></i>Email
            </label>
            <input type="email" name="email" id="email"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="partner@example.com">
        </div>

        <!-- Nomor HP -->
        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-phone mr-2 text-gray-500"></i>Nomor HP
            </label>
            <input type="text" name="phone" id="phone"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="08xxxxxxxxxx">
        </div>

        <!-- Alamat -->
        <div>
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-map-marker-alt mr-2 text-gray-500"></i>Alamat
            </label>
            <textarea name="address" id="address" rows="3"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                placeholder="Jl. Raya No. 123, Jakarta Selatan"></textarea>
        </div>

        <!-- Tombol Submit -->
        <div class="text-right pt-4">
            <button type="submit"
                class="inline-flex items-center px-6 py-2 bg-blue-600 text-white font-medium rounded-full shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                <i class="fas fa-save mr-2"></i> Simpan
            </button>
        </div>
    </form>
</div>
@endsection
