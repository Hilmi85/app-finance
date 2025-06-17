@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="container mx-auto mt-10 px-4">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Vendors</span>
        </div>
    </nav>

    <!-- Title -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-slate-800">Vendors</h2>
        <a href="{{ route($user->role->name . '.vendors.create') }}" class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
            Add Vendor
        </a>
    </div>

    <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
        <!-- Entries per page -->
        <div>
            <select class="border border-gray-300 rounded-md px-2 py-1 text-sm">
                <option>10</option>
                <option>25</option>
                <option>50</option>
                <option>100</option>
            </select>
            <span class="text-sm text-gray-600">entries per page</span>
        </div>

        <!-- Search -->
        <div>
            <input type="text" placeholder="Search..." class="border border-gray-300 rounded-md px-3 py-2 text-sm" />
        </div>
    </div>

    <!-- Table Wrapper -->
    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm text-left text-gray-600 divide-y divide-gray-200">
            <thead class="bg-gray-100 text-xs font-semibold uppercase text-gray-500">
                <tr>
                    <th class="px-6 py-4">Nama Vendor</th>
                    <th class="px-6 py-4">Tipe</th>
                    <th class="px-6 py-4">Kontak</th>
                    <th class="px-6 py-4">Email</th>
                    <th class="px-6 py-4">No. HP</th>
                    <th class="px-6 py-4">Alamat</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse ($vendors as $vendor)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $vendor->name }}</td>
                        <td class="px-6 py-4 text-blue-700 font-medium whitespace-nowrap capitalize">{{ $vendor->type }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $vendor->contact_person ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $vendor->email ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $vendor->phone ?? '-' }}</td>
                        <td class="px-6 py-4 max-w-sm truncate" title="{{ $vendor->address }}">{{ $vendor->address ?? '-' }}</td>
                        <td class="px-6 py-4 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center space-x-3">
                                <!-- Edit -->
                                <a href="{{ route($user->role->name . '.vendors.edit', $vendor->id) }}" title="Edit" class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route($user->role->name . '.vendors.destroy', $vendor->id) }}" method="POST" onsubmit="return confirm('Hapus vendor ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">Tidak ada data vendor.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
    <!-- Pagination (Static Example) -->
    <div class="flex flex-col md:flex-row justify-between items-center mt-6 text-sm text-gray-500">
        <!-- Info jumlah data -->
        <div class="mb-2 md:mb-0">
            Showing 1 to 10 of 100 results
        </div>

        <!-- Tombol halaman -->
        <div class="inline-flex overflow-hidden rounded-md shadow-sm bg-gray-800 text-sm">
            <!-- Tombol sebelumnya -->
            <span class="px-3 py-2 text-gray-500 cursor-not-allowed select-none">&laquo;</span>

            <!-- Tombol nomor halaman -->
            <a href="#" class="px-3 py-2 bg-gray-700 text-white font-medium">1</a>
            <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">2</a>
            <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">3</a>
            <span class="px-3 py-2 text-gray-500">...</span>
            <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">10</a>

            <!-- Tombol selanjutnya -->
            <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">&raquo;</a>
        </div>
    </div>
</div>
@endsection
