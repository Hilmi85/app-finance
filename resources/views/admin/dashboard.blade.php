{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex-1 transition-all duration-300 ease-in-out overflow-y-auto h-screen scrollbar-hide">
  <!-- konten dashboard (sama seperti yang sudah ada di file Dashboard.blade.php mu) -->
  <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-[#F9FAFC] text-[#1E293B] font-['Inter',sans-serif] scrollbar-hide">
    {{-- Breadcrumb --}}
    <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
      <span> Admin | Dashboard </span>
      <i class="fas fa-chevron-right text-[#3B82F6]"></i>
      <span class="text-[#3B82F6] font-semibold">Dashboard</span>
    </div>

    {{-- Heading --}}
    <h2 class="font-semibold text-[#1E293B] mb-4">Dashboard</h2>

    {{-- Top cards row --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-6">
      {{-- Upgrade plan card --}}
      <div class="md:col-span-4 rounded-lg p-5 text-white font-semibold bg-gradient-to-tr from-[#3B82F6] to-[#4338CA] relative">
        <h3 class="text-lg leading-snug mb-4">
          Upgrade your plan for<br />Great experience
        </h3>
        <button class="bg-[#EF4444] px-4 py-1 rounded text-sm font-semibold hover:bg-[#dc2626] transition">
          Upgrade Now
        </button>
        <img
          src="https://storage.googleapis.com/a1aa/image/89f72b82-3175-4c25-71bf-7abf8c4ed4ab.jpg"
          alt="Upgrade Illustration"
          class="absolute bottom-0 right-0 w-28 h-20 object-contain select-none pointer-events-none"
        />
      </div>

      {{-- Balance card --}}
      <div class="md:col-span-4 bg-white rounded-lg p-5 shadow-sm relative">
        <div class="flex justify-between items-center mb-2">
          <div class="font-semibold text-sm text-[#475569]">Balance</div>
          <div class="flex items-center space-x-2">
            <img src="https://storage.googleapis.com/a1aa/image/663a3a66-b55d-492f-a468-951a2d111277.jpg" alt="Mastercard" class="w-6 h-4 object-contain" />
            <span class="text-xs font-semibold text-[#475569]">xx25</span>
            <i class="fas fa-chevron-down text-[#94A3B8] text-xs"></i>
          </div>
        </div>
        <div class="text-3xl font-bold mb-1">122.5692.00 BTC</div>
        <div class="flex items-center text-xs text-[#94A3B8] mb-4">
          <i class="fas fa-arrow-up text-[#22C55E] mr-1"></i>
          <span class="text-[#22C55E] font-semibold mr-1">11.1%</span>
          <span>Outstanding balance boost</span>
        </div>
        <div class="flex space-x-3">
          <button class="text-[#3B82F6] text-xs font-semibold border border-[#3B82F6] rounded px-3 py-1 hover:bg-[#DBEAFE] transition">Transfer</button>
          <button class="text-[#EF4444] text-xs font-semibold border border-[#FCA5A5] rounded px-3 py-1 hover:bg-[#FCA5A5] transition">Request</button>
        </div>
        <img src="https://storage.googleapis.com/a1aa/image/cda4b804-9081-48f5-dc59-ec3532e166f6.jpg" alt="World Map" class="absolute top-0 right-0 w-28 h-20 object-contain opacity-20 pointer-events-none select-none" />
      </div>

      {{-- Revenue and Orders --}}
      <div class="md:col-span-4 grid grid-cols-2 gap-4">
        @php
          $cards = [
            ['label'=>'Total Revenue', 'value'=>'$8365.00','icon'=>'fas fa-dollar-sign','color'=>'#94A3B8'],
            ['label'=>'New Order','value'=>'722','icon'=>'fas fa-shopping-cart','color'=>'#94A3B8'],
            ['label'=>'Sessions','value'=>'181','icon'=>'fas fa-coins','color'=>'#FBBF24'],
            ['label'=>'Avg. Order Value','value'=>'$1025.50','icon'=>'fas fa-gem','color'=>'#F43F5E'],
          ];
        @endphp
        @foreach($cards as $card)
          <div class="bg-white rounded-lg p-4 shadow-sm text-xs font-semibold text-[#475569] relative">
            <div class="uppercase mb-1">{{ $card['label'] }}</div>
            <div class="text-xl font-bold mb-1">{{ $card['value'] }}</div>
            <button aria-label="{{ $card['label'] }} details" class="absolute top-4 right-4 border rounded p-1 text-[{{ $card['color'] }}] border-[{{ $card['color'] }}] hover:bg-gray-100 transition">
              <i class="{{ $card['icon'] }}"></i>
            </button>
            <img src="https://storage.googleapis.com/a1aa/image/13b94515-22c4-4c83-7121-1454138d86cd.jpg" alt="Decoration" class="absolute top-0 right-0 w-20 h-10 object-contain pointer-events-none select-none" />
          </div>
        @endforeach
      </div>
    </div>

    {{-- Bottom sections --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">

  {{-- Monthly Report --}}
  <section class="md:col-span-7 bg-white rounded-lg p-4 shadow-sm select-none flex flex-col">
    <div class="flex justify-between items-center mb-4">
      <h3 class="font-semibold text-sm text-[#1E293B]">Monthly Report</h3>
      <button class="flex items-center space-x-2 text-xs text-[#475569] border border-[#CBD5E1] rounded px-3 py-1 hover:bg-[#F1F5F9] transition">
        <i class="fas fa-calendar-alt"></i>
        <span>This Month</span>
        <i class="fas fa-chevron-down"></i>
      </button>
    </div>
    <div class="flex-grow relative w-full">
      <canvas id="reportChart" class="!w-full !h-full"></canvas>
    </div>
  </section>

  <!-- Tambahkan di HEAD jika Chart.js belum dimuat -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Section Cash Flow -->
<section class="md:col-span-3 bg-white rounded-lg p-4 shadow-sm select-none flex flex-col justify-between">
  <div>
    <div class="flex justify-between items-center mb-4">
      <h3 class="font-semibold text-sm text-[#1E293B]">Cash Flow</h3>
      <button class="flex items-center space-x-1 text-xs text-[#475569] border border-[#CBD5E1] rounded px-3 py-1 hover:bg-[#F1F5F9] transition">
        <i class="fas fa-calendar-alt"></i>
        <span>Weekly</span>
        <i class="fas fa-chevron-down"></i>
      </button>
    </div>

    <div class="flex flex-col items-center">
      <!-- Real Doughnut Chart -->
      <div class="relative w-full h-56 mb-4">
        <canvas id="cashflowChart" class="!w-full !h-full"></canvas>
      </div>

      <!-- Legend -->
      <div class="flex justify-between w-full text-xs text-[#475569] font-semibold mb-4">
        <div class="text-center">
          <div>INCOME</div>
          <div class="text-[#1E293B]">76%</div>
        </div>
        <div class="text-center">
          <div>EXPENSE</div>
          <div class="text-[#475569]">23%</div>
        </div>
        <div class="text-center">
          <div>OTHER</div>
          <div class="text-[#94A3B8]">1%</div>
        </div>
      </div>
    </div>
  </div>

  <div class="bg-[#E0E7FF] rounded-lg p-3 text-xs text-[#475569] text-center mt-4">
    <i class="fas fa-sun text-[#4338CA] mb-1"></i>
    <div>
      You have $1.53 remaining found over ...
      <a class="text-[#3B82F6] underline" href="#">View Details</a>
    </div>
  </div>
</section>




  {{-- Exchange Rate --}}
  <section class="md:col-span-2 bg-white rounded-lg p-4 shadow-sm select-none flex flex-col max-h-[440px] overflow-y-auto">
    <h3 class="font-semibold text-sm text-[#1E293B] mb-4">Exchange Rate</h3>
    <ul class="space-y-3 text-xs text-[#475569]">
      @php
        $rates = [
          ['country'=>'USA', 'flag'=>'us', 'rate'=>'0.835230','change'=>'1.10%','color'=>'#22C55E'],
          ['country'=>'Spain','flag'=>'es','rate'=>'0.896532','change'=>'0.91%','color'=>'#22C55E'],
          ['country'=>'France','flag'=>'fr','rate'=>'0.875433','change'=>'0.11%','color'=>'#EF4444'],
          ['country'=>'Germany','flag'=>'de','rate'=>'0.795621','change'=>'0.85%','color'=>'#22C55E'],
          ['country'=>'Bahamas','flag'=>'bs','rate'=>'0.845236','change'=>'0.22%','color'=>'#EF4444'],
          ['country'=>'Japan','flag'=>'jp','rate'=>'0.743298','change'=>'0.72%','color'=>'#22C55E'],
          ['country'=>'Italy','flag'=>'it','rate'=>'0.823541','change'=>'0.05%','color'=>'#EF4444'],
        ];
      @endphp
      @foreach ($rates as $r)
        <li class="flex items-center space-x-2">
          <img src="https://flagcdn.com/{{ $r['flag'] }}.svg" class="w-5 h-5 rounded-sm" alt="{{ $r['country'] }} Flag" />
          <span class="flex-1">{{ $r['country'] }}</span>
          <span>{{ $r['rate'] }}</span>
          <span class="text-[{{ $r['color'] }}] text-[10px] font-semibold ml-2">{{ $r['change'] }}</span>
        </li>
      @endforeach
    </ul>

    <div class="mt-6 grid grid-cols-2 gap-2 text-[10px] text-[#94A3B8] font-semibold">
      <div class="border border-[#E2E8F0] rounded px-2 py-1 text-center">HIGHER RATE</div>
      <div class="border border-[#E2E8F0] rounded px-2 py-1 text-center">LOWER RATE</div>
    </div>
  </section>

  {{-- Recent Transactions --}}
  <section class="md:col-span-12 bg-white rounded-lg p-5 shadow-sm select-none">
    <div class="flex justify-between items-center mb-4">
      <h3 class="font-semibold text-sm text-[#1E293B]">Recent Transactions</h3>
      <button class="flex items-center space-x-1 text-xs text-[#475569] border border-[#CBD5E1] rounded px-3 py-1 hover:bg-[#F1F5F9] transition">
        <i class="fas fa-history"></i>
        <span>View All</span>
      </button>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full text-xs text-left text-[#475569]">
        <thead class="text-[#94A3B8] uppercase border-b border-[#E2E8F0]">
          <tr>
            <th class="py-2 px-4">Name</th>
            <th class="py-2 px-4">Type</th>
            <th class="py-2 px-4">Amount</th>
            <th class="py-2 px-4">Date</th>
            <th class="py-2 px-4 text-right">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-[#F1F5F9]">
          @php
            $transactions = [
              ['name'=>'John Doe', 'type'=>'Payment', 'amount'=>'+$1,200.00', 'date'=>'Jun 3, 2025', 'status'=>'Completed'],
              ['name'=>'Acme Inc.', 'type'=>'Invoice', 'amount'=>'-$650.00', 'date'=>'Jun 2, 2025', 'status'=>'Pending'],
              ['name'=>'Jane Smith', 'type'=>'Transfer', 'amount'=>'+$400.00', 'date'=>'Jun 1, 2025', 'status'=>'Completed'],
              ['name'=>'Tesla Inc.', 'type'=>'Refund', 'amount'=>'-$130.00', 'date'=>'May 30, 2025', 'status'=>'Failed'],
            ];

            $statusColors = [
              'Completed' => 'bg-green-100 text-green-700',
              'Pending'   => 'bg-yellow-100 text-yellow-700',
              'Failed'    => 'bg-red-100 text-red-700',
            ];
          @endphp
          @foreach ($transactions as $trx)
            <tr class="hover:bg-[#F9FAFC] transition">
              <td class="py-2 px-4 font-semibold">{{ $trx['name'] }}</td>
              <td class="py-2 px-4">{{ $trx['type'] }}</td>
              <td class="py-2 px-4 font-bold {{ str_contains($trx['amount'], '+') ? 'text-green-500' : 'text-red-500' }}">
                {{ $trx['amount'] }}
              </td>
              <td class="py-2 px-4">{{ $trx['date'] }}</td>
              <td class="py-2 px-4 text-right">
                <span class="px-2 py-1 rounded text-[10px] font-semibold {{ $statusColors[$trx['status']] ?? 'bg-gray-100 text-gray-700' }}">
                  {{ $trx['status'] }}
                </span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

    </div>

  </main>
</div>

@include('layouts.footer')
@endsection
