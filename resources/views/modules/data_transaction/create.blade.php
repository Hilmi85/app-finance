@extends('layouts.app')
@php
    $user = Auth::user();
    // $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20">

    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.transactions.index') }}" class="hover:underline hover:text-gray-700"> Transaction</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Add </span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-3">
        Tambah Transaksi
    </h2>

    <!-- Form Card -->
    <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
        <form action="{{ route($user->role->name . '.transactions.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Partner -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Partner <span class="text-red-500">*</span></label>
                <select name="partner_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">-- Pilih Partner --</option>
                    @foreach ($partners as $partner)
                        <option value="{{ $partner->id }}">{{ $partner->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Amount -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="amount" required placeholder="Contoh: 1500000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" />
            </div>

            <!-- Grid: Type + Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">-- Pilih Status --</option>
                        <option value="paid">Paid</option>
                        <option value="unpaid">Unpaid</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
            </div>

            <!-- Payment Method -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method</label>
                <input type="text" name="payment_method" placeholder="Contoh: Transfer Bank"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" required />
            </div>

            {{-- <!-- Grid: Akun Debit dan Kredit -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Debit Account -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method <span class="text-red-500">*</span></label>
                    <select name="debit_account_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">-- Payment Method --</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->code }} - {{ $account->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Credit Account -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Akun Kredit <span class="text-red-500">*</span></label>
                    <select name="credit_account_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">-- Pilih Akun Kredit --</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->code }} - {{ $account->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div> --}}

            <!-- Buttons -->
            <div class="flex justify-end gap-4">
                <a href="{{ route($user->role->name . '.transactions.index') }}"
                class="inline-flex items-center px-6 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold hover:bg-gray-100 transition">
                    <i class="fas fa-arrow-left mr-2"></i>Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center bg-gray-900 text-white px-8 py-3 rounded-full font-semibold hover:bg-gray-700 transition">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
