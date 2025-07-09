@extends('layouts.app')
@php
    $user = Auth::user();
@endphp

@section('content')
    <div class="container mx-auto px-6 py-10 max-w-4xl mb-20">
        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-5" aria-label="Breadcrumb">
            <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
                <span> Admin | <a href="{{ route($user->role->name . '.projects.index') }}" class="hover:underline hover:text-gray-700">Projects</a></span>
                <i class="fas fa-chevron-right text-[#3B82F6]"></i>
                <span class="text-[#3B82F6] font-semibold">Detail</span>
            </div>
        </nav>

        <!-- Title -->
        <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
            <i class="fas fa-clipboard-list text-blue-500"></i> Detail Project
        </h2>

        <!-- Detail Table -->
        <div class="bg-white rounded-lg shadow ring-1 ring-gray-200 overflow-hidden">
            <table class="table-auto w-full text-sm text-left text-gray-700 border">
                <tbody>
                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50 w-48">Name Project</th>
                        <td class="px-6 py-3">{{ $project->name }}</td>
                    </tr>

                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Description</th>
                        <td class="px-6 py-3 prose prose-sm max-w-none">{!! $project->description !!}</td>
                    </tr>

                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">Start Date</th>
                        <td class="px-6 py-3">{{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }}</td>
                    </tr>

                    <tr class="border-b">
                        <th class="px-6 py-3 font-medium bg-gray-50">End Date</th>
                        <td class="px-6 py-3">{{ \Carbon\Carbon::parse($project->end_date)->format('d M Y') }}</td>
                    </tr>

                    <tr class="border-b">
                        @php
                            $status = strtolower($project->status);
                            $statusColor = match($status) {
                                'belum dimulai' => 'text-gray-600',
                                'sedang berjalan' => 'text-green-600',
                                'selesai' => 'text-blue-600',
                                default => 'text-gray-500',
                            };
                        @endphp
                        <th class="px-6 py-3 font-medium bg-gray-50">Status</th>
                        <td class="px-6 py-3 font-semibold capitalize {{ $statusColor }}">
                            {{ $project->status }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Actions -->
        <div class="mt-6 flex justify-end">
            <div class="flex flex-row gap-2 sm:gap-3">
                <a href="{{ route($user->role->name . '.projects.index') }}"
                    class="inline-flex items-center justify-center px-3 py-1.5 rounded-full border border-gray-900 text-gray-900 text-xs sm:text-sm font-semibold hover:bg-gray-100 transition">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
                <a href="{{ route($user->role->name . '.projects.edit', $project->id) }}"
                    class="inline-flex items-center bg-gray-900 text-white px-3 py-1.5 text-xs sm:text-sm rounded-full font-semibold hover:bg-gray-700 transition">
                    <i class="fas fa-pen mr-2"></i> Edit
                </a>
            </div>
        </div>
    </div>

    <div class="mt-16 sm:mt-20 lg:mt-24">
        @include('layouts.footer')
    </div>
@endsection
