@php
    $user = Auth::user();
    $perPage = request("perPage_$type", 10);
    $sortBy = request("sortBy_$type", 'created_at');
    $sortOrder = request("sortOrder_$type", 'desc');
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <h2 class="text-2xl font-semibold text-slate-800">Daftar Budget</h2>
    @if ($type === 'internal')
        <a href="{{ route($user->role->name . '.budgets.create') }}"
           class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow text-sm transition">
            <i class="fas fa-plus mr-2"></i> Buat Budget Baru
        </a>
    @endif
</div>

<!-- Filter Controls -->
<form method="GET" class="bg-slate-50 border border-slate-200 rounded-lg p-4 mb-4">
    <div class="grid grid-cols-1 sm:grid-cols-3 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-600 mb-1">Tampilkan</label>
            <select name="perPage_{{ $type }}" onchange="this.form.submit()" class="w-full border-gray-300 rounded px-2 py-1 text-sm">
                @foreach([10, 25, 50, 100] as $val)
                    <option value="{{ $val }}" {{ request("perPage_$type") == $val ? 'selected' : '' }}>{{ $val }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-600 mb-1">Urutkan Berdasarkan</label>
            <select name="sortBy_{{ $type }}" onchange="this.form.submit()" class="w-full border-gray-300 rounded px-2 py-1 text-sm">
                <option value="created_at" {{ $sortBy == 'created_at' ? 'selected' : '' }}>Tanggal</option>
                <option value="amount" {{ $sortBy == 'amount' ? 'selected' : '' }}>Jumlah</option>
                <option value="title" {{ $sortBy == 'title' ? 'selected' : '' }}>Judul</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-600 mb-1">Urutan</label>
            <select name="sortOrder_{{ $type }}" onchange="this.form.submit()" class="w-full border-gray-300 rounded px-2 py-1 text-sm">
                <option value="asc" {{ $sortOrder == 'asc' ? 'selected' : '' }}>Naik (A-Z)</option>
                <option value="desc" {{ $sortOrder == 'desc' ? 'selected' : '' }}>Turun (Z-A)</option>
            </select>
        </div>
    </div>
</form>

<!-- Budget Table -->
<div class="bg-white rounded-xl shadow border border-gray-200 overflow-x-auto">
    <table class="min-w-full text-sm text-gray-800">
        <thead class="bg-gray-50 text-xs font-semibold uppercase tracking-wide text-gray-600">
            <tr>
                <th class="px-6 py-3 text-left">#</th>
                <th class="px-6 py-3 text-left">Project</th>
                <th class="px-6 py-3 text-left">Judul</th>
                <th class="px-6 py-3 text-right">Jumlah (Rp)</th>
                <th class="px-6 py-3 text-center">Status</th>
                <th class="px-6 py-3 text-left">Dibuat Oleh</th>
                <th class="px-6 py-3 text-left">Disetujui Oleh</th>
                <th class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 bg-white">
            @forelse ($budgets as $budget)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 max-w-xs truncate">{{ $budget->project->name ?? $budget->projectRequest->title ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $budget->title }}</td>
                    <td class="px-6 py-4 text-right">Rp {{ number_format($budget->amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        @switch($budget->status)
                            @case('approved')
                                <span class="bg-green-100 text-green-700 text-xs px-3 py-1 rounded-full inline-block">✅ Disetujui</span>
                                @break
                            @case('pending')
                                <span class="bg-yellow-100 text-yellow-700 text-xs px-3 py-1 rounded-full inline-block">⏳ Menunggu</span>
                                @break
                            @default
                                <span class="bg-red-100 text-red-700 text-xs px-3 py-1 rounded-full inline-block">❌ Ditolak</span>
                        @endswitch
                    </td>
                    <td class="px-6 py-4">{{ $budget->creator->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $budget->approver->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-center space-x-2">
                        <a href="{{ route($user->role->name . '.budgets.show', $budget->id) }}" class="text-blue-600 hover:text-blue-800" title="Lihat"><i class="fas fa-eye"></i></a>
                        <a href="{{ route($user->role->name . '.budgets.edit', $budget->id) }}" class="text-gray-600 hover:text-gray-800" title="Edit"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route($user->role->name . '.budgets.destroy', $budget->id) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus budget ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center py-6 text-gray-500">Tidak ada data budget.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $budgets->appends(request()->query())->links() }}
</div>
