@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <div class="flex flex-wrap justify-end items-center text-xs text-slate-400 space-x-1 select-none">
            <span>Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-slate-600">Dashboard</a></span>
            <i class="fas fa-chevron-right text-blue-500"></i>
            <span class="text-blue-600 font-semibold">Project</span>
        </div>
    </nav>

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h2 class="text-2xl font-bold text-slate-800">Daftar Project</h2>
        <a href="{{ route($user->role->name . '.projects.create') }}"
           class="inline-flex items-center px-5 py-2.5 bg-gray-900 text-white font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
            Tambah Data
        </a>
    </div>

    <!-- Filter -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-4">
        <div class="flex items-center space-x-2">
            <select class="border border-gray-300 rounded-md px-2 py-1 text-sm">
                <option>10</option>
                <option>25</option>
                <option>50</option>
                <option>100</option>
            </select>
            <span class="text-sm text-gray-600">entries per page</span>
        </div>

        <input type="text" placeholder="Search..." class="border border-gray-300 rounded-md px-3 py-2 text-sm w-full md:w-64" />
    </div>

    @if($projects->count() > 0)
    <!-- Table Responsive -->
    <div class="overflow-x-auto bg-white rounded-xl shadow ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    @foreach(['ID', 'Nama Project', 'Deskripsi', 'Tanggal Mulai', 'Tanggal Selesai', 'Status', 'Dibuat', 'Diperbarui', 'Aksi'] as $header)
                        <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider whitespace-nowrap">
                            {{ $header }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($projects as $project)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-4 py-3 text-slate-800 font-medium whitespace-nowrap">{{ $project->id }}</td>
                    <td class="px-4 py-3 text-slate-800 whitespace-nowrap">{{ $project->name }}</td>
                    <td class="px-4 py-3 text-slate-600 max-w-sm truncate">{{ strip_tags($project->description) ?: '-' }}</td>
                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($project->end_date)->format('d M Y') }}</td>
                    <td class="px-4 py-3">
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
                            <form action="{{ route($user->role->name . '.projects.destroy', $project->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus project ini?')">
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
    <div class="flex flex-col md:flex-row justify-between items-center mt-6 text-sm text-gray-500 gap-2">
        <div>
            Showing {{ $projects->firstItem() }} to {{ $projects->lastItem() }} of {{ $projects->total() }} results
        </div>
        <div>
            {{ $projects->links() }}
        </div>
    </div>

    @else
    <p class="text-center text-slate-400 text-lg mt-20">Belum ada project yang tersedia.</p>
    @endif
</div>
@endsection
