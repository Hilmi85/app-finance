@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-6 py-12 max-w-3xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span>
                Admin |
                <a href="{{ route($user->role->name . '.budgets.index') }}" class="hover:underline hover:text-gray-700">
                    Budgets
                </a>
            </span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Edit</span>
        </div>
        <h2 class="text-2xl font-semibold text-slate-800 mb-5">Edit Data</h2>
    </nav>

    @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li><i class="fas fa-exclamation-circle mr-1"></i>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="project_name" class="block text-gray-700 font-semibold mb-1">
                    <i class="fas fa-project-diagram mr-1 text-gray-500"></i>Project
                </label>
                <input name="project_name" id="project_name"
                    value="{{ old('project_name', $budget->project->name ?? '') }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />

                <datalist id="projectList">
                    @foreach ($projects as $project)
                        <option value="{{ $project->name }}">
                    @endforeach
                </datalist>
            </div>

            <div>
                <label for="title" class="block text-gray-700 font-semibold mb-1">
                    <i class="fas fa-heading mr-1 text-gray-500"></i>Judul
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $budget->title) }}" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="amount" class="block text-gray-700 font-semibold mb-1">
                    <i class="fas fa-money-bill-wave mr-1 text-gray-500"></i>Jumlah (Rp)
                </label>
                <input type="number" name="amount" id="amount" value="{{ old('amount', $budget->amount) }}" required min="0"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>

            <div>
                <label for="status" class="block text-gray-700 font-semibold mb-1">
                    <i class="fas fa-toggle-on mr-1 text-gray-500"></i>Status
                </label>
                <select name="status" id="status"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm text-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition">
                    <option value="pending" {{ $budget->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ $budget->status == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ $budget->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="created_by" class="block text-gray-700 font-semibold mb-1">
                    <i class="fas fa-user-edit mr-1 text-gray-500"></i>Dibuat Oleh
                </label>
                <input type="text" name="created_by" id="created_by" value="{{ old('created_by', $budget->created_by) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>

            <div>
                <label for="approve_by" class="block text-gray-700 font-semibold mb-1">
                    <i class="fas fa-user-check mr-1 text-gray-500"></i>Disetujui Oleh
                </label>
                <input type="text" name="approve_by" id="approve_by" value="{{ old('approve_by', $budget->approve_by) }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition" />
            </div>
        </div>

        <div>
            <label for="description" class="block text-gray-700 font-semibold mb-1">
                <i class="fas fa-align-left mr-1 text-gray-500"></i>Deskripsi
            </label>
            <textarea name="description" id="description" rows="6"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 transition">{{ old('description', $budget->description) }}</textarea>
        </div>

        <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
        <script>
            CKEDITOR.replace('description');
        </script>

        <div class="flex justify-end space-x-4 pt-4">
            <button type="reset"
                class="flex items-center gap-2 px-6 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold hover:bg-gray-100 transition">
                <i class="fas fa-times-circle"></i>Batal
            </button>
            <button type="submit"
                class="flex items-center gap-2 bg-gray-900 text-white px-8 py-3 rounded-full font-semibold hover:bg-gray-700 transition">
                <i class="fas fa-save"></i>Update
            </button>
        </div>
    </form>
</div>
@endsection
