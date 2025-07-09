@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 mb-20">
    <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-[#F9FAFC] text-[#1E293B] scrollbar-hide">
        {{-- Breadcrumb --}}
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
        <span> Admin | Settings </span>
        <i class="fas fa-chevron-right text-[#3B82F6]"></i>
        <span class="text-[#3B82F6] font-semibold">Settings</span>
        </div>

        {{-- Judul Halaman --}}
        <h2 class="font-semibold text-[#1E293B] mb-4">Settings</h2>
        {{-- Isi konten halaman Settings di sini --}}
        <div class="bg-white rounded-lg p-6 shadow-sm">
        <p class="text-sm text-gray-600">Kelola konfigurasi aplikasi di sini.</p>
        {{-- Contoh form settings --}}
        </div>
    </main>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
