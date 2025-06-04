{{-- resources/views/admin/transactions.blade.php --}}
@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
<div class="flex-1 transition-all duration-300 ease-in-out overflow-y-auto h-screen scrollbar-hide">
  <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-[#F9FAFC] text-[#1E293B] scrollbar-hide">
    {{-- Breadcrumb --}}
    <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
      <span> Admin | Transactions </span>
      <i class="fas fa-chevron-right text-[#3B82F6]"></i>
      <span class="text-[#3B82F6] font-semibold">Transactions</span>
    </div>

    <h2 class="font-semibold text-[#1E293B] mb-4">Transactions</h2>
    {{-- Konten transaksi di sini --}}
    <div class="bg-white rounded-lg p-6 shadow-sm">
      <p class="text-sm text-gray-600">Ini adalah halaman manajemen Transactions.</p>
    </div>
  </main>
</div>
@include('layouts.footer')
@endsection
