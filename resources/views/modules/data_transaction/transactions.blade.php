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
            <span class="text-blue-600 font-semibold"> Transaction</span>
        </div>
    </nav>

    <!-- Title & Button -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 sm:gap-4 mb-4">
        <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
            Data Transaksi
        </h2>

        <a href="{{ route($user->role->name . '.transactions.create') }}"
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
    @if($transactions->count() > 0)
    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full w-full text-xs sm:text-sm text-left">
            <thead class="bg-slate-50 text-[10px] sm:text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left whitespace-nowrap">#</th>
                    <th class="px-4 py-3 text-left">Partner ID</th>
                    <th class="px-4 py-3 text-right">Amount</th>
                    <th class="px-4 py-3 text-left">Type</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Payment</th>
                    <th class="px-4 py-3 text-center">Journal</th>
                    <th class="px-4 py-3 text-left">Created At</th>
                    <th class="px-4 py-3 text-left">Updated At</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($transactions as $transaction)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $transaction->id }}</td>
                        <td class="px-4 py-3 text-slate-600 max-w-[150px] truncate">{{ $transaction->partner->id ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-600 text-right">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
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
                        <td class="px-4 py-3">
                            <span class="{{ $transaction->payment_method ? 'text-slate-700' : 'text-gray-400' }}">
                                {{ $transaction->payment_method ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($transaction->journal)
                                <a href="{{ route($user->role->name . '.journals.show', $transaction->journal->id) }}"
                                class="text-blue-600 hover:underline transition duration-200">Lihat</a>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-gray-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($transaction->updated_at)->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            <div class="inline-flex items-center space-x-2">
                                <a href="{{ route($user->role->name . '.transactions.show', $transaction->id) }}" class="text-slate-600 hover:text-slate-900" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route($user->role->name . '.transactions.edit', $transaction->id) }}" class="text-blue-500 hover:text-blue-700" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route($user->role->name . '.transactions.destroy', $transaction->id) }}"
                                    method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus">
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
    <p class="text-center text-gray-400 text-lg mt-20">Belum ada transaksi yang tersedia.</p>
    @endif
    </div>
    
    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>

@endsection
