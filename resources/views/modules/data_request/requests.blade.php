@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 mb-20">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Requests</span>
        </div>
    </nav>

    <!-- Title -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-4 mb-4">
        <h2 class="text-base sm:text-lg font-semibold text-slate-800">Data Request</h2>
        <a href="{{ route($user->role->name . '.requests.create') }}"
        class="inline-flex items-center px-3 sm:px-4 py-1.5 sm:py-2.5 bg-gray-900 text-white text-[10px] sm:text-sm font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
            <i class="ti ti-plus"></i> Tambah Data
        </a>
    </div>

    <!-- Filter -->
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
            <thead class="bg-gray-50 text-left font-boldbg-slate-50 text-[10px] sm:text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3 whitespace-nowrap">#</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Vendor Name</th>
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Approved By</th>
                    <th class="px-4 py-3">Approved At</th>
                    <th class="px-4 py-3 text-center">===</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($requests as $request)
                    <tr>
                        <td class="px-4 py-2">{{ $request->id }}</td>
                        <td class="px-4 py-2">{{ $request->title }}</td>
                        <td class="px-4 py-2">{{ $request->vendor?->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $request->user?->name ?? '-' }}</td>
                        <td class="px-4 py-2">
                            @php
                                if ($request->status === 'approved') {
                                    $badgeClass = 'bg-green-100 text-green-800';
                                } elseif ($request->status === 'rejected') {
                                    $badgeClass = 'bg-red-100 text-red-800';
                                } else {
                                    $badgeClass = 'bg-gray-100 text-gray-800';
                                }
                            @endphp

                            <span class="px-2 py-1 text-xs rounded {{ $badgeClass }}">
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>

                        <td class="px-4 py-2">{{ $request->approver?->name ?? '-' }}</td>
                        <td class="px-4 py-2">
                            {{ $request->approved_at ? \Carbon\Carbon::parse($request->approved_at)->format('d M Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-center whitespace-nowrap space-x-3">
                            <a href="{{ route($user->role->name . '.requests.show', $request->id) }}"
                               class="text-slate-600 hover:text-slate-900 transition">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route($user->role->name . '.requests.edit', $request->id) }}"
                               class="text-slate-600 hover:text-slate-900 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route($user->role->name . '.requests.destroy', $request->id) }}" method="POST"
                                  class="inline" onsubmit="return confirm('Hapus request ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition focus:outline-none">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                            </form>
                            @if($request->status !== 'approved' && $user->role->name === 'admin')
                                <form action="{{ route($user->role->name . '.project_requests.approve', $request->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="text-green-600 hover:text-green-800 transition focus:outline-none"
                                            onclick="return confirm('Setujui request ini?')">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-gray-400 py-4">Tidak ada data request.</td>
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

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>

@endsection
