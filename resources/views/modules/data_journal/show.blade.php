@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
    <div class="container mx-auto px-6 py-10 max-w-4xl">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
                <span> Admin | <a href="{{ route($user->role->name . '.journals.index') }}" class="hover:underline hover:text-gray-700">Journals</a></span>
                <span class="text-[#3B82F6]">›</span>
                <span class="text-[#3B82F6] font-semibold">Detail</span>
            </div>
        </nav>

        <!-- Title -->
        <h2 class="text-xl font-semibold text-gray-800 mb-6">Detail Data Journal</h2>

        <!-- Detail Table -->
        <div class="bg-white rounded-lg shadow ring-1 ring-gray-200 overflow-hidden">
            <table class="table-auto w-full text-sm text-left text-gray-700 border">
                <tbody>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50 w-48">Date</th>
                        <td class="px-6 py-3">{{ $journal->date }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Description</th>
                        <td class="px-6 py-3">{{ $journal->description }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Reference</th>
                        <td class="px-6 py-3">{{ $journal->reference ?? '-' }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Product ID</th>
                        <td class="px-6 py-3">{{ $journal->product_id ?? '-' }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Created By</th>
                        <td class="px-6 py-3">{{ $journal->created_by ?? '-' }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Approved By</th>
                        <td class="px-6 py-3">{{ $journal->approved_by ?? '-' }}</td>
                    </tr>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Status</th>
                        <td class="px-6 py-3 capitalize font-semibold">{{ $journal->status }}</td>
                    </tr>
                    <tr>
                        <th class="px-6 py-3 font-medium bg-gray-50">Created At</th>
                        <td class="px-6 py-3">{{ $journal->created_at }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex justify-end">
            <!-- Buttons -->
            <div class="flex flex-row gap-2 sm:gap-3">
                <a href="{{ route($user->role->name . '.journals.index') }}"
                    class="inline-flex items-center justify-center px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full border border-gray-900 text-gray-900 text-xs sm:text-sm font-semibold hover:bg-gray-100 transition">
                    <i class="fas fa-arrow-left mr-1"></i>Batal
                </a>
                <a href="{{ route($user->role->name . '.journals.edit', $journal->id) }}"
                    class="inline-flex items-center bg-gray-900 text-white px-3 py-1.5 sm:px-3 sm:py-1.5 text-xs sm:text-sm rounded-full font-semibold hover:bg-gray-700 transition">
                    <i class="fas fa-pen mr-2"></i>Edit
                </a>
            </div>
        </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
