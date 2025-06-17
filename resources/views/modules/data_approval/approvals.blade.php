{{-- resources/views/admin/data_approval/index.blade.php --}}
@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="container mx-auto px-6 py-12 max-w-7xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Approvals</span>
        </div>
    </nav>
    <h2 class="text-lg font-semibold mb-6 text-slate-800">Data Approval Budget</h2>

    @if(session('success'))
        <div class="mb-4 text-green-700 bg-green-100 p-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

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

    <div class="bg-white shadow rounded-lg overflow-x-auto border border-gray-200">
        <table class="min-w-full text-sm text-gray-700">
            <thead class="bg-gray-50 text-xs font-semibold text-gray-600">
                <tr>
                    <th class="px-6 py-4 text-left">#</th>
                    <th class="px-6 py-4 text-left">Judul</th>
                    <th class="px-6 py-4 text-right">Jumlah</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-left">Dibuat Oleh</th>
                    <th class="px-6 py-4 text-left">Disetujui Oleh</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach($budgets as $budget)
                <tr>
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">{{ $budget->title }}</td>
                    <td class="px-6 py-4 text-right">Rp {{ number_format($budget->amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($budget->status == 'approved')
                            <span class="text-green-600">✅ Disetujui</span>
                        @elseif($budget->status == 'pending')
                            <span class="text-yellow-600">⏳ Pending</span>
                        @else
                            <span class="text-red-600">❌ Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $budget->created_by }}</td>
                    <td class="px-6 py-4">{{ $budget->approve_by ?? '-' }}</td>
                    <td class="px-6 py-4 text-center whitespace-nowrap space-x-2">
                        <a href="{{ route($user->role->name . '.approvals.edit', $budget->id) }}" title="Edit Approval"
                            class="text-blue-500 hover:text-blue-700">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route($user->role->name . '.approvals.destroy', $budget->id) }}" method="POST" class="inline-block"
                            onsubmit="return confirm('Yakin ingin menghapus data approval ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus"
                                class="text-red-500 hover:text-red-700">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($budgets->isEmpty())
                <tr>
                    <td colspan="7" class="text-center py-6 text-gray-500">Tidak ada data approval.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $budgets->links() }}
    </div>
</div>
@endsection
