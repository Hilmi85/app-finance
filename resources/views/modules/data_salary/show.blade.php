@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-4xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.salaries.index') }}" class="hover:underline hover:text-gray-700">Salaries</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Detail</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Detail Data Salaries</h2>

    <!-- Detail Table -->
    <div class="bg-white rounded-lg shadow ring-1 ring-gray-200 overflow-hidden">
        <table class="table-auto w-full text-sm text-left text-gray-700 border">
            <tbody>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50 w-56">
                        <i class="fas fa-id-badge mr-2"></i>Employee ID
                    </th>
                    <td class="px-6 py-3">haha {{-- {{ $salary->employee_id }} --}}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">
                        <i class="fas fa-calendar-alt mr-2"></i>Month
                    </th>
                    <td class="px-6 py-3">{{-- {{ $salary->month }} --}}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">
                        <i class="fas fa-tag mr-2"></i>Basic Salary
                    </th>
                    <td class="px-6 py-3">{{-- {{ $salary->basic_salary }} --}}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">
                        <i class="fas fa-plus-circle mr-2"></i>Allowances
                    </th>
                    <td class="px-6 py-3">{{-- {{ $salary->allowances }} --}}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">
                        <i class="fas fa-minus-circle mr-2"></i>Deductions
                    </th>
                    <td class="px-6 py-3">{{-- {{ $salary->deductions }} --}}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">
                        <i class="fas fa-wallet mr-2"></i>Net Salary
                    </th>
                    <td class="px-6 py-3">{{-- {{ $salary->net_salary }} --}}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">
                        <i class="fas fa-flag mr-2"></i>Status
                    </th>
                    <td class="px-6 py-3 capitalize">{{-- {{ $salary->status }} --}}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">
                        <i class="fas fa-check-circle mr-2"></i>Paid At
                    </th>
                    <td class="px-6 py-3">{{-- {{ $salary->paid_at }} --}}</td>
                </tr>
                <tr>
                    <th class="px-6 py-3 font-medium bg-gray-50">
                        <i class="fas fa-clock mr-2"></i>Created At
                    </th>
                    <td class="px-6 py-3">{{-- {{ $salary->created_at }} --}}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Actions -->
    <div class="mt-6 flex justify-end gap-3">
        <a href="{{ route($user->role->name . '.salaries.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-full hover:bg-gray-200">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <a href="{{ route($user->role->name . '.salaries.edit', 1) }}"
           class="inline-flex items-center gap-2 px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-full hover:bg-blue-700">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>
@endsection
