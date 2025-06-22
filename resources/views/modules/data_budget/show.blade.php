@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">Detail Budget</h2>

    <div class="mb-4">
        <strong>Judul:</strong> {{ $budget->title }}
    </div>

    <div class="mb-4">
        <strong>Jumlah:</strong> Rp{{ number_format($budget->amount, 0, ',', '.') }}
    </div>

    <div class="mb-4">
        <strong>Status:</strong> 
        <span class="px-2 py-1 rounded bg-gray-200">{{ ucfirst($budget->status) }}</span>
    </div>

    <div class="mb-4">
        <strong>Dibuat oleh:</strong> {{ $budget->creator->name ?? '-' }} <br>
        <strong>Tanggal:</strong> {{ $budget->created_at->format('d M Y H:i') }}
    </div>

    @if ($budget->approver)
    <div class="mb-4">
        <strong>Disetujui oleh:</strong> {{ $budget->approver->name }} <br>
        <strong>Tanggal Disetujui:</strong> {{ $budget->updated_at->format('d M Y H:i') }}
    </div>
    @endif

    @if ($budget->type === 'project' && $budget->project)
    <div class="mb-4">
        <h3 class="font-semibold">Proyek Internal</h3>
        <p><strong>Nama Proyek:</strong> {{ $budget->project->name }}</p>
        <p><strong>Deskripsi:</strong> {{ $budget->project->description }}</p>
        <p><strong>Durasi:</strong> {{ $budget->project->start_date }} s/d {{ $budget->project->end_date }}</p>
    </div>
    @endif

    @if ($budget->type === 'project_request' && $budget->projectRequest)
    <div class="mb-4">
        <h3 class="font-semibold">Proyek Client</h3>
        <p><strong>Judul Request:</strong> {{ $budget->projectRequest->title }}</p>
        <p><strong>Deskripsi:</strong> {{ $budget->projectRequest->description }}</p>
        <p><strong>Klien:</strong> {{ $budget->projectRequest->client_name ?? '-' }}</p>
    </div>
    @endif

    <a href="{{ route(auth()->user()->role->name . '.budgets.index') }}" class="mt-4 inline-block text-blue-600 hover:underline">← Kembali ke daftar budget</a>
</div>
@endsection
