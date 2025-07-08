@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 py-12 max-w-6xl">
    <h2 class="text-lg font-bold text-slate-800 mb-4">Budget Internal (Proyek Perusahaan)</h2>

    @include('modules.data_budget._budget_table', [
        'budgets' => $internalBudgets,
        'type' => 'internal'
    ])

    <h2 class="text-lg font-bold text-slate-800 mt-10 mb-4">Budget Client / Request (Proyek dari Client)</h2>

    @include('modules.data_budget._budget_table', [
        'budgets' => $clientBudgets,
        'type' => 'client'
    ])
    </div>
    {{-- <pre>{{ dd($clientBudgets) }}</pre> --}}
    <div class="mt-16 sm:mt-20 lg:mt-24">
    @include('layouts.footer')
</div>

@endsection
