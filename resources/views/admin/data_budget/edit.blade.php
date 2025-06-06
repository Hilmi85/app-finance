@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12 max-w-3xl">
    @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="" method="POST" class="space-y-6">
        @csrf
        {{-- @method('PUT') --}}

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-1">Nama Produk</label>
                <input type="text" name="name" id="name" value="" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
            </div>
            <div>
                <label for="budget" class="block text-gray-700 font-semibold mb-1">Budget (Rp)</label>
                <input type="number" name="budget" id="budget" value="" required min="0"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label for="start_date" class="block text-gray-700 font-semibold mb-1">Tanggal Mulai</label>
                <input type="date" name="start_date" id="start_date" value="" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
            </div>
            <div>
                <label for="end_date" class="block text-gray-700 font-semibold mb-1">Tanggal Selesai</label>
                <input type="date" name="end_date" id="end_date" value="" required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
            </div>
        </div>

        <div>
            <label for="description" class="block text-gray-700 font-semibold mb-1">Deskripsi</label>
            <textarea name="description" id="description" rows="6"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        <script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
        <script>
            CKEDITOR.replace('description');
        </script>

        <div class="flex justify-end space-x-4">
            <button type="reset"
                class="px-6 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold hover:bg-gray-100 transition">
                Batal
            </button>
            <button type="submit"
                class="bg-gray-900 text-white px-8 py-3 rounded-full font-semibold hover:bg-gray-700 transition">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
