@extends('layouts.app')

@section('title', 'Budgets')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Budgets</h1>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Nama Anggaran</th>
                    <th class="px-4 py-2 text-left">Jumlah</th>
                    <th class="px-4 py-2 text-left">Periode</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Contoh data statis --}}
                <tr>
                    <td class="border-t px-4 py-2">1</td>
                    <td class="border-t px-4 py-2">Operasional Bulanan</td>
                    <td class="border-t px-4 py-2">Rp 5.000.000</td>
                    <td class="border-t px-4 py-2">Jan 2025</td>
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
