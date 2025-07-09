@extends('layouts.app')

@php
    $user = Auth::user();
@endphp

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
                <span> Admin | <a href="{{ route($user->role->name . '.payables.index') }}" class="hover:underline hover:text-gray-700"> Billing</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
                <span class="text-[#3B82F6] font-semibold"> Edit </span>
            </div>
        </nav>

        <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">Edit Payable</h2>
            <form action="{{ route($user->role->name . '.payables.update', $payable->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Vendor -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Vendor <span class="text-red-500">*</span></label>
                    <select name="partner_id"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->id }}" {{ $payable->partner_id == $vendor->id ? 'selected' : '' }}>
                                {{ $vendor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Invoice Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Invoice Number</label>
                    <input type="text" name="invoice_number" value="{{ old('invoice_number', $payable->invoice_number) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" required>
                </div>

                <!-- Amount -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Amount (Rp)</label>
                    <input type="number" name="amount" value="{{ old('amount', $payable->amount) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" required>
                </div>

                <!-- Due Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                    <input type="datetime-local" name="due_date" value="{{ old('due_date', \Carbon\Carbon::parse($payable->due_date)->format('Y-m-d\TH:i')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" required>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="unpaid" {{ $payable->status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="paid" {{ $payable->status === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end">
                    <div class="flex flex-row gap-2 sm:gap-3">
                        <a href="{{ route($user->role->name . '.payables.index') }}"
                            class="inline-flex items-center justify-center px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full border border-gray-900 text-gray-900 text-xs sm:text-sm font-semibold hover:bg-gray-100 transition">
                            <i class="fas fa-arrow-left mr-1"></i>Cancel
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center bg-gray-900 text-white px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full font-semibold text-xs sm:text-sm hover:bg-gray-700 transition">
                            <i class="fas fa-save mr-1"></i>Update
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
