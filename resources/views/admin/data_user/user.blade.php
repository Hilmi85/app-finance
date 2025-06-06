@extends('layouts.app')

@section('title', 'Users')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">

<div class="container mx-auto mt-10 px-4">
    <nav class="text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route('dashboard') }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold">User</span>
        </div>
    </nav>
    {{-- Heading --}}
    <h2 class="font-semibold text-[#1E293B] mb-4">User Role</h2>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 mt-10">
        <form action="{{ route('users.index') }}" method="GET" class="flex gap-2 flex-wrap">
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
            <a href="{{ route('users.create') }}" class="inline-flex items-center px-2 py-2 text-sm hover:bg-black hover:text-white rounded bg-white text-black shadow border border-black transition">
                <i class="ti ti-plus mr-1 text-base"></i> Tambah User
            </a>
            {{-- <a href="#" class="inline-flex items-center px-2 py-2 bg-black text-white rounded hover:bg-white hover:text-black border border-black transition">
                <i class="ti ti-pencil mr-2"></i> Edit Semua User
            </a> --}}
            <form action="{{ route('users.resetStatus') }}" method="POST" onsubmit="return confirm('Reset semua status user?')" class="inline">
                @csrf
                <button type="submit" class="inline-flex items-center px-2 py-2 hover:bg-red-600 hover:text-white rounded bg-white text-red-600 border border-red-600 transition">
                    <i class="ti ti-refresh-alert mr-2"></i> Reset Status
                </button>
            </form>
            <a href="{{ route('users.download') }}"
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
        <div class="bg-white rounded-lg shadow-md p-5 flex flex-col justify-between h-full">
            <div>
                <h2 class="text-lg font-semibold text-gray-800 mb-1">{{ $user->name }}</h2>
                <p class="text-sm text-gray-600 mb-2 truncate">{{ $user->email }}</p>
                <div class="flex items-center gap-2 text-sm">
                    @if ($user->role_id == 1)
                        <span class="inline-flex items-center gap-1 px-3 py-0.5 bg-green-600 text-white rounded text-xs font-semibold">
                            <i class="ti ti-shield-check"></i> Admin
                        </span>
                    @elseif ($user->role_id == 2)
                        <span class="inline-flex items-center gap-1 px-3 py-0.5 bg-blue-600 text-white rounded text-xs font-semibold">
                            <i class="ti ti-user-check"></i> Staff
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-3 py-0.5 bg-gray-400 text-white rounded text-xs font-semibold">
                            <i class="ti ti-alert-circle"></i> Unknown
                        </span>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <p class="text-sm text-gray-600 mb-1">Status:
                    @if ($user->is_active)
                        <span class="text-green-600 font-semibold">Aktif</span>
                    @else
                        <span class="text-yellow-600 font-semibold">Tidak Aktif</span>
                    @endif
                </p>
                <p class="text-sm text-gray-600">Dibuat pada: {{ $user->created_at->format('d M Y H:i') }}</p>
                <p class="text-sm text-gray-600">Terakhir diperbarui: {{ $user->updated_at->format('d M Y H:i') }}</p>
            </div>

            <div class="border border-gray-400 mt-2"></div>

            <div class="mt-4 flex justify-between items-center">
                <a href="{{ route('users.edit', $user->id) }}" class="text-blue-600 hover:text-blue-800 transition" title="Edit User">
                    <i class="ti ti-pencil text-xl"></i>
                </a>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Hapus User">
                        <i class="ti ti-trash text-xl"></i>
                    </button>
                </form>
            </div>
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
