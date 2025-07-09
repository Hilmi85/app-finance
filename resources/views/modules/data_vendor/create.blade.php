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
                    Create
                </span>
            </div>
        </nav>

        <!-- Title -->


        <!-- Form -->
        <form action="{{ route($user->role->name . '.vendors.store') }}" method="POST" class="bg-white p-8 rounded-xl shadow ring-1 ring-gray-200 space-y-6">
            @csrf
            <h2 class="text-2xl font-bold text-[#1E293B] mb-8">
                Tambah Vendor
            </h2>

            <!-- Nama Partner -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Vendor
                </label>
                <input type="text" name="name" id="name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Contoh: PT Maju Jaya" required>
            </div>

            <!-- Tipe Partner -->
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-1">
                    Tipe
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
                    Kontak Person
                </label>
                <input type="text" name="contact_person" id="contact_person"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Contoh: Budi Santoso">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                    Email
                </label>
                <input type="email" name="email" id="email"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="partner@example.com">
            </div>

            <!-- Nomor HP -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                    Nomor HP
                </label>
                <input type="text" name="phone" id="phone"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="08xxxxxxxxxx">
            </div>

            <!-- Alamat -->
            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">
                    Alamat
                </label>
                <textarea name="address" id="address" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Jl. Raya No. 123, Jakarta Selatan"></textarea>
            </div>

            <!-- Tombol Submit -->
            <div class="flex justify-end">
                    <div class="flex flex-row gap-2 sm:gap-3">
                        <a href="{{ route($user->role->name . '.vendors.index') }}"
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

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
