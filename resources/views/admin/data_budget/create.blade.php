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

    <form method="POST" action="" class="space-y-6">
        @csrf

        <div class="grid grid-cols-2 gap-6">

            <div>
                <label for="products_id" class="block text-gray-700 font-semibold mb-1">Product ID (opsional)</label>
                <input type="number" name="products_id" id="products_id" value=""
                    placeholder="Masukkan ID produk (jika ada)"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
            </div>
        </div>

        <div>
            <label for="amount" class="block text-gray-700 font-semibold mb-1">Jumlah Anggaran (Rp)</label>
            <input type="number" name="amount" id="amount" value="" min="0" step="0.01"
                placeholder="Contoh: 10000000"
                class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
        </div>

        <div>
            <label for="period" class="block text-gray-700 font-semibold mb-1">Periode</label>
            <input type="date" name="period" id="period" value=""
                class="w-full rounded-lg border border-gray-300 px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-gray-900 transition" />
        </div>

        <div class="flex justify-end space-x-4">
            <button type="reset"
                class="px-6 py-3 rounded-full border border-gray-900 text-gray-900 font-semibold hover:bg-gray-100 transition">
                Batal
            </button>
            <button type="submit"
                class="bg-gray-900 text-white px-8 py-3 rounded-full font-semibold hover:bg-gray-700 transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
