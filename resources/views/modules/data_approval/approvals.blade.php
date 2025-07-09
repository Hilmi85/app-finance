{{-- resources/views/admin/data_approval/index.blade.php --}}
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
            <span class="text-[#3B82F6] font-semibold"> Approvals</span>
        </div>
    </nav>
    <h2 class="text-lg font-semibold mb-6 text-slate-800">Data Approval Budget</h2>

    @if(session('success'))
        <div class="mb-4 text-green-700 bg-green-100 p-3 rounded-md">
            {{ session('success') }}
        </div>
    @endif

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

    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full w-full text-xs sm:text-sm text-left table-auto">
        <thead class="bg-slate-50 text-[10px] sm:text-xs text-slate-600 uppercase">
            <tr>
                <th class="px-4 py-3 text-left whitespace-nowrap">#</th>
                <th class="px-4 py-3 text-left">Title</th>
                <th class="px-4 py-3 text-right">Amount</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-left">Created By</th>
                <th class="px-4 py-3 text-left">Approved By</th>
                <th class="px-4 py-3 text-center">===</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
            @foreach($budgets as $budget)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-4 py-3 text-slate-800 font-medium whitespace-nowrap">{{ $loop->iteration }}</td>
                <td class="px-4 py-3 text-slate-800 whitespace-nowrap">{{ $budget->title }}</td>
                <td class="px-4 py-3 text-right text-slate-800 whitespace-nowrap">Rp {{ number_format($budget->amount, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-center text-slate-800 whitespace-nowrap">
                    @if($budget->status == 'approved')
                        <span class="text-green-600">✅ Disetujui</span>
                    @elseif($budget->status == 'pending')
                        <span class="text-yellow-600">⏳ Pending</span>
                    @else
                        <span class="text-red-600">❌ Ditolak</span>
                    @endif
                </td>
                <td class="px-4 py-3 text-slate-800 whitespace-nowrap">{{ $budget->created_by }}</td>
                <td class="px-4 py-3 text-slate-800 whitespace-nowrap">{{ $budget->approve_by ?? '-' }}</td>
                <td class="px-4 py-3 text-center whitespace-nowrap space-x-2">
                    <a href="{{ route($user->role->name . '.approvals.edit', $budget->id) }}" title="Edit Approval"
                        class="text-blue-500 hover:text-blue-700">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route($user->role->name . '.approvals.destroy', $budget->id) }}" method="POST" class="inline-block"
                        onsubmit="return confirm('Yakin ingin menghapus data approval ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" title="Hapus" class="text-red-500 hover:text-red-700">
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
    <div class="mt-6">
        {{ $budgets->links() }}
    </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>

@endsection
