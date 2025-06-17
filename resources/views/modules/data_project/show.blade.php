@extends('layouts.app')
@php
    $user = Auth::user();
@endphp
@section('content')
<div class="container mx-auto px-4 py-16 max-w-4xl">
    <nav class="text-sm text-gray-500 mb-10" aria-label="Breadcrumb">
        <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
            <span> Admin | <a href="{{ route($user->role->name . '.projects.index') }}" class="hover:underline hover:text-gray-700"> Projects</a></span>
            <i class="fas fa-chevron-right text-[#3B82F6]"></i>
            <span class="text-[#3B82F6] font-semibold"> Detail </span>
        </div>
    </nav>
    <div class="bg-white rounded-3xl shadow-xl border border-gray-200 transition hover:shadow-2xl p-8 md:p-10">
        <div class="flex items-center justify-between mb-8 border-b pb-6">
            <div>
                <h3 class="uppercase text-2xl md:text-xl font-bold text-gray-900">{{ $project->name }}</h3>
                <p class="text-sm text-gray-500">Detail produk perencanaan</p>
            </div>
            <div>
                <a href="{{ route($user->role->name . '.projects.edit', $project->id) }}"
                   class="inline-flex items-center px-4 py-2 rounded-full bg-black text-white text-sm font-medium hover:bg-gray-800 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.121 2.121 0 113 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                    </svg>
                    Edit
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            @if (!is_null($project->budget))
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition">
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Budget</p>
                <p class="text-2xl font-bold text-gray-800">
                    Rp {{ number_format($project->budget, 0, ',', '.') }}
                </p>
            </div>
            @endif

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition">
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Periode</p>
                <p class="text-base text-gray-700">
                    {{ \Carbon\Carbon::parse($project->start_date)->format('d M Y') }} – {{ \Carbon\Carbon::parse($project->end_date)->format('d M Y') }}
                </p>

                @php
                    $start = \Carbon\Carbon::parse($project->start_date);
                    $end = \Carbon\Carbon::parse($project->end_date);
                    $today = \Carbon\Carbon::today();
                    $totalDuration = $start->diffInDays($end);
                    $elapsed = $start->diffInDays($today);
                    if ($today->lt($start)) {
                        $progressPercent = 0;
                    } elseif ($today->gt($end)) {
                        $progressPercent = 100;
                    } else {
                        $progressPercent = ($elapsed / $totalDuration) * 100;
                    }
                @endphp

                <div class="mt-3 h-2 rounded-full bg-gray-200 overflow-hidden">
                    <div class="h-2 bg-black rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
                </div>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition">
                <p class="text-xs font-semibold text-gray-500 uppercase mb-1">Status</p>
                @php
                    $status = strtolower($project->status);
                    $statusClass = match ($status) {
                        'belum dimulai' => 'bg-gray-500',
                        'sedang berjalan' => 'bg-green-600',
                        'selesai' => 'bg-blue-600',
                        default => 'bg-gray-300',
                    };
                @endphp
                <span class="inline-block text-sm text-white {{ $statusClass }} rounded-full px-3 py-1 font-medium">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
        </div>

        <div class="bg-white border border-gray-100 rounded-xl p-6 shadow-sm">
            <p class="text-sm font-semibold text-gray-500 uppercase mb-4">Deskripsi</p>
            <div class="prose prose-sm text-gray-700 max-w-none">
                {!! $project->description !!}
            </div>
        </div>

        <div class="mt-8 flex justify-between items-center">
            <a href="{{ route($user->role->name . '.projects.index') }}"
               class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-black transition">
                <svg class="w-4 h-4 mr-2" stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali ke daftar
            </a>
        </div>
    </div>
</div>
@endsection
