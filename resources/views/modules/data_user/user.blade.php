@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('title', 'Users')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">

<div class="container mx-auto mt-10 px-4">
    <nav class="text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">User</span>
        </div>
    </nav>
    <h2 class="font-semibold text-[#1E293B] mb-4">User Role</h2>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 mt-10">
        <form action="{{ route($user->role->name . '.users.index') }}" method="GET" class="flex gap-2 flex-wrap">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau email..."
                class="px-4 py-2 w-full md:w-64 rounded border border-gray-300 shadow-sm focus:ring-black focus:border-black"
            >
            <button
                type="submit"
                class="inline-flex items-center px-4 py-1 hover:bg-black hover:text-white rounded-xl bg-white text-black border border-black transition"
            >
                <i class="ti ti-search mr-2"></i> Cari
            </button>
        </form>

        <div class="flex gap-2 flex-wrap justify-end">
            <a href="{{ route($user->role->name . '.users.create') }}" class="inline-flex items-center px-2 py-2 text-sm hover:bg-black hover:text-white rounded bg-white text-black shadow border border-black transition">
                <i class="ti ti-plus mr-1 text-base"></i> Tambah User
            </a>
            {{-- <a href="#" class="inline-flex items-center px-2 py-2 bg-black text-white rounded hover:bg-white hover:text-black border border-black transition">
                <i class="ti ti-pencil mr-2"></i> Edit Semua User
            </a> --}}
            <form action="{{ route($user->role->name . '.users.resetStatus') }}" method="POST" onsubmit="return confirm('Reset semua status user?')" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center px-2 py-2 hover:bg-red-600 hover:text-white rounded bg-white text-red-600 border border-red-600 transition">
                    <i class="ti ti-refresh-alert mr-2"></i> Reset Status
                </button>
            </form>
            <a href="{{ route($user->role->name . '.users.download') }}"
            class="inline-flex items-center px-2 py-2 hover:bg-black hover:text-white rounded bg-white text-black border border-black transition">
            <i class="ti ti-download mr-2"></i> Unduh Data User
            </a>
        </div>
    </div>
    <div class="border border-gray-400"></div>

    @if(request('search'))
        <div class="text-sm text-gray-600 mb-2">
            Menampilkan hasil untuk: <strong>{{ request('search') }}</strong>
        </div>
    @endif

    @if (session('success'))
        <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <script>
        setTimeout(() => {
            document.querySelectorAll('[role="alert"]').forEach(el => el.style.display = "none");
        }, 5000);
    </script>
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white shadow-md rounded-2xl overflow-hidden">
            <thead class="bg-[#F1F5F9] text-[#1E293B] text-sm uppercase tracking-wider">
                <tr>
                    <th class="text-left px-6 py-4">Nama</th>
                    <th class="text-left px-6 py-4">Email</th>
                    <th class="text-left px-6 py-4">Role</th>
                    <th class="text-left px-6 py-4">Status</th>
                    <th class="text-left px-6 py-4">Tanggal Dibuat</th>
                    <th class="text-center px-6 py-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-[#475569] divide-y divide-gray-200">
                @forelse ($data_user as $user)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 font-medium">{{ $user->name }}</td>
                        <td class="px-6 py-4">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            @if ($user->role_id == 1)
                                <span class="text-green-600 font-semibold">Admin</span>
                            @elseif ($user->role_id == 2)
                                <span class="text-indigo-600 font-semibold">Staff</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2 py-1 text-xs rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                <i class="ti ti-circle-filled text-xs mr-1"></i>
                                {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            {{ optional($user->created_at)->format('d M Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <a href="{{ route($user->role->name . '.users.edit', $user->id) }}"
                                class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                <i class="ti ti-pencil mr-1"></i>Edit
                            </a>
                            <form action="{{ route($user->role->name . '.users.destroy', $user->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium rounded bg-red-100 text-red-700 hover:bg-red-200 transition">
                                    <i class="ti ti-trash mr-1"></i>Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center px-6 py-4 text-gray-500">Tidak ada user ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-8">
        {{ $data_user->withQueryString()->links() }}
    </div>
</div>
@endsection
