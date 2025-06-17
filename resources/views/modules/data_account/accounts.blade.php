@extends('layouts.app')
@php
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('title', 'Accounts')

@section('content')
<div class="container mx-auto px-4 py-6">
    <nav class="text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Account</span>
        </div>
    </nav>
    {{-- Heading --}}
    <h2 class="font-semibold text-[#1E293B] mb-4"> Account</h2>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Account Name</th>
                    <th class="px-4 py-2 text-left">Type</th>
                    <th class="px-4 py-2 text-left">Balance</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- Contoh data statis --}}
                <tr>
                    <td class="border-t px-4 py-2">1</td>
                    <td class="border-t px-4 py-2">Cash Account</td>
                    <td class="border-t px-4 py-2">Asset</td>
                    <td class="border-t px-4 py-2">Rp 15,000,000</td>
                    <td class="border-t px-4 py-2">
                        <span class="text-green-600 font-semibold">Active</span>
                    </td>
                    <td class="border-t px-4 py-2">
                        <a href="#" class="text-blue-500 hover:underline">Edit</a>
                        <a href="#" class="text-red-500 hover:underline ml-2">Delete</a>
                    </td>
                </tr>
                <tr>
                    <td class="border-t px-4 py-2">2</td>
                    <td class="border-t px-4 py-2">Bank BCA</td>
                    <td class="border-t px-4 py-2">Asset</td>
                    <td class="border-t px-4 py-2">Rp 50,000,000</td>
                    <td class="border-t px-4 py-2">
                        <span class="text-yellow-600 font-semibold">Inactive</span>
                    </td>
                    <td class="border-t px-4 py-2">
                        <a href="#" class="text-blue-500 hover:underline">Edit</a>
                        <a href="#" class="text-red-500 hover:underline ml-2">Delete</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
