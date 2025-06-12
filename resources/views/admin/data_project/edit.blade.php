@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12 max-w-3xl">

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Nama & Status --}}
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-1">Nama Project</label>
                <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
            </div>

            <div>
                <label for="status" class="block text-gray-700 font-semibold mb-1">Status</label>
                <select name="status" id="status" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition">
                    <option value="">-- Pilih Status --</option>
                    <option value="pending" {{ old('status', $project->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="ongoing" {{ old('status', $project->status) == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="completed" {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ old('status', $project->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
        </div>

        {{-- Tanggal Mulai & Selesai --}}
        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="start_date" class="block text-gray-700 font-semibold mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date"
                    value="{{ old('start_date', $project->start_date ? $project->start_date->format('Y-m-d') : '') }}"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
            </div>

            <div>
                <label for="end_date" class="block text-gray-700 font-semibold mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date"
                    value="{{ old('end_date', $project->end_date ? $project->end_date->format('Y-m-d') : '') }}"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
            </div>
        </div>

        {{-- Deskripsi --}}
        <div>
            <label for="description" class="block text-gray-700 font-semibold mb-1">Deskripsi</label>
            <textarea name="description" id="description" rows="6"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition">{{ old('description', $project->description ?? '') }}</textarea>
        </div>

        {{-- CKEditor --}}
        <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
        <script>
            CKEDITOR.replace('description', {
                filebrowserUploadUrl: "{{ route('projects.upload', ['_token' => csrf_token() ]) }}",
                filebrowserUploadMethod: 'form'
            });
        </script>

        {{-- Tombol --}}
        <div class="flex justify-end space-x-4">
            <a href="{{ route('projects.index') }}"
                class="px-6 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold hover:bg-gray-100 transition">
                Batal
            </a>
            <button type="submit"
                class="bg-gray-900 text-white px-8 py-3 rounded-full font-semibold hover:bg-gray-700 transition">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
