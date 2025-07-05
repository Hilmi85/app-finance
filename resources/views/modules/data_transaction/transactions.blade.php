@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Transaction</span>
        </div>
    </nav>

    <!-- Title -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold text-slate-800"> Data Transaksi</h2>
        <a href="{{ route( name: $user->role->name . '.transactions.create') }}" class="inline-flex items-center px-5 py-2.5 bg-gray-900 text-white font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700   ">
            Tambah Data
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
    @if($transactions->count() > 0)
    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left whitespace-nowrap">#</th>
                    <th class="px-4 py-3 text-left">Partner Id</th>
                    <th class="px-4 py-3 text-left">Amount</th>
                    <th class="px-4 py-3 text-left">Type</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-center">Payment Method</th>
                    <th class="px-4 py-3 text-center">Journal Id</th>
                    <th class="px-4 py-3 text-left">Created At</th>
                    <th class="px-4 py-3 text-left">Update At</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($transactions as $transaction)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-slate-800 font-medium whitespace-nowrap">{{ $transaction->id }}</td>
                    <td class="px-4 py-3 text-slate-600 max-w-[180px] truncate">{{ $transaction->partner->id ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $transaction->type }}</td>
                    <td class="px-4 py-3">
                        @php
                            $statusColors = [
                                'paid' => 'text-green-600',
                                'unpaid' => 'text-red-600',
                                'pending' => 'text-yellow-600',
                            ];
                            $statusClass = $statusColors[$transaction->status] ?? 'text-gray-500';
                        @endphp
                        <span class="{{ $statusClass }} font-medium capitalize">{{ $transaction->status }}</span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="{{ $transaction->payment_method ? 'text-slate-700' : 'text-gray-400' }}">
                            {{ $transaction->payment_method ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if($transaction->journal)
                            <a href="{{ route($user->role->name . '.journals.show', $transaction->journal->id) }}"
                               class="text-blue-600 hover:underline transition duration-200">Lihat Journal</a>
                        @else
                            <span class="text-gray-400">Tidak ada</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y') }}
                    </td>
                    <td class="px-4 py-3 text-gray-500 whitespace-nowrap">
                        {{ \Carbon\Carbon::parse($transaction->updated_at)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 text-center space-x-3 whitespace-nowrap">
                        <!-- Detail -->
                        <a href="{{ route( $user->role->name . '.transactions.show', $transaction->id) }}" title="Detail" class="text-slate-600 hover:text-slate-900 transition">
                            <i class="fas fa-eye mb-2"></i>
                        </a>
                        <!-- Edit -->
                        <a href="{{ route($user->role->name . '.transactions.edit', $transaction->id) }}" title="Edit" class="text-blue-500 hover:text-blue-700 transition">
                            <i class="fas fa-edit mb-2"></i>
                        </a>
                        <!-- Delete -->
                        <form action="{{ route($user->role->name . '.transactions.destroy', $transaction->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus" class="text-red-500 hover:text-red-700 transition focus:outline-none">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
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

    @else
    <p class="text-center text-gray-400 text-lg mt-20">Belum ada project yang tersedia.</p>
    @endif
</div>
@endsection
