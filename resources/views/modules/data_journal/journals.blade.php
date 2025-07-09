@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 mb-20">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <div class="flex flex-wrap justify-end items-center text-xs text-slate-400 space-x-1 select-none">
            <span>Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-slate-600">Dashboard</a></span>
            <i class="fas fa-chevron-right text-blue-500"></i>
            <span class="text-blue-600 font-semibold"> Journal</span>
        </div>
    </nav>

    <!-- Title -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-4 mb-4">
        <h2 class="text-base sm:text-lg font-semibold text-slate-800">Data Journal</h2>
        <a href="{{ route($user->role->name . '.journals.create') }}"
        class="inline-flex items-center px-3 sm:px-4 py-1.5 sm:py-2.5 bg-gray-900 text-white text-[10px] sm:text-sm font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
            <i class="ti ti-plus"></i> Tambah Data
        </a>
    </div>

    <!-- Filter dan Search -->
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

    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full w-full text-xs sm:text-sm text-left">
            <thead class="bg-slate-50 text-[10px] sm:text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3">Reference</th>
                    <th class="px-4 py-3">Product</th>
                    <th class="px-4 py-3">Created By</th>
                    <th class="px-4 py-3">Approved By</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">===</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($journals as $journal)
                    <tr>
                        <td class="px-4 py-3">{{ $journal->date }}</td>
                        <td class="px-4 py-3">{{ Str::limit($journal->description, 40) }}</td>
                        <td class="px-4 py-3">{{ $journal->reference ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $journal->product_id ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $journal->created_by ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $journal->approved_by ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 text-xs rounded-full bg-gray-100">
                                {{ ucfirst($journal->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $journal->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap space-x-3">
                            <a href="{{ route($user->role->name . '.journals.show', $journal->id) }}" class="text-slate-600 hover:text-slate-900 transition">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route($user->role->name . '.journals.edit', $journal->id) }}" class="text-slate-600 hover:text-slate-900 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route($user->role->name . '.journals.destroy', $journal->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jurnal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition focus:outline-none">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-gray-400 py-4">Tidak ada data jurnal.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Static Pagination Example -->
    <div class="flex flex-col md:flex-row justify-between items-center mt-6 text-[10px] sm:text-sm text-gray-500">
        <div class="mb-2 md:mb-0">Showing 1 to 10 of 100 results</div>

        <div class="inline-flex overflow-hidden rounded-md shadow-sm bg-gray-800">
            <!-- Tombol sebelumnya -->
            <span class="px-2 py-1 sm:px-3 sm:py-2 text-gray-500 cursor-not-allowed select-none">&laquo;</span>

            <!-- Tombol nomor halaman -->
            <a href="#" class="px-2 py-1 sm:px-3 sm:py-2 bg-gray-700 text-white font-medium">1</a>
            <a href="#" class="px-2 py-1 sm:px-3 sm:py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">2</a>
            <a href="#" class="px-2 py-1 sm:px-3 sm:py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">3</a>
            <span class="px-2 py-1 sm:px-3 sm:py-2 text-gray-500">...</span>
            <a href="#" class="px-2 py-1 sm:px-3 sm:py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">10</a>

            <!-- Tombol selanjutnya -->
            <a href="#" class="px-2 py-1 sm:px-3 sm:py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">&raquo;</a>
        </div>
    </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>

@endsection
