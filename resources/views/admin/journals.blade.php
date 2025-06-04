@extends('layouts.app')

@section('title', 'Journals')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-4">Journals</h1>

    <div class="bg-white shadow rounded-lg p-4 overflow-x-auto">
        <table class="min-w-full table-auto">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="px-4 py-2 text-left">#</th>
                    <th class="px-4 py-2 text-left">Date</th>
                    <th class="px-4 py-2 text-left">Reference</th>
                    <th class="px-4 py-2 text-left">Description</th>
                    <th class="px-4 py-2 text-left">Debit</th>
                    <th class="px-4 py-2 text-left">Credit</th>
                    <th class="px-4 py-2 text-left">Balance</th>
                </tr>
            </thead>
            <tbody>
                {{-- Contoh data statis --}}
                <tr>
                    <td class="border-t px-4 py-2">1</td>
                    <td class="border-t px-4 py-2">2025-06-01</td>
                    <td class="border-t px-4 py-2">INV-1001</td>
                    <td class="border-t px-4 py-2">Penjualan produk A</td>
                    <td class="border-t px-4 py-2">Rp 5,000,000</td>
                    <td class="border-t px-4 py-2">-</td>
                    <td class="border-t px-4 py-2">Rp 5,000,000</td>
                </tr>
                <tr>
                    <td class="border-t px-4 py-2">2</td>
                    <td class="border-t px-4 py-2">2025-06-02</td>
                    <td class="border-t px-4 py-2">BILL-2002</td>
                    <td class="border-t px-4 py-2">Pembelian bahan baku</td>
                    <td class="border-t px-4 py-2">-</td>
                    <td class="border-t px-4 py-2">Rp 3,000,000</td>
                    <td class="border-t px-4 py-2">Rp 2,000,000</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
