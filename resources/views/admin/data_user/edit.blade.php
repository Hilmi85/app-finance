@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-6">Edit User</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Nama</label>
            <input 
                type="text" 
                name="name" 
                class="w-full border rounded px-3 py-2 text-sm" 
                value="{{ old('name', $user->name) }}"
            >
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Email</label>
            <input 
                type="email" 
                name="email" 
                class="w-full border rounded px-3 py-2 text-sm" 
                value="{{ old('email', $user->email) }}"
            >
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Peran</label>
            <select name="role_id" class="w-full border rounded px-3 py-2 text-sm">
                <option value="">-- Pilih Peran --</option>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            @error('role_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4 flex items-start gap-2">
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

        <div class="mb-4">
            <label class="inline-flex items-center">
                <input type="checkbox" name="is_active" value="1" 
                    {{ old('is_active', isset($user) ? $user->is_active : true) ? 'checked' : '' }} 
                    class="form-checkbox">
                <span class="ml-2">User Active</span>
            </label>
        </div>

        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('users.index') }}" class="text-sm text-gray-500 hover:underline">
                ← Kembali
            </a>
            <button type="submit" class="bg-black text-white px-4 py-2 text-sm rounded hover:bg-white hover:text-black shadow">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
