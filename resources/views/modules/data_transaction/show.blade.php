@extends('layouts.app')
@php
    $user = Auth::user();
    // $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="container mx-auto px-6 py-10 max-w-4xl">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.transactions.index') }}" class="hover:underline hover:text-gray-700">Transaction</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">Detail</span>
        </div>
    </nav>

    <!-- Title -->
    <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
        <i class="fas fa-receipt text-blue-500"></i> Detail Transaksi
    </h2>

    <!-- Detail Table -->
    <div class="bg-white rounded-lg shadow ring-1 ring-gray-200 overflow-hidden">
        <table class="table-auto w-full text-sm text-left text-gray-700 border">
            <tbody>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50 w-48">Partner</th>
                    <td class="px-6 py-3">{{ $transaction->partner->name ?? '-' }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Jumlah</th>
                    <td class="px-6 py-3">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Tipe</th>
                    <td class="px-6 py-3 capitalize">{{ $transaction->type }}</td>
                </tr>
                <tr class="border-b">
                    @php
                        $statusColors = [
                            'paid' => 'text-green-600',
                            'unpaid' => 'text-red-600',
                            'pending' => 'text-yellow-600',
                        ];
                        $statusClass = $statusColors[$transaction->status] ?? 'text-gray-500';
                    @endphp
                    <th class="px-6 py-3 font-medium bg-gray-50">Status</th>
                    <td class="px-6 py-3 capitalize {{ $statusClass }}">{{ $transaction->status }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Metode Pembayaran</th>
                    <td class="px-6 py-3">{{ $transaction->payment_method ?? '-' }}</td>
                </tr>
                <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Journal</th>
                    <td class="px-6 py-3">
                        @if($transaction->journal)
                            <a href="{{ route($user->role->name . '.journals.show', $transaction->journal->id) }}"
                               class="text-blue-600 hover:underline font-medium">
                                Lihat Journal
                            </a>
                        @else
                            <span class="text-gray-400">Tidak tersedia</span>
                        @endif
                    </td>
                </tr>
                {{-- <tr class="border-b">
                    <th class="px-6 py-3 font-medium bg-gray-50">Tanggal</th>
                    <td class="px-6 py-3">
                        {{ \Carbon\Carbon::parse($transaction->start_date)->format('d M Y') }} –
                        {{ \Carbon\Carbon::parse($transaction->end_date)->format('d M Y') }}
                    </td>
                </tr> --}}
            </tbody>
        </table>
    </div>

    <!-- Actions -->
    <div class="mt-6 flex justify-end">
        <!-- Buttons -->
        <div class="flex flex-row gap-2 sm:gap-3">
            <a href="{{ route($user->role->name . '.transactions.index') }}"
                class="inline-flex items-center justify-center px-3 py-1.5 sm:px-3 sm:py-1.5 rounded-full border border-gray-900 text-gray-900 text-xs sm:text-sm font-semibold hover:bg-gray-100 transition">
                <i class="fas fa-arrow-left mr-1"></i>Batal
            </a>
            <a href="{{ route($user->role->name . '.transactions.edit', $transaction->id) }}"
                class="inline-flex items-center bg-gray-900 text-white px-3 py-1.5 sm:px-3 sm:py-1.5 text-xs sm:text-sm rounded-full font-semibold hover:bg-gray-700 transition">
                <i class="fas fa-pen mr-2"></i>Edit
            </a>
        </div>
    </div>
</div>
<div class="mt-16 sm:mt-20 lg:mt-24">
    @include('layouts.footer')
</div>
@endsection
