@extends('layouts.app')

@php
    $user = Auth::user();
@endphp

@section('content')
<div class="container mx-auto px-6 py-10 max-w-4xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span>Admin | <a href="{{ route($user->role->name . '.payables.index') }}" class="hover:underline hover:text-gray-700">Payables</a></span>
            <span class="text-[#3B82F6]">›</span>
            <span class="text-[#3B82F6] font-semibold">Edit</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Payable</h2>

    <!-- Form -->
    <form action="{{ route($user->role->name . '.payables.update', $payable->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Partner -->
        <div>
            <label for="partner_id" class="block text-sm font-medium text-gray-700">Vendor</label>
            <select name="partner_id" id="partner_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                @foreach($vendors as $vendor)
                    <option value="{{ $vendor->id }}" {{ $payable->partner_id == $vendor->id ? 'selected' : '' }}>
                        {{ $vendor->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Invoice Number -->
        <div>
            <label for="invoice_number" class="block text-sm font-medium text-gray-700">Invoice Number</label>
            <input type="text" name="invoice_number" id="invoice_number" value="{{ old('invoice_number', $payable->invoice_number) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <!-- Amount -->
        <div>
            <label for="amount" class="block text-sm font-medium text-gray-700">Amount</label>
            <input type="number" name="amount" id="amount" value="{{ old('amount', $payable->amount) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <!-- Due Date -->
        <div>
            <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
            <input type="datetime-local" name="due_date" id="due_date" value="{{ old('due_date', \Carbon\Carbon::parse($payable->due_date)->format('Y-m-d\TH:i')) }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <!-- Status -->
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select name="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                <option value="unpaid" {{ $payable->status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                <option value="paid" {{ $payable->status === 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route($user->role->name . '.payables.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-600 rounded hover:bg-gray-100">Cancel</a>
            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Update</button>
        </div>
    </form>
</div>
@endsection
