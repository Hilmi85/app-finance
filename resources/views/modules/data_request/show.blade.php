@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-4xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.requests.index') }}" class="hover:underline hover:text-gray-700">Requests</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Detail</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Detail Request</h2>

    <!-- Detail Table -->
    <div class="bg-white rounded-lg shadow ring-1 ring-gray-200 overflow-hidden">
        <table class="table-auto w-full text-sm text-left text-gray-700 border">
            <tbody>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50 w-48">ID</th>
                    <td class="px-6 py-3">{{ $requestData->id }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Judul</th>
                    <td class="px-6 py-3">{{ $requestData->title }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Deskripsi</th>
                    <td class="px-6 py-3">{{ $requestData->description }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Status</th>
                    <td class="px-6 py-3 capitalize">{{ $requestData->status }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Vendor</th>
                    <td class="px-6 py-3">{{ $requestData->vendor->name ?? '-' }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Dibuat oleh</th>
                    <td class="px-6 py-3">{{ $requestData->user->name ?? '-' }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Disetujui oleh</th>
                    <td class="px-6 py-3">{{ $requestData->approver->name ?? '-' }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Tanggal Disetujui</th>
                    <td class="px-6 py-3">{{ $requestData->approved_at ?? '-' }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Tanggal Dibuat</th>
                    <td class="px-6 py-3">{{ $requestData->created_at }}</td>
                </tr>
                <tr>
                    <th class="px-6 py-3 font-medium bg-gray-50">Terakhir Diupdate</th>
                    <td class="px-6 py-3">{{ $requestData->updated_at }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Actions -->
    <div class="mt-6 flex justify-end gap-3">
        <a href="{{ route($user->role->name . '.requests.edit', $requestData->id) }}"
           class="inline-flex items-center px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
            <i class="fas fa-edit mr-2"></i> Edit
        </a>

        <a href="{{ route($user->role->name . '.requests.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded hover:bg-gray-200">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>
</div>
@endsection
