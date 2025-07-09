@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('title', 'Edit User')

@section('content')
    <div class="max-w-3xl mx-auto mt-10 mb-20">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
                <span> Admin | <a href="{{ route($user->role->name . '.users.index') }}" class="hover:underline hover:text-gray-700"> User</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
                <span class="text-[#3B82F6] font-semibold"> Edit </span>
            </div>
        </nav>
        <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 relative overflow-hidden">
            <h2 class="text-xl font-bold text-[#1E293B] tracking-tight"> Edit User</h2>
            {{-- <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-[#1E293B] tracking-tight"> Edit User</h2>
                <a href="{{ route($user->role->name . '.users.index') }}" class="text-sm text-gray-500 hover:text-black transition">
                    ← Kembali
                </a>
            </div> --}}

            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route($user->role->name . '.users.update', $user->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Nama</label>
                    <input
                        type="text"
                        name="name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-300"
                        value="{{ old('name', $user->name) }}"
                    >
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-300"
                        value="{{ old('email', $user->email) }}"
                    >
                    @error('email')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">Peran</label>
                    <select name="role_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-300">
                        <option value="">-- Pilih Peran --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-start gap-2">
                    <input
                        type="checkbox"
                        name="reset_password"
                        id="reset_password"
                        class="mt-1"
                    >
                    <label for="reset_password" class="text-sm text-gray-700">
                        Reset password ke default <strong>12345678</strong>
                    </label>
                </div>

                <div>
                    <label class="inline-flex items-center text-sm text-gray-700">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                            class="form-checkbox"
                        >
                        <span class="ml-2">User Active</span>
                    </label>
                </div>

                <div class="flex justify-end gap-4 pt-4">
                    <div class="flex justify-end">
                    <div class="flex flex-row gap-2 sm:gap-3">
                        <a href="{{ route($user->role->name . '.users.index') }}"
                        class="inline-flex items-center justify-center px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full border border-gray-900 text-gray-900 text-xs sm:text-sm font-semibold hover:bg-gray-100 transition">
                            <i class="fas fa-arrow-left mr-1"></i>Batal
                        </a>
                        <button type="submit"
                                class="inline-flex items-center justify-center bg-gray-900 text-white px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full font-semibold text-xs sm:text-sm hover:bg-gray-700 transition">
                            <i class="fas fa-save mr-1"></i>Simpan
                        </button>
                    </div>
                </div>
                </div>
            </form>
            <img
                src="https://img.freepik.com/free-vector/credit-card-concept-illustration_114360-2006.jpg?w=740&t=st=1717560400~exp=1717561000~hmac=fcc215e0a8d07a18cd3ae74c1b29149eb6cf6e0e4c82f347ee16bead378db0e8"
                alt="Decoration"
                class="absolute -bottom-2 -right-4 w-40 h-auto opacity-10 pointer-events-none select-none"
            />
        </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
