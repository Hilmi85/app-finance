@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('title', 'Users')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 mb-20">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <div class="flex flex-wrap justify-end items-center text-xs text-slate-400 space-x-1 select-none">
            <span>Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-slate-600">Dashboard</a></span>
            <i class="fas fa-chevron-right text-blue-500"></i>
            <span class="text-blue-600 font-semibold"> User Role</span>
        </div>
    </nav>

    <h2 class="text-base sm:text-lg font-semibold text-slate-800 mb-5">Data User Role</h2>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-4 text-xs sm:text-sm">

        {{-- KIRI ATAS: Form Search & Tambah --}}
        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">

            <!-- Form Search -->
            <form action="{{ route($user->role->name . '.users.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama atau email..."
                    class=" sm:w-21 border border-gray-300 rounded-md px-2 py-1 text-xs sm:text-sm"
                >
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-3 py-1.5 bg-white text-black border border-black rounded-xl hover:bg-black hover:text-white transition text-xs sm:text-sm"
                >
                    <i class="ti ti-search mr-1 sm:mr-2"></i> Cari
                </button>
            </form>
        </div>

        {{-- KANAN ATAS: Reset & Unduh --}}
        <div class="flex flex-col gap-2 w-full sm:w-auto items-end sm:items-start mt-2 sm:mt-0">
            <!-- Tambah -->
            <a href="{{ route($user->role->name . '.users.create') }}"
            class="inline-flex items-center justify-center px-3 py-1.5 bg-gray-900 text-white text-xs sm:text-sm font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
                <i class="ti ti-plus mr-1 sm:mr-2"></i>Tambah Data
            </a>
            <div class="inline-flex items-center justify-center gap-2 w-full sm:w-auto">
                <!-- Reset -->
            <form action="{{ route($user->role->name . '.users.resetStatus') }}" method="POST"
                onsubmit="return confirm('Reset semua status user?')" class="inline w-full sm:w-auto">
                @csrf
                <button type="submit"
                        class="inline-flex items-center justify-center w-full sm:w-auto px-3 py-1.5 bg-gray-900 text-white text-xs sm:text-sm font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
                    <i class="ti ti-refresh-alert mr-1 sm:mr-2"></i> Reset Status
                </button>
            </form>

            <!-- Download -->
            <a href="{{ route($user->role->name . '.users.download') }}"
            class="inline-flex items-center justify-center w-full sm:w-auto px-3 py-1.5 bg-gray-900 text-white text-xs sm:text-sm font-medium rounded-full shadow hover:bg-gray-800 transition focus:ring-2 focus:ring-gray-700">
                <i class="ti ti-download mr-1 sm:mr-2"></i> Download Data User
            </a>
            </div>
        </div>
    </div>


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

    <div class="overflow-x-auto bg-white rounded-xl shadow-sm ring-1 ring-gray-200">
        <table class="min-w-full w-full text-xs sm:text-sm text-left">
            <thead class="bg-slate-50 text-[10px] sm:text-xs text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left whitespace-nowrap">Nama</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="px-4 py-3 text-left">Role</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-left">Dibuat</th>
                    <th class="px-4 py-3 text-left">Diupdate</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($data_user as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $user->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            @if ($user->role_id == 1)
                                <span class="text-green-600 font-semibold">Admin</span>
                            @elseif ($user->role_id == 2)
                                <span class="text-indigo-600 font-semibold">Staff</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2 py-1 text-xs rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                <i class="ti ti-circle-filled text-xs mr-1"></i>
                                {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ optional($user->created_at)->format('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ optional($user->updated_at)->format('d M Y') ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route($user->role->name . '.users.edit', $user->id) }}"
                                title="Edit" class="text-blue-500 hover:text-blue-700 transition">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route($user->role->name . '.users.destroy', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus" class="text-red-500 hover:text-red-700 transition focus:outline-none">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center px-6 py-4 text-gray-500">Tidak ada user ditemukan.</td>
                    </tr>
                @endforelse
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
    <div class="mt-8">
        {{ $data_user->withQueryString()->links() }}
    </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>

@endsection
