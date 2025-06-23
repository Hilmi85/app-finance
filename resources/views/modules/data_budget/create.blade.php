@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow">
    <h2 class="text-xl font-bold mb-4">Buat Budget Baru</h2>

    <!-- Tabs -->
    <div class="mb-4 flex space-x-4 border-b">
        <button onclick="toggleForm('internal')" class="tab-btn text-sm font-medium px-4 py-2 border-b-2 border-blue-600 text-blue-600">Proyek Internal</button>
        <button onclick="toggleForm('client')" class="tab-btn text-sm font-medium px-4 py-2 text-gray-600 hover:text-blue-600">Proyek Client</button>
    </div>

    <!-- Form Internal Project -->
    <form action="{{ route(Auth::user()->role->name . '.budgets.store') }}" method="POST" id="form-internal">
        @csrf
        <input type="hidden" name="type" value="project">
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Pilih Proyek Internal</label>
            <select name="project_id" class="w-full border rounded px-3 py-2">
                <option value="">-- Pilih Proyek --</option>
                @foreach($internalProjects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        @include('modules.data_budget._form_fields')

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan</button>
    </form>
    
    
    
    <!-- Form Client Project Request -->
    <form action="{{ route(Auth::user()->role->name . '.budgets.store') }}" method="POST" id="form-client" class="hidden">
        @csrf
        <input type="hidden" name="type" value="project_request">
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Pilih Request dari Client</label>
<select name="project_request_id" id="projectSelect">
    @foreach ($clientProjectModels as $client)
        <option 
            value="{{ $client->id }}"
            data-remaining="{{ $client->remainingBudget() }}">
            {{ $client->title }} - Sisa saldo: Rp{{ number_format($client->remainingBudget(), 0, ',', '.') }}
        </option>
    @endforeach
</select>

<div id="remaining-budget-info"></div>

        </div>

        @include('modules.data_budget._form_fields')

        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Simpan</button>
    </form>
</div>

<script>
document.querySelector('select[name="project_request_id"]').addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const infoBox = document.getElementById('remaining-budget-info');
    const saldo = Number(selectedOption.dataset.remaining || 0).toLocaleString('id-ID');
    infoBox.textContent = 'Sisa saldo: Rp' + saldo;
});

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
