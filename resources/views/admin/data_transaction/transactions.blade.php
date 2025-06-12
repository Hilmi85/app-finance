@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12 max-w-7xl">
    <nav class="text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route('dashboard') }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Project</span>
        </div>
    </nav>

    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="font-semibold text-[#1E293B] mb-4">Project</h2>
        </div>
        <a href="{{ route('projects.create') }}"
           class="inline-flex items-center px-6 py-3 bg-gray-900 text-white font-semibold rounded-full shadow-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2 transition">
            + Tambah Project
        </a>
    </div>

    @if($transactions->count() > 0)
    <div class="overflow-x-auto bg-white rounded-lg shadow ring-1 ring-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Partner</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Payment Method</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Journal</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($transactions as $transaction)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-gray-900 font-medium text-sm">
                        {{ $transaction->id }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700 text-sm max-w-xs truncate">
                    {{ $transaction->partner ? $transaction->partner->name : '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700 text-sm">
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700 text-sm">
                        {{ $transaction->type }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-700 text-sm">
                        @php
                            $statusColors = [
                                'paid' => 'text-green-600',
                                'unpaid' => 'text-red-600',
                                'pending' => 'text-yellow-600',
                            ];
                            $statusClass = $statusColors[$transaction->status] ?? 'text-gray-500';
                        @endphp
                        <span class="{{ $statusClass }} capitalize">{{ $transaction->status }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                        @if($transaction->payment_method)
                            <span class="text-gray-700">{{ $transaction->payment_method }}</span>
                        @else
                            <span class="text-gray-500">N/A</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm">
                        @if($transaction->journal)
                            <a href="{{ route('journals.show', $transaction->journal->id) }}" class="text-blue-600 hover:underline">Lihat Journal</a>
                        @else
                            <span class="text-gray-500">Tidak ada</span>
                        @endif
                    <td class="px-6 py-4 whitespace-nowrap text-gray-500 text-sm">
                        {{ \Carbon\Carbon::parse($transaction->start_date)->format('d M Y') }}
                        &ndash;
                        {{ \Carbon\Carbon::parse($transaction->end_date)->format('d M Y') }}
                    </td>
                    {{-- <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @php
                            $statusColors = [
                                'ongoing' => 'text-blue-600',
                                'completed' => 'text-green-600',
                                'pending' => 'text-yellow-600',
                                'cancelled' => 'text-red-600',
                            ];
                            $statusClass = $statusColors[$transaction->status] ?? 'text-gray-500';
                        @endphp
                        <span class="{{ $statusClass }} capitalize">{{ $transaction->status }}</span>
                    </td> --}}
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-4">
                        <a href="{{ route('projects.show', $transaction->id) }}" title="Detail" class="text-gray-700 hover:text-gray-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </a>
                        <a href="{{ route('projects.edit', $transaction->id) }}" title="Edit" class="text-gray-600 hover:text-gray-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M11 17h2m2-2l5-5-3-3-5 5v2a2 2 0 002 2z" />
                              <path stroke-linecap="round" stroke-linejoin="round" d="M16 5l3 3" />
                            </svg>
                        </a>
                        <form action="{{ route('projects.destroy', $transaction->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Hapus" class="text-red-600 hover:text-red-800 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 inline-block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p class="text-center text-gray-400 text-lg mt-20">Belum ada project yang tersedia.</p>
    @endif
</div>
@endsection
