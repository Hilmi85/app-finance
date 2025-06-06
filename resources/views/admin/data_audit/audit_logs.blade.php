@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="container mx-auto px-4 py-6">
    <nav class="text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route('dashboard') }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Audit Log</span>
        </div>
    </nav>
    {{-- Heading --}}
    <h2 class="font-semibold text-[#1E293B] mb-4"> Audit Log</h2>

    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">User</th>
                    <th class="px-4 py-2 text-left">Action</th>
                    <th class="px-4 py-2 text-left">Model</th>
                    <th class="px-4 py-2 text-left">Timestamp</th>
                    <th class="px-4 py-2 text-left">IP Address</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border-t px-4 py-2">1</td>
                    <td class="border-t px-4 py-2">Admin User</td>
                    <td class="border-t px-4 py-2">Created</td>
                    <td class="border-t px-4 py-2">Vendor</td>
                    <td class="border-t px-4 py-2">2025-06-05 10:15:23</td>
                    <td class="border-t px-4 py-2">192.168.1.10</td>
                </tr>
                <tr>
                    <td class="border-t px-4 py-2">2</td>
                    <td class="border-t px-4 py-2">Admin User</td>
                    <td class="border-t px-4 py-2">Updated</td>
                    <td class="border-t px-4 py-2">Account</td>
                    <td class="border-t px-4 py-2">2025-06-05 11:30:47</td>
                    <td class="border-t px-4 py-2">192.168.1.10</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
