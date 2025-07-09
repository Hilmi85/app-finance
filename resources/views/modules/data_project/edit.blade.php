@extends('layouts.app')
@php
    $user = Auth::user();
@endphp

@section('content')
    <div class="container mx-auto px-4 sm:px-6 py-12 max-w-4xl">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-8" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] space-x-1 select-none">
                <span>Admin | <a href="{{ route($user->role->name . '.projects.index') }}" class="hover:underline hover:text-gray-700">Projects</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
                <span class="text-[#3B82F6] font-semibold">Edit</span>
            </div>
        </nav>

        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li><i class="fas fa-exclamation-circle mr-1"></i>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form -->
        <div class="bg-white shadow-xl rounded-xl ring-1 ring-gray-200 p-8 space-y-6">
            <h2 class="text-2xl font-semibold text-slate-800 mb-10">Edit Project</h2>
            <form action="{{ route($user->role->name . '.projects.update', $project->id) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- Nama & Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Project
                        </label>
                        <input type="text" name="name" id="name"
                            value="{{ old('name', $project->name) }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 shadow-sm focus:ring-gray-900 focus:border-gray-900 transition" />
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                            Status
                        </label>
                        <select name="status" id="status" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 shadow-sm focus:ring-gray-900 focus:border-gray-900 transition">
                            <option value="">-- Pilih Status --</option>
                            <option value="ongoing" {{ old('status', $project->status) === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="completed" {{ old('status', $project->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="pending" {{ old('status', $project->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="cancelled" {{ old('status', $project->status) === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>

                <!-- Tanggal Mulai & Selesai -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Mulai
                        </label>
                        <input type="date" name="start_date" id="start_date"
                            value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 shadow-sm focus:ring-gray-900 focus:border-gray-900 transition" />
                    </div>

                    <div>
                        <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Selesai
                        </label>
                        <input type="date" name="end_date" id="end_date"
                            value="{{ old('end_date', optional($project->end_date)->format('Y-m-d')) }}" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 shadow-sm focus:ring-gray-900 focus:border-gray-900 transition" />
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi
                    </label>
                    <textarea name="description" id="description" rows="6"
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 shadow-sm focus:ring-gray-900 focus:border-gray-900 transition">
                        {{ old('description', $project->description) }}
                    </textarea>
                </div>

                <!-- CKEditor -->
                <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
                <script>
                    CKEDITOR.replace('description', {
                        filebrowserUploadUrl: "{{ route($user->role->name . '.projects.upload', ['_token' => csrf_token() ]) }}",
                        filebrowserUploadMethod: 'form'
                    });
                </script>

                <!-- Buttons -->
                <div class="flex justify-end">
                    <div class="flex flex-row gap-2 sm:gap-3">
                        <a href="{{ route($user->role->name . '.projects.index') }}"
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
