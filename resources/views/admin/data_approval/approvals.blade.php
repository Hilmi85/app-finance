@extends('layouts.app')

@section('title', 'Approvals')

@section('content')
<div class="container mx-auto px-4 py-6">
    <nav class="text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route('dashboard') }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Approval</span>
        </div>
    </nav>
    {{-- Heading --}}
    <h2 class="font-semibold text-[#1E293B] mb-4"> Approval</h2>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Requestor</th>
                    <th class="px-4 py-2 text-left">Request Type</th>
                    <th class="px-4 py-2 text-left">Date</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- Contoh data statis --}}
                <tr>
                    <td class="border-t px-4 py-2">1</td>
                    <td class="border-t px-4 py-2">Andi Wijaya</td>
                    <td class="border-t px-4 py-2">Purchase Order</td>
                    <td class="border-t px-4 py-2">2025-06-01</td>
                    <td class="border-t px-4 py-2">
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    </td>
                    <td class="border-t px-4 py-2">
                        <a href="#" class="text-green-600 hover:underline">Approve</a>
                        <a href="#" class="text-red-600 hover:underline ml-2">Reject</a>
                    </td>
                </tr>
                <tr>
                    <td class="border-t px-4 py-2">2</td>
                    <td class="border-t px-4 py-2">Sari Dewi</td>
                    <td class="border-t px-4 py-2">Leave Request</td>
                    <td class="border-t px-4 py-2">2025-06-03</td>
                    <td class="border-t px-4 py-2">
                        <span class="text-green-600 font-semibold">Approved</span>
                    </td>
                    <td class="border-t px-4 py-2">
                        <span class="text-gray-500">-</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
