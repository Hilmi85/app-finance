@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12 max-w-6xl">
    <h2 class="text-3xl font-bold mb-8 text-gray-900">Daftar Budget</h2>

    <div class="mb-6 flex justify-end">
        <a href="{{ route('budgets.create') }}"
           class="px-6 py-3 bg-black text-white rounded-full font-semibold hover:bg-gray-800 transition">
            Tambah Budget Baru
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-x-auto border border-gray-200">
        <table class="min-w-full text-sm text-gray-700">
            <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-6 py-4 text-left">#</th>
                    <th class="px-6 py-4 text-left">Project</th>
                    <th class="px-6 py-4 text-left">Judul</th>
                    <th class="px-6 py-4 text-right">Jumlah (Rp)</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-left">Dibuat Oleh</th>
                    <th class="px-6 py-4 text-left">Disetujui Oleh</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse ($budgets as $budget)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4">{{ $budget->project->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $budget->title }}</td>
                    <td class="px-6 py-4 text-right">Rp {{ number_format($budget->amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        @if($budget->status === 'approved')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                ✅ Disetujui
                            </span>
                        @elseif($budget->status === 'pending')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                ⏳ Menunggu
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                ❌ Ditolak
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $budget->created_by }}</td>
                    <td class="px-6 py-4">{{ $budget->approve_by ?? '-' }}</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ route('budgets.edit', $budget->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-xs">Edit</a>
                        <form action="{{ route('budgets.destroy', $budget->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus budget ini?')" class="text-red-600 hover:text-red-800 font-semibold text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-6 text-gray-500">
                        Tidak ada data budget.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $budgets->links() }}
    </div>
</div>
@endsection
