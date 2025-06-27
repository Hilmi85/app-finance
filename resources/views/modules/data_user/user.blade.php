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

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mt-6">
        @forelse ($data_user as $user)
    <div class="bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 relative overflow-hidden">
        <div class="flex justify-between items-center mb-4">
            <div class="font-semibold text-sm text-[#475569] tracking-wide truncate">👤 {{ $user->name }}</div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-[#475569] truncate max-w-[100px]">{{ $user->email }}</span>
                <i class="fas fa-chevron-down text-[#94A3B8] text-xs"></i>
            </div>
        </div>
        <div class="text-base font-semibold text-[#1E293B] mb-2">
            Role:
            @if ($user->role_id == 1)
                <span class="text-green-600">Admin</span>
            @elseif ($user->role_id == 2)
                <span class="text-indigo-600">Manajer</span>
            @elseif ($user->role_id == 3)
                <span class="text-yellow-600">Akuntan</span>
            @elseif ($user->role_id == 4)
                <span class="text-blue-600">Staff</span>
            @elseif ($user->role_id == 5)
                <span class="text-purple-600">HR</span>
            @elseif ($user->role_id == 6)
                <span class="text-red-600">Auditor</span>
            @else
                <span class="text-gray-500">Unknown</span>
            @endif
        </div>
        <div class="flex items-center text-sm text-[#94A3B8] mb-5">
            <i class="fas fa-circle {{ $user->is_active ? 'text-green-500' : 'text-yellow-500' }} mr-2 text-xs"></i>
            <span class="mr-1 font-semibold">{{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}</span>
        <span class="italic">
            | Dibuat: {{ optional($user->created_at)->format('d M Y') ?? 'Tanggal tidak tersedia' }}
        </span>
        </div>
        <div class="flex space-x-4 z-10 relative">
            <a href="{{ route($user->role->name . '.users.edit', $user->id) }}"
                class="flex-1 text-sm font-semibold text-[#3B82F6] border border-[#3B82F6] rounded-lg py-2 hover:bg-[#EFF6FF] transition duration-200 text-center">
                <i class="ti ti-pencil mr-1"></i> Edit
            </a>
            <form action="{{ route($user->role->name . '.users.destroy', $user->id) }}" method="POST"
                onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')" class="flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full text-sm font-semibold text-[#EF4444] border border-[#FCA5A5] rounded-lg py-2 hover:bg-[#FEE2E2] transition duration-200">
                    <i class="ti ti-trash mr-1"></i> Hapus
                </button>
            </form>
        </div>
        <img
            src="https://img.freepik.com/free-vector/business-people-working_23-2149020344.jpg?w=740&t=st=1717560500~exp=1717561100~hmac=4d849b52f9e9b90f3956d9b9a590a65a2d9d195b40e8da8262a3db04c54c3d21"
            alt="User Illustration"
            class="absolute -bottom-2 -right-4 w-32 h-auto opacity-10 pointer-events-none select-none"
        />
    </div>
        @empty
            <p class="col-span-full text-center text-gray-600">Tidak ada user ditemukan.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $data_user->withQueryString()->links() }}
    </div>
</div>
@endsection
