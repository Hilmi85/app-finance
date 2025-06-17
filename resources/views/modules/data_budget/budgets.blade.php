@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="container mx-auto px-6 py-12 max-w-6xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Budgets</span>
        </div>
    </nav>

    <!-- Title -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-slate-800">Budgets</h2>
        <a href="{{ route($user->role->name . '.budgets.create') }}" class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
            Add New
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

    <div class="bg-white rounded-xl shadow-md overflow-x-auto border border-gray-200">
        <table class="min-w-full text-sm text-gray-700">
            <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-6 py-4 text-left">#</th>
                    <th class="px-6 py-4 text-left">Project</th>
                    <th class="px-6 py-4 text-left">Judul</th>
                    <th class="px-6 py-4 text-right">Jumlah (Rp)</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-left">Dibuat Oleh</th>
                    <th class="px-6 py-4 text-left">Disetujui Oleh</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse ($budgets as $budget)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">{{ $budget->project->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $budget->title }}</td>
                    <td class="px-6 py-4 text-right">Rp {{ number_format($budget->amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($budget->status === 'approved')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                ✅ Disetujui
                            </span>
                        @elseif($budget->status === 'pending')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                ⏳ Menunggu
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                ❌ Ditolak
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $budget->created_by }}</td>
                    <td class="px-6 py-4">{{ $budget->approve_by ?? '-' }}</td>
                    <td class="px-6 py-4 text-center whitespace-nowrap space-x-3">
                        <!-- Edit -->
                        <a href="{{ route($user->role->name . '.budgets.edit', $budget->id) }}" title="Edit"
                        class="text-slate-600 hover:text-slate-900 transition">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Detail -->
                        <a href="{{ route($user->role->name . '.budgets.show', $budget->id) }}" title="Detail"
                        class="text-blue-500 hover:text-blue-700 transition ">
                            <i class="fas fa-eye"></i>
                        </a>

                        <!-- Hapus -->
                        <form action="{{ route($user->role->name . '.budgets.destroy', $budget->id) }}" method="POST" class="inline-block"
                            onsubmit="return confirm('Yakin ingin menghapus budget ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus"
                                    class="text-red-500 hover:text-red-700 transition focus:outline-none">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-6 text-gray-500">
                        Tidak ada data budget.
                    </td>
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

    <div class="mt-6">
        {{ $budgets->links() }}
    </div>
</div>
@endsection
