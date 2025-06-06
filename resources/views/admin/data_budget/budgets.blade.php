@extends('layouts.app')

@section('title', 'Budgets')

@section('content')
<div class="container mx-auto px-4 py-6">
    <nav class="text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route('dashboard') }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Budget</span>
        </div>
    </nav>
    {{-- Heading --}}
    <h2 class="font-semibold text-[#1E293B] mb-4"> Budget</h2>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Product ID</th>
                    <th class="px-4 py-2 text-left">Jumlah Anggaran</th>
                    <th class="px-4 py-2 text-left">Periode</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <tr>
                <td class="border-t px-4 py-2">1</td>
                <td class="border-t px-4 py-2">2001</td>
                <td class="border-t px-4 py-2">Rp 10.000.000</td>
                <td class="border-t px-4 py-2">2025-01-01</td>
                <td class="border-t px-4 py-2">
                    <a href="#" class="text-blue-500 hover:underline">Edit</a>
                    <a href="#" class="text-red-500 hover:underline ml-2">Hapus</a>
                </td>
            </tr>
            <tr>
                <td class="border-t px-4 py-2">2</td>
                <td class="border-t px-4 py-2">2002</td>
                <td class="border-t px-4 py-2">Rp 7.500.000</td>
                <td class="border-t px-4 py-2">2025-02-01</td>
                <td class="border-t px-4 py-2">
                    <a href="#" class="text-blue-500 hover:underline">Edit</a>
                    <a href="#" class="text-red-500 hover:underline ml-2">Hapus</a>
                </td>
            </tr>

            </tbody>
        </table>
    </div>
</div>
@endsection
