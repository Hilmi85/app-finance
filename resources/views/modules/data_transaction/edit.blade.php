@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-20">

    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.transactions.index') }}" class="hover:underline hover:text-gray-700"> Transaction</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Edit </span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-3">
        Edit Transaksi
    </h2>

    <!-- Notifikasi Error -->
    @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
        <form action="{{ route($user->role->name . '.transactions.update', $transaction->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Partner -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Partner <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-user"></i>
                    </span>
                    <select name="partner_id"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">-- Pilih Partner --</option>
                        @foreach($partners as $partner)
                            <option value="{{ $partner->id }}" {{ old('partner_id', $transaction->partner_id) == $partner->id ? 'selected' : '' }}>
                                {{ $partner->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Amount -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount (Rp) <span class="text-red-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-money-bill-wave"></i>
                    </span>
                    <input type="number" name="amount" value="{{ old('amount', $transaction->amount) }}"
                        placeholder="Contoh: 1500000"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
            </div>

            <!-- Grid: Type + Status -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                    <select name="type"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="income" {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>Income</option>
                        <option value="expense" {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm bg-white focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">-- Pilih Status --</option>
                        <option value="paid" {{ old('status', $transaction->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ old('status', $transaction->status) == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="pending" {{ old('status', $transaction->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
            </div>

            <!-- Payment Method -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-credit-card"></i>
                    </span>
                    <input type="text" name="payment_method" value="{{ old('payment_method', $transaction->payment_method) }}"
                        placeholder="Transfer Bank"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
            </div>

            <!-- Journal -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ID Journal / Referensi</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                        <i class="fas fa-file-alt"></i>
                    </span>
                    <select name="journal_id"
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">-- Tidak Ada --</option>
                        @foreach($journals as $journal)
                            <option value="{{ $journal->id }}" {{ old('journal_id', $transaction->journal_id) == $journal->id ? 'selected' : '' }}>
                                {{ $journal->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Grid: Start + End Date -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" name="start_date"
                        value="{{ old('start_date', \Carbon\Carbon::parse($transaction->start_date)->format('Y-m-d')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" name="end_date"
                        value="{{ old('end_date', \Carbon\Carbon::parse($transaction->end_date)->format('Y-m-d')) }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
            </div>

            <!-- Buttons -->
            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route($user->role->name . '.transactions.index') }}"
                    class="inline-flex items-center px-6 py-3 bg-gray-100 text-gray-700 font-semibold rounded-full hover:bg-gray-200 border border-gray-300 shadow-sm transition">
                    <i class="fas fa-times mr-2"></i> Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-full hover:bg-blue-700 shadow transition">
                    <i class="fas fa-save mr-2"></i> Update Transaksi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
