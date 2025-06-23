@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">Edit Budget</h2>

    <!-- Tabs -->
    <div class="mb-4 flex space-x-4 border-b">
        <button onclick="toggleForm('internal')" class="tab-btn text-sm font-medium px-4 py-2 {{ $budget->type === 'project' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
            Proyek Internal
        </button>
        <button onclick="toggleForm('client')" class="tab-btn text-sm font-medium px-4 py-2 {{ $budget->type === 'project_request' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-600 hover:text-blue-600' }}">
            Proyek Client
        </button>
    </div>

    <!-- Internal Project Form -->
    <form action="{{ route(Auth::user()->role->name . '.budgets.update', $budget->id) }}" method="POST" id="form-internal" class="{{ $budget->type === 'project' ? '' : 'hidden' }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="type" value="project">

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Pilih Proyek Internal</label>
            <select name="project_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Pilih Proyek --</option>
                @foreach($internalProjects as $project)
                    <option value="{{ $project->id }}" {{ $budget->project_id == $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        @include('modules.data_budget._form_fields_edit', ['budget' => $budget])

        @if(Auth::user()->role->name === 'admin')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="pending" {{ $budget->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $budget->status === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ $budget->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>
        @endif

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Perbarui</button>
    </form>

    <!-- Client Project Form -->    
    <form action="{{ route(Auth::user()->role->name . '.budgets.update', $budget->id) }}" method="POST" id="form-client" class="{{ $budget->type === 'project_request' ? '' : 'hidden' }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="type" value="project_request">

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Pilih Request dari Client</label>
            <select name="project_request_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Pilih Request --</option>
                @foreach($clientProjects as $request)
                    <option value="{{ $request->id }}" {{ $budget->project_request_id == $request->id ? 'selected' : '' }}>{{ $request->title }}</option>
                @endforeach
            </select>
        </div>

        @include('modules.data_budget._form_fields_edit', ['budget' => $budget])

        @if(Auth::user()->role->name === 'admin')
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Status</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="pending" {{ $budget->status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $budget->status === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ $budget->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>
        @endif

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Perbarui</button>
    </form>

    <!-- Remaining Budget Display for Client Project -->
    @if($budget->type === 'project_request' && $budget->projectRequest)
        <div class="mt-4 p-4 bg-gray-50 border rounded">
            <h3 class="text-sm font-medium text-gray-700 mb-2">Informasi Keuangan</h3>
            <p class="text-sm">
                <span class="font-semibold">Total Dibayar:</span>
                Rp {{ number_format($budget->projectRequest->totalPaid()) }}
            </p>
            <p class="text-sm">
                <span class="font-semibold">Total Anggaran Disetujui:</span>
                Rp {{ number_format($budget->projectRequest->totalBudgetUsed()) }}
            </p>
            <p class="text-sm text-green-700 font-semibold">
                <span class="font-semibold">Sisa Budget (Net Income):</span>
                Rp {{ number_format($budget->projectRequest->remainingBudget()) }}
            </p>
        </div>
    @endif

    <!-- Approve Button -->
    @if(Auth::user()->role->name === 'admin' && $budget->status !== 'approved')
        <form action="{{ route('admin.budgets.approve', $budget->id) }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Approve Anggaran (Trigger update remaining budget)
            </button>
        </form>
    @endif
</div>

<script>
    function toggleForm(type) {
        document.getElementById('form-internal').classList.add('hidden');
        document.getElementById('form-client').classList.add('hidden');
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('border-blue-600', 'text-blue-600'));

        if (type === 'internal') {
            document.getElementById('form-internal').classList.remove('hidden');
            document.querySelectorAll('.tab-btn')[0].classList.add('border-blue-600', 'text-blue-600');
        } else {
            document.getElementById('form-client').classList.remove('hidden');
            document.querySelectorAll('.tab-btn')[1].classList.add('border-blue-600', 'text-blue-600');
        }
    }
</script>
@endsection
