@extends('layouts.app')

@section('title', 'Roles')

@section('content')
<head>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css" rel="stylesheet">
</head>
<div class="container mx-auto mt-10 px-4">
    <div class="flex flex-col w-full">
        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="text-lg font-semibold">Daftar User</span>

                <a href="{{ route('users.create') }}" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                    <i class="ti ti-plus mr-1"></i> Tambah User
                </a>

                <a href="#" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                    <i class="ti ti-pencil mr-1"></i> Edit Semua User
                </a>

                <form action="#" method="POST" onsubmit="return confirm('Reset semua status user?')" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                        <i class="ti ti-refresh-alert mr-2"></i> Reset Status
                    </button>
                </form>

                <a href="#" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                    <i class="ti ti-download mr-1"></i> Unduh Data User
                </a>
            </div>

            <div class="w-full sm:w-auto mt-3 sm:mt-0">
                @if (session('success'))
                    <div class="bg-blue-200 text-blue-800 px-4 py-2 rounded mb-2" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-200 text-red-800 px-4 py-2 rounded mb-2" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

        <script>
            setTimeout(() => {
                document.querySelectorAll('.alert, .bg-blue-200, .bg-red-200').forEach(el => el.style.display = "none");
            }, 5000);
        </script>

        <div class="overflow-x-auto">
            <table id="daftar_user" class="min-w-full border border-gray-300 text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 text-center px-3 py-2 w-10">No</th>
                        <th class="border border-gray-300 text-center px-3 py-2">Name</th>
                        <th class="border border-gray-300 text-center px-3 py-2">Email</th>
                        <th class="border border-gray-300 text-center px-3 py-2 w-12">Admin</th>
                        <th class="border border-gray-300 text-center px-3 py-2 w-12">Staff</th>
                        <th class="border border-gray-300 text-center px-3 py-2 w-20">Role</th>
                        <th class="border border-gray-300 text-center px-3 py-2 w-12">Edit</th>
                        <th class="border border-gray-300 text-center px-3 py-2 w-12">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach ($data_user as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-300 text-center px-3 py-2 align-middle">{{ $no++ }}</td>
                            <td class="border border-gray-300 px-3 py-2 align-middle">{{ $user->name }}</td>
                            <td class="border border-gray-300 px-3 py-2 align-middle">{{ $user->email }}</td>
                            <td class="border border-gray-300 text-center px-3 py-2 align-middle">
                                @if ($user->role_id == 1)
                                    <span class="text-green-600 font-bold">&#10003;</span>
                                @else
                                    <span class="text-red-600 font-bold">&#10007;</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 text-center px-3 py-2 align-middle">
                                @if ($user->role_id == 2)
                                    <span class="text-green-600 font-bold">&#10003;</span>
                                @else
                                    <span class="text-red-600 font-bold">&#10007;</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 text-center px-3 py-2 align-middle">
                                @if ($user->role_id == 1)
                                    <span class="inline-block px-2 py-0.5 bg-green-600 text-white rounded text-xs font-semibold">Admin</span>
                                @elseif ($user->role_id == 2)
                                    <span class="inline-block px-2 py-0.5 bg-sky-500 text-white rounded text-xs font-semibold">Staff</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 bg-gray-400 text-white rounded text-xs font-semibold">Unknown</span>
                                @endif
                            </td>

                            <td class="border border-gray-300 text-center px-3 py-2 align-middle">
                                <a href="#" class="inline-flex items-center justify-center w-8 h-8 text-blue-600 hover:text-blue-800 rounded-md hover:bg-blue-100" aria-label="Edit User">
                                    <i class="ti ti-pencil text-lg"></i>
                                </a>
                            </td>
                            <td class="border border-gray-300 text-center px-3 py-2 align-middle">
                                <form action="{{ route('roles.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user {{ $user->name }}?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-8 h-8 text-red-600 hover:text-red-800 rounded-md hover:bg-red-100" aria-label="Hapus User">
                                        <i class="ti ti-trash text-lg"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('script')
<script>
    $('#daftar_user').DataTable({
        responsive: true,
        scrollY: "640px",
        scrollX: true,
        autoWidth: false,
        pageLength: 50,
        lengthMenu: [[50, 100], [50, 100]],
        columns: [
            { width: '6px' },
            null,
            null,
            { width: '6px' },
            { width: '6px' },
            { width: '10px' },
            { width: '4px' },
            { width: '4px' },
        ]
    });
</script>
@endpush
@endsection
