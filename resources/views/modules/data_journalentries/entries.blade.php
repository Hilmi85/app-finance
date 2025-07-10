@extends('layouts.app')

@php
    $user = Auth::user();
    $dashboardRoute = $user?->role?->name ? route($user->role->name . '.dashboard') : '#';
@endphp

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 mb-20">
    
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <div class="flex flex-wrap justify-end items-center text-xs text-slate-400 space-x-1 select-none">
            <span>Admin | <a href="{{ $dashboardRoute }}" class="hover:underline hover:text-slate-600">Dashboard</a></span>
            <i class="fas fa-chevron-right text-blue-500"></i>
            <span class="text-blue-600 font-semibold">Entries</span>
        </div>
    </nav>

    <!-- Title & Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-4 mb-4">
        <h2 class="text-base sm:text-lg font-semibold text-slate-800">Data Entri Journal</h2>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route($user->role->name . '.entries.create') }}"
               class="inline-flex items-center px-3 sm:px-4 py-1.5 sm:py-2.5 bg-gray-900 text-white text-[10px] sm:text-sm font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
                <i class="ti ti-plus mr-1"></i> Tambah Data
            </a>
            <a href="{{ route($user->role->name . '.entries.export') }}"
               class="px-3 py-1.5 bg-green-600 text-white rounded hover:bg-green-500 text-xs sm:text-sm">
                <i class="fas fa-file-excel mr-1"></i> Export Excel
            </a>
        </div>
    </div>

    <!-- Filter & Search -->
    <form method="GET" class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2 sm:gap-4 text-xs sm:text-sm">
        <div class="flex items-center gap-2">
            <select name="per_page" onchange="this.form.submit()" class="border border-gray-300 rounded-md px-2 py-1">
                @foreach([10, 25, 50, 100] as $size)
                    <option value="{{ $size }}" {{ request('per_page') == $size ? 'selected' : '' }}>{{ $size }}</option>
                @endforeach
            </select>
            <span class="text-gray-600">entries per page</span>
        </div>

        <div class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                   class="w-full sm:w-auto border border-gray-300 rounded-md px-2 py-1" />
            <button type="submit"
                    class="px-2 py-1 bg-gray-800 text-white rounded text-xs sm:text-sm hover:bg-gray-700">
                Cari
            </button>
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full w-full text-xs sm:text-sm text-left">
            <thead class="bg-slate-50 text-[10px] sm:text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Journal ID</th>
                    <th class="px-4 py-3">Account ID</th>
                    <th class="px-4 py-3">Description</th>
                    <th class="px-4 py-3">Debit</th>
                    <th class="px-4 py-3">Credit</th>
                    <th class="px-4 py-3">Created At</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($entries as $entry)
                    <tr>
                        <td class="px-4 py-2">{{ $entry->id }}</td>
                        <td class="px-4 py-2">{{ $entry->journal_id }}</td>
                        <td class="px-4 py-2">{{ $entry->account_id }}</td>
                        <td class="px-4 py-2">{{ Str::limit($entry->description, 40) }}</td>
                        <td class="px-4 py-2">{{ number_format($entry->debit, 2) }}</td>
                        <td class="px-4 py-2">{{ number_format($entry->credit, 2) }}</td>
                        <td class="px-4 py-2">{{ $entry->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-2 whitespace-nowrap text-center space-x-3">
                            <a href="{{ route($user->role->name . '.entries.show', $entry->id) }}"
                               class="text-slate-600 hover:text-slate-900 transition" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route($user->role->name . '.entries.edit', $entry->id) }}"
                               class="text-slate-600 hover:text-slate-900 transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route($user->role->name . '.entries.destroy', $entry->id) }}" method="POST"
                                  class="inline" onsubmit="return confirm('Hapus entry ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-500 hover:text-red-700 transition focus:outline-none" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-gray-400 py-4">Tidak ada data entry.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $entries->appends(request()->query())->links('vendor.pagination.tailwind') }}
    </div>

    <!-- Footer -->
    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
</div>
@endsection
