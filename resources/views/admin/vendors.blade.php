@extends('layouts.app')

@section('title', 'Vendors / Clients')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Vendors / Clients</h1>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Nama Vendor</th>
                    <th class="px-4 py-2 text-left">Kategori</th>
                    <th class="px-4 py-2 text-left">Kontak</th>
                    <th class="px-4 py-2 text-left">Status</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Contoh baris statis --}}
                <tr>
                    <td class="border-t px-4 py-2">1</td>
                    <td class="border-t px-4 py-2">CV Karya Mandiri</td>
                    <td class="border-t px-4 py-2">Vendor</td>
                    <td class="border-t px-4 py-2">0821-1234-5678</td>
                    <td class="border-t px-4 py-2">
                        <span class="text-green-600 font-semibold">Aktif</span>
                    </td>
                    <td class="border-t px-4 py-2">
                        <a href="#" class="text-blue-500 hover:underline">Edit</a>
                        <a href="#" class="text-red-500 hover:underline ml-2">Hapus</a>
                    </td>
                </tr>
                <tr>
                    <td class="border-t px-4 py-2">2</td>
                    <td class="border-t px-4 py-2">PT Solusi Digital</td>
                    <td class="border-t px-4 py-2">Client</td>
                    <td class="border-t px-4 py-2">0812-8765-4321</td>
                    <td class="border-t px-4 py-2">
                        <span class="text-yellow-600 font-semibold">Pending</span>
                    </td>
                    <td class="border-t px-4 py-2">
                        <a href="#" class="text-blue-500 hover:underline">Edit</a>
                        <a href="#" class="text-red-500 hover:underline ml-2">Hapus</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
