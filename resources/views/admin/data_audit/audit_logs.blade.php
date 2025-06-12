@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6 mt-10">
    <form method="GET" action="{{ route('audit_logs.index') }}" class="mb-6">
        <div class="flex flex-wrap gap-4 items-center">

            <input
                type="text"
                name="user"
                value="{{ request('user') }}"
                placeholder="User name"
                class="flex-grow min-w-[180px] border border-gray-400 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:border-gray-600"
                autocomplete="off"
            >

            <select
                name="action"
                class="border border-gray-400 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:border-gray-600"
            >
                <option value="" selected>-- Action --</option>
                <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Created</option>
                <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Updated</option>
                <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Deleted</option>
                <option value="login" {{ request('action') == 'login' ? 'selected' : '' }}>Login</option>
                <option value="logout" {{ request('action') == 'logout' ? 'selected' : '' }}>Logout</option>
            </select>

            <input
                type="date"
                name="date_from"
                value="{{ request('date_from') }}"
                class="border border-gray-400 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:border-gray-600"
                placeholder="Date from"
            >

            <input
                type="date"
                name="date_to"
                value="{{ request('date_to') }}"
                class="border border-gray-400 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-600 focus:border-gray-600"
                placeholder="Date to"
            >

            <div class="flex gap-2">
                <button
                    type="submit"
                    class="bg-gray-800 hover:bg-gray-900 text-white font-semibold px-5 py-2 rounded-md transition"
                >
                    Filter
                </button>
                <a
                    href="{{ route('audit_logs.index') }}"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-5 py-2 rounded-md transition"
                >
                    Reset
                </a>
            </div>
        </div>
    </form>

    <div class="overflow-x-auto rounded-lg shadow border border-gray-300">
        <table class="min-w-full divide-y divide-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">User</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Action</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Table</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Record ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Changes</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-600 uppercase tracking-wider">Date</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($logs as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 whitespace-nowrap font-semibold text-gray-700">{{ $log->id }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-800">{{ $log->user ? $log->user->name : 'System' }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @php
                                $color = match($log->action) {
                                    'created' => 'bg-gray-300 text-gray-800',
                                    'updated' => 'bg-gray-200 text-gray-800',
                                    'deleted' => 'bg-gray-400 text-gray-900',
                                    'login'   => 'bg-gray-300 text-gray-800',
                                    'logout'  => 'bg-gray-200 text-gray-800',
                                    default   => 'bg-gray-200 text-gray-800',
                                };
                            @endphp
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $color }} capitalize">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-600">{{ $log->table_name }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $log->record_id }}</td>
                        <td class="px-4 py-3 whitespace-pre-wrap max-w-xl overflow-auto text-xs font-mono whitespace-pre-line" style="max-height: 140px;">
                            {{ json_encode($log->changes, JSON_PRETTY_PRINT) }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-gray-600 text-sm">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-400 italic">No audit logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $logs->withQueryString()->links() }}
    </div>
</div>
@endsection
