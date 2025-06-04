@extends('layouts.app')

@section('title', 'Roles')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Roles</h1>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Nama Role</th>
                    <th class="px-4 py-2 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Contoh data statis --}}
                <tr>
                    <td class="border-t px-4 py-2">1</td>
                    <td class="border-t px-4 py-2">Administrator</td>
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
