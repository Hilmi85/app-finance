@extends('layouts.app')

@php
    $user = Auth::user();
    $dashboardRoute = $user?->role?->name ? $user->role->name . '.dashboard' : '#';
@endphp

@section('content')
<div class="container mx-auto px-6 py-10">

    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Billing</span>
        </div>
    </nav>

    <!-- Title + Button -->
    {{-- <div class="flex justify-between items-center mb-4"> --}}
        {{-- <h2 class="text-lg font-semibold text-slate-800">Client Billing</h2>
        <a href="{{ route($user->role->name . '.payables.create') }}" class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 transition">
            Add New
        </a>
    </div> --}}

    <!-- Table -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-sm text-gray-700">
            <thead class="bg-gray-50 text-left font-bold">
                <tr>
                    <th class="px-4 py-3 font-medium">Invoice</th>
                    <th class="px-4 py-3 font-medium">Vendor</th>
                    <th class="px-4 py-3 font-medium">Amount</th>
                    <th class="px-4 py-3 font-medium">Due Date</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Created At</th>
                    <th class="px-4 py-3 font-medium">Paid At</th>
                    <th class="px-4 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($payables as $payable)
                    <tr>
                        <td class="px-4 py-2">{{ $payable->invoice_number }}</td>
                        <td class="px-4 py-2">{{ $payable->partner?->name ?? '-' }}</td>
                        <td class="px-4 py-2">Rp {{ number_format($payable->amount, 0, ',', '.') }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($payable->due_date)->format('d M Y') }}</td>
                        <td class="px-4 py-2 capitalize">{{ $payable->status }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($payable->created_at)->format('d M Y') }}</td>
                        <td class="px-4 py-2">{{ $payable->paid_at ? \Carbon\Carbon::parse($payable->paid_at)->format('d M Y') : '-' }}</td>
                        <td class="px-4 py-2 whitespace-nowrap space-x-3">
                            <a href="{{ route($user->role->name . '.payables.show', $payable->id) }}" class="text-slate-600 hover:text-slate-900 transition" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route($user->role->name . '.payables.edit', $payable->id) }}" class="text-slate-600 hover:text-slate-900 transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route($user->role->name . '.payables.destroy', $payable->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus payable ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition focus:outline-none" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-gray-400 py-4">Tidak ada data payable.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
