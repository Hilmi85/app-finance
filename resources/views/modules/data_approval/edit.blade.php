{{-- resources/views/admin/data_approval/edit.blade.php --}}
@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
    <div class="container mx-auto px-6 py-12 max-w-3xl">
        <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
                <span> Admin | <a href="{{ route($user->role->name .'.approvals.index') }}" class="hover:underline hover:text-gray-700"> Approvals</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
                <span class="text-[#3B82F6] font-semibold"> Edit </span>
            </div>
        </nav>


        <div class="bg-white shadow rounded-lg p-6 space-y-6 border border-gray-200">
            <h2 class="text-lg font-semibold mb-6 text-slate-800">Edit Approval Budget</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Budget</label>
                <p class="text-gray-900">{{ $budget->title }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                <p class="text-gray-900">Rp {{ number_format($budget->amount, 0, ',', '.') }}</p>
            </div>

            <form method="POST" action="{{ route($user->role->name . '.approvals.update', $budget->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status Persetujuan</label>
                    <select name="status" id="status" required
                        class="w-full rounded-md border border-gray-300 px-4 py-2 shadow-sm focus:ring-2 focus:ring-gray-800">
                        <option value="">-- Pilih --</option>
                        <option value="approved" {{ $budget->status == 'approved' ? 'selected' : '' }}>✅ Disetujui</option>
                        <option value="rejected" {{ $budget->status == 'rejected' ? 'selected' : '' }}>❌ Ditolak</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label for="approve_by" class="block text-sm font-medium text-gray-700 mb-1">Tertanda Oleh</label>
                    <input type="text" name="approve_by" id="approve_by"
                        class="w-full rounded-md border border-gray-300 px-4 py-2 shadow-sm focus:ring-2 focus:ring-gray-800"
                        value="{{ old('approve_by', $budget->approve_by) }}" required />
                </div>

                <div class="flex justify-end">
                    <div class="flex flex-row gap-2 sm:gap-3">
                        <a href="{{ route($user->role->name . '.approvals.index') }}"
                        class="inline-flex items-center justify-center px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full border border-gray-900 text-gray-900 text-xs sm:text-sm font-semibold hover:bg-gray-100 transition">
                            <i class="fas fa-arrow-left mr-1"></i>Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center bg-gray-900 text-white px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full font-semibold text-xs sm:text-sm hover:bg-gray-700 transition">
                            <i class="fas fa-save mr-1"></i>Simpan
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
