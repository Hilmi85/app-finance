@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <div class="flex flex-wrap justify-end items-center text-xs text-slate-400 space-x-1 select-none">
            <span>Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-slate-600">Dashboard</a></span>
            <i class="fas fa-chevron-right text-blue-500"></i>
            <span class="text-blue-600 font-semibold"> Budget Eksternal</span>
        </div>
    </nav>

    <!-- Title & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <h2 class="text-xl sm:text-2xl font-bold text-slate-800">Daftar Budget</h2>
        @if ($type === 'internal')
            <a href="{{ route($user->role->name . '.budgets.create') }}"
            class="inline-flex items-center bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-full text-sm font-semibold shadow transition">
                <i class="fas fa-plus mr-2 text-xs"></i> Tambah Budget
            </a>
        @endif
    </div>

    <!-- Tabel -->
<div class="overflow-x-auto bg-white rounded-xl shadow-md ring-1 ring-gray-200">
    <table class="min-w-[800px] w-full text-sm text-left text-slate-700">
        <thead class="bg-slate-50 text-[11px] sm:text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Tipe</th>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3 text-right">Jumlah</th>
                <th class="px-4 py-3 text-right">Dibuat Oleh</th>
                <th class="px-4 py-3 text-right">Disetujui Oleh</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3">Tanggal Dibuat</th>
                <th class="px-4 py-3">Tanggal Update</th>
                <th class="px-4 py-3 text-center">===</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 bg-white">
            @forelse ($budgets as $budget)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-4 py-3">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">{{ $budget->project->type ?? ucfirst($type) }}</td>
                    <td class="px-4 py-3">{{ $budget->title }}</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($budget->amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">{{ $budget->creator->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">{{ $budget->approver->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        @switch($budget->status)
                            @case('approved')
                                <span class="bg-green-100 text-green-700 text-xs font-medium px-3 py-1 rounded-full">✅ Disetujui</span>
                                @break
                            @case('pending')
                                <span class="bg-yellow-100 text-yellow-700 text-xs font-medium px-3 py-1 rounded-full">⏳ Menunggu</span>
                                @break
                            @default
                                <span class="bg-red-100 text-red-700 text-xs font-medium px-3 py-1 rounded-full">❌ Ditolak</span>
                        @endswitch
                    </td>
                    <td class="px-4 py-3">{{ $budget->created_at?->format('d M Y') ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $budget->updated_at?->format('d M Y') ?? '-' }}</td>
                    <td class="px-4 py-3 text-center whitespace-nowrap">
                        <div class="flex justify-center items-center space-x-3">
                            <a href="{{ route($user->role->name . '.budgets.show', $budget->id) }}" title="Detail"
                               class="text-slate-600 hover:text-slate-900 transition"><i class="fas fa-eye"></i></a>
                            <a href="{{ route($user->role->name . '.budgets.edit', $budget->id) }}" title="Edit"
                               class="text-blue-500 hover:text-blue-700 transition"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route($user->role->name . '.budgets.destroy', $budget->id) }}" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus budget ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center py-6 text-slate-400">Tidak ada data budget.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-6 text-sm text-slate-500">
    {{ $budgets->appends(request()->query())->links() }}
</div>
