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
            <span class="text-blue-600 font-semibold">Project</span>
        </div>
    </nav>

    <!-- Title & Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-4 mb-4">
        <h2 class="text-base sm:text-lg font-semibold text-slate-800">Data Projek</h2>
        <a href="{{ route($user->role->name . '.projects.create') }}"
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

    @if($projects->count() > 0)
    <!-- Table Responsive -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
    <table class="min-w-[900px] w-full text-xs sm:text-sm text-left table-auto">
        <thead class="bg-slate-50 text-[10px] sm:text-xs text-slate-600 uppercase">
            <tr>
                <th class="px-4 py-3 whitespace-nowrap">#</th>
                <th class="px-4 py-3 whitespace-nowrap">Name Project</th>
                <th class="px-4 py-3 whitespace-nowrap">Description</th>
                <th class="px-4 py-3 whitespace-nowrap">Start Date</th>
                <th class="px-4 py-3 whitespace-nowrap">End Date</th>
                <th class="px-4 py-3 whitespace-nowrap">Status</th>
                <th class="px-4 py-3 whitespace-nowrap">Created At</th>
                <th class="px-4 py-3 whitespace-nowrap">Update At</th>
                <th class="px-4 py-3 text-center whitespace-nowrap">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
            @foreach($projects as $project)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-4 py-3 text-slate-800 font-medium whitespace-nowrap">{{ $project->id }}</td>
                <td class="px-4 py-3 text-slate-800 whitespace-nowrap">{{ $project->name }}</td>
                <td class="px-4 py-3 text-slate-600 max-w-[280px] truncate">{{ strip_tags($project->description) ?: '-' }}</td>
                <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}</td>
                <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($project->end_date)->format('d M Y') }}</td>
                <td class="px-4 py-3 whitespace-nowrap">
                    @php
                        $statusColors = [
                            'ongoing' => 'text-blue-600',
                            'completed' => 'text-green-600',
                            'pending' => 'text-yellow-500',
                            'cancelled' => 'text-red-600',
                        ];
                    @endphp
                    <span class="capitalize font-medium {{ $statusColors[$project->status] ?? 'text-slate-500' }}">
                        {{ $project->status }}
                    </span>
                </td>
                <td class="px-4 py-3 text-gray-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($project->created_at)->format('d M Y') }}</td>
                <td class="px-4 py-3 text-gray-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($project->updated_at)->format('d M Y') }}</td>
                <td class="px-4 py-3 text-center whitespace-nowrap">
                    <div class="flex items-center justify-center space-x-3">
                        <a href="{{ route($user->role->name . '.projects.show', $project->id) }}" title="Detail"
                           class="text-slate-600 hover:text-slate-900 transition">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route($user->role->name . '.projects.edit', $project->id) }}" title="Edit"
                           class="text-blue-500 hover:text-blue-700 transition">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route($user->role->name . '.projects.destroy', $project->id) }}"
                              method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus"
                                    class="text-red-500 hover:text-red-700 transition focus:outline-none">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>


    <!-- Pagination -->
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

    @else
    <p class="text-center text-slate-400 text-lg mt-20">Belum ada project yang tersedia.</p>
    @endif
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>

@endsection
