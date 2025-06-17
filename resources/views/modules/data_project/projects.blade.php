@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="container mx-auto px-6 py-12 max-w-7xl">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end items-center text-xs text-slate-400 space-x-1 select-none">
            <span>Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-slate-600">Dashboard</a></span>
            <i class="fas fa-chevron-right text-blue-500"></i>
            <span class="text-blue-600 font-semibold">Project</span>
        </div>
    </nav>

    <!-- Header & Button -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <h2 class="text-2xl font-semibold text-slate-800">Daftar Project</h2>
        <a href="{{ route($user->role->name . '.projects.create') }}"
           class="inline-flex items-center px-5 py-2.5 bg-gray-900 text-white font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
            + Tambah Project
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

    @if($projects->count() > 0)
    <!-- Table -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50">
                <tr>
                    @foreach(['Nama Project', 'Deskripsi', 'Budget', 'Periode', 'Status', 'Aksi'] as $header)
                        <th class="px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach($projects as $project)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-medium text-slate-800">{{ $project->name }}</td>
                    <td class="px-6 py-4 text-slate-600 max-w-xs truncate">{{ strip_tags($project->description) ?: '-' }}</td>
                    <td class="px-6 py-4 text-slate-700">Rp {{ number_format($project->budgets->sum('amount'), 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-slate-500">
                        {{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }} –
                        {{ \Carbon\Carbon::parse($project->end_date)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusColors = [
                                'ongoing' => 'text-blue-600',
                                'completed' => 'text-green-600',
                                'pending' => 'text-yellow-500',
                                'cancelled' => 'text-red-600',
                            ];
                        @endphp
                        <span class="{{ $statusColors[$project->status] ?? 'text-slate-500' }} capitalize">
                            {{ $project->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center whitespace-nowrap space-x-3">
                        <a href="{{ route($user->role->name . '.projects.show', $project->id) }}" title="Detail"
                           class="text-slate-600 hover:text-slate-900 transition">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route($user->role->name . '.projects.edit', $project->id) }}" title="Edit"
                           class="text-blue-500 hover:text-blue-700 transition">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route($user->role->name . '.projects.destroy', $project->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus"
                                    class="text-red-500 hover:text-red-700 transition focus:outline-none">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
<div class="flex flex-col md:flex-row justify-between items-center mt-6 text-sm text-gray-500">
    <!-- Info jumlah data -->
    <div class="mb-2 md:mb-0">
        Showing 1 to 10 of 50 results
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
        <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">5</a>

        <!-- Tombol selanjutnya -->
        <a href="#" class="px-3 py-2 text-gray-300 hover:text-white hover:bg-gray-700 transition">&raquo;</a>
    </div>
</div>

    @else
        <p class="text-center text-slate-400 text-lg mt-20">Belum ada project yang tersedia.</p>
    @endif
</div>
@endsection
