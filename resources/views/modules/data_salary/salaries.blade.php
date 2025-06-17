@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="container mx-auto px-6 py-10">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Salary</span>
        </div>
    </nav>

    <!-- Title -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-slate-800">Data Salaries</h2>
        <a href="{{ route($user->role->name . '.salaries.create') }}" class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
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

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm text-gray-700">
            <thead class="bg-gray-50 text-left font-bold">
                <tr>
                    <th class="px-4 py-3">Employee ID</th>
                    <th class="px-4 py-3">Month</th>
                    <th class="px-4 py-3">Basic Salary</th>
                    <th class="px-4 py-3">Allowances</th>
                    <th class="px-4 py-3">Deductions</th>
                    <th class="px-4 py-3">Net Salary</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Paid At</th>
                    <th class="px-4 py-3">Created At</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($salaries as $salary)
                    <tr>
                        <td class="px-4 py-2">{{ $salary->employee_id }}</td>
                        <td class="px-4 py-2">{{ $salary->month }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($salary->basic_salary, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($salary->allowances, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($salary->deductions, 0, ',', '.') }}</td>
                        <td class="px-4 py-2 font-semibold text-green-600">Rp {{ number_format($salary->net_salary, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ ucfirst($salary->status) }}</td>
                        <td class="px-4 py-2">
                            {{ $salary->paid_at ? \Carbon\Carbon::parse($salary->paid_at)->format('d M Y') : '-' }}
                        </td>
                        <td class="px-4 py-2">
                            {{ $salary->created_at->format('d M Y') }}
                        </td>
                        <td class="px-4 py-2 whitespace-nowrap space-x-3">
                            <a href="{{ route($user->role->name . '.salaries.show', $salary->id) }}" class="text-slate-600 hover:text-slate-900 transition">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route($user->role->name . '.salaries.edit', $salary->id) }}" class="text-slate-600 hover:text-slate-900 transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="#" method="POST" class="inline" onsubmit="return confirm('Hapus salary ini?')">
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
                        <td colspan="10" class="text-center text-gray-400 py-4">Tidak ada data salary.</td>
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
