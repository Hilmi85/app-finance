@extends('layouts.app')
@php
    $user = Auth::user();
    $dashboardRoute = auth()->user()?->role?->name ? auth()->user()->role->name . '.dashboard' : '#';
@endphp
@section('content')
<div class="container mx-auto px-4 py-8 mt-3">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($dashboardRoute) }}" class="hover:underline hover:text-gray-700">Dashboard</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Audit Logs</span>
        </div>
    </nav>
    <div class="flex justify-between items-center mb-10">
        <h2 class="text-lg font-semibold text-slate-800">Audit Logs</h2>
    </div>
    {{-- Filter Form --}}
    <form method="GET" action="{{ route($user->role->name . '.audit_logs.index') }}" class="mb-8">
        <div class="flex flex-wrap gap-4 items-end">
            <input
                type="text"
                name="user"
                value="{{ request('user') }}"
                placeholder="User name"
                class="flex-grow min-w-[180px] border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-gray-800 focus:border-gray-800 focus:outline-none"
                autocomplete="off"
            >

            <select
                name="action"
                class="border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-gray-800 focus:border-gray-800 focus:outline-none"
            >
                <option value="">-- Action --</option>
                @foreach (['created', 'updated', 'deleted', 'login', 'logout'] as $action)
                    <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                        {{ ucfirst($action) }}
                    </option>
                @endforeach
            </select>

            <input
                type="date"
                name="date_from"
                value="{{ request('date_from') }}"
                class="border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-gray-800 focus:border-gray-800"
            >

            <input
                type="date"
                name="date_to"
                value="{{ request('date_to') }}"
                class="border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-800 focus:ring-2 focus:ring-gray-800 focus:border-gray-800"
            >

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="bg-black hover:bg-gray-900 text-white text-sm font-medium px-5 py-2 rounded-md transition"
                >
                    Filter
                </button>
                <a
                    href="{{ route($user->role->name . '.audit_logs.index') }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-medium px-5 py-2 rounded-md transition"
                >
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Table --}}
    <div class="overflow-x-auto rounded-lg shadow border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-xs uppercase text-gray-600 font-semibold tracking-wider">
                <tr>
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">User</th>
                    <th class="px-4 py-3 text-left">Action</th>
                    <th class="px-4 py-3 text-left">Table</th>
                    <th class="px-4 py-3 text-left">Record ID</th>
                    <th class="px-4 py-3 text-left">Changes</th>
                    <th class="px-4 py-3 text-left">Date</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-700">{{ $log->id }}</td>
                        <td class="px-4 py-3 text-gray-800">{{ $log->user->name ?? 'System' }}</td>
                        <td class="px-4 py-3">
                            @php
                                $color = match($log->action) {
                                    'created' => 'bg-green-100 text-green-700',
                                    'updated' => 'bg-yellow-100 text-yellow-700',
                                    'deleted' => 'bg-red-100 text-red-700',
                                    'login'   => 'bg-blue-100 text-blue-700',
                                    'logout'  => 'bg-gray-200 text-gray-800',
                                    default   => 'bg-gray-200 text-gray-800',
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $color }} capitalize">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $log->table_name }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $log->record_id }}</td>
                        <td class="px-4 py-3 whitespace-pre-wrap max-w-xl overflow-auto text-xs font-mono" style="max-height: 160px;">
                            {{ json_encode($log->changes, JSON_PRETTY_PRINT) }}
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-400 italic">No audit logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $logs->withQueryString()->links() }}
    </div>
</div>
@endsection
