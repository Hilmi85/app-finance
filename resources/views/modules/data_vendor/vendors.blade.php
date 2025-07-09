@extends('layouts.app')

@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp

@section('content')
    <div class="container mx-auto mt-10 px-4 py-10 mb-20">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin |
                <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a>
            </span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Vendors</span>
        </div>
    </nav>

    <!-- Title & Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-4 mb-4">
        <h2 class="text-base sm:text-lg font-semibold text-slate-800">Data Vendor</h2>
        <a href="{{ route($user->role->name . '.vendors.create') }}"
        class="inline-flex items-center px-3 sm:px-4 py-1.5 sm:py-2.5 bg-gray-900 text-white text-[10px] sm:text-sm font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
            <i class="ti ti-plus"></i> Tambah Data
        </a>
    </div>

    <!-- Filter/Search -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2 sm:gap-4 text-xs sm:text-sm">
        <div class="flex items-center gap-2">
            <select class="border border-gray-300 rounded-md px-2 py-1">
                <option>10</option>
                <option>25</option>
                <option>50</option>
                <option>100</option>
            </select>
            <span class="text-gray-600">entries per page</span>
        </div>

        <div>
            <input type="text" placeholder="Search..."
                class="w-full sm:w-auto border border-gray-300 rounded-md px-2 py-1" />
        </div>
    </div>

    <!-- Table Scroll Wrapper -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full w-full text-xs sm:text-sm text-left">
            <thead class="bg-slate-50 text-[10px] sm:text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3 whitespace-nowrap">#</th>
                    <th class="px-4 py-3 whitespace-nowrap">Name Vendor</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Contact</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">No.</th>
                    <th class="px-4 py-3">Address</th>
                    <th class="px-4 py-3 text-center">===</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse ($vendors as $vendor)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ $vendor->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">{{ $vendor->name }}</td>
                        <td class="px-4 py-3 text-blue-700 font-medium whitespace-nowrap capitalize">{{ $vendor->type }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $vendor->contact_person ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $vendor->email ?? '-' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $vendor->phone ?? '-' }}</td>
                        <td class="px-4 py-3 max-w-sm truncate" title="{{ $vendor->address }}">{{ $vendor->address ?? '-' }}</td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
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

    <!-- Pagination -->
    <div class="flex flex-col md:flex-row justify-between items-center mt-6 text-sm text-gray-500">
        <div class="mb-2 md:mb-0">Showing 1 to 10 of 100 results</div>
        <div class="inline-flex overflow-hidden rounded-md shadow-sm bg-gray-800 text-sm">
            <span class="px-3 py-2 text-gray-500 cursor-not-allowed select-none">&laquo;</span>
            <a href="#" class="px-3 py-2 bg-gray-700 text-white font-medium">1</a>
            <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">2</a>
            <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">3</a>
            <span class="px-3 py-2 text-gray-500">...</span>
            <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">10</a>
            <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">&raquo;</a>
        </div>
    </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>

@endsection
