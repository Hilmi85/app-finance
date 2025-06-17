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

    <!-- Top cards row -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-6">

        <!-- Company Financial Overview Card -->
        <div class="md:col-span-4 rounded-2xl p-6 text-white font-semibold bg-gradient-to-br from-[#3B82F6] via-[#6366F1] to-[#4338CA] relative overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
        <div class="z-10 relative">
            <h3 class="text-2xl font-bold leading-snug mb-4 drop-shadow-md">
            Financial Dashboard<br />
            At a Glance
            </h3>
            <p class="text-sm text-[#E0E7FF] mb-5 leading-relaxed">
            Monitor key financial metrics, review real-time reports, and stay in control of your business performance.
            </p>
            <button class="bg-[#10B981] px-5 py-2 rounded-lg text-sm font-bold hover:bg-[#059669] transition-all shadow-md hover:shadow-lg">
            View Reports
            </button>
        </div>

        <!-- Decorative Finance Illustration Background -->
        <img
            src="https://img.freepik.com/free-vector/financial-profit-growth-graph-illustration_33099-2587.jpg?w=740&t=st=1717560000~exp=1717560600~hmac=0e4d1dc3a01c150bd74e4e9b24372de26e0d64f47b82cfdfdb9c2e0c1722798b"
            alt="Financial Growth Illustration"
            class="absolute bottom-0 right-0 w-36 h-28 object-contain opacity-10 pointer-events-none select-none"
        />
        </div>

        <!-- Balance Card -->
        <div class="md:col-span-4 bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 relative overflow-hidden">
            <!-- Header -->
            <div class="flex justify-between items-center mb-4">
                <div class="font-semibold text-sm text-[#475569] tracking-wide">💼 Account Balance</div>
                <div class="flex items-center gap-2">
                <img src="https://storage.googleapis.com/a1aa/image/663a3a66-b55d-492f-a468-951a2d111277.jpg" alt="Mastercard" class="w-6 h-4 object-contain" />
                <span class="text-xs font-semibold text-[#475569]">••25</span>
                <i class="fas fa-chevron-down text-[#94A3B8] text-xs"></i>
                </div>
            </div>

            <!-- Balance -->
            <div class="text-4xl font-extrabold text-[#1E293B] mb-2 tracking-tight">
                122.5692.00 <span class="text-[#64748B] text-xl font-medium">BTC</span>
            </div>

            <!-- Trend Info -->
            <div class="flex items-center text-sm text-[#94A3B8] mb-5">
                <i class="fas fa-arrow-up text-[#22C55E] mr-2"></i>
                <span class="text-[#22C55E] font-semibold mr-1">11.1%</span>
                <span class="italic">Growth this week</span>
            </div>

            <!-- Buttons -->
            <div class="flex space-x-4">
                <button class="flex-1 text-sm font-semibold text-[#3B82F6] border border-[#3B82F6] rounded-lg py-2 hover:bg-[#EFF6FF] transition duration-200">
                <i class="fas fa-paper-plane mr-1"></i> Transfer
                </button>
                <button class="flex-1 text-sm font-semibold text-[#EF4444] border border-[#FCA5A5] rounded-lg py-2 hover:bg-[#FEE2E2] transition duration-200">
                <i class="fas fa-hand-holding-usd mr-1"></i> Request
                </button>
            </div>

            <!-- Background Decoration -->
            <img
                src="https://img.freepik.com/free-vector/credit-card-concept-illustration_114360-2006.jpg?w=740&t=st=1717560400~exp=1717561000~hmac=fcc215e0a8d07a18cd3ae74c1b29149eb6cf6e0e4c82f347ee16bead378db0e8"
                alt="Finance Illustration"
                class="absolute -bottom-2 -right-4 w-40 h-auto opacity-10 pointer-events-none select-none"
            />
        </div>

        <!-- Revenue and Orders Cards -->
        <div class="md:col-span-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
    @php
        $cards = [
            ['label' => 'Total Revenue', 'value' => '$8365', 'icon' => 'fas fa-dollar-sign', 'color' => '#3B82F6', 'bg' => 'from-blue-100 to-white'],
            ['label' => 'New Order', 'value' => '722', 'icon' => 'fas fa-shopping-cart', 'color' => '#10B981', 'bg' => 'from-emerald-100 to-white'],
            ['label' => 'Sessions', 'value' => '181', 'icon' => 'fas fa-coins', 'color' => '#FBBF24', 'bg' => 'from-yellow-100 to-white'],
            ['label' => 'Avg. Order Value', 'value' => '$1025', 'icon' => 'fas fa-gem', 'color' => '#F43F5E', 'bg' => 'from-pink-100 to-white'],
        ];
    @endphp

    @foreach ($cards as $card)
        <div class="bg-gradient-to-br {{ $card['bg'] }} rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 relative overflow-hidden">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <div class="uppercase text-[10px] text-[#64748B] tracking-widest mb-5">{{ $card['label'] }}</div>
                    <div class="text-2xl font-extrabold text-[#1E293B] mt-1">{{ $card['value'] }}</div>
                </div>
                <div class="flex items-center justify-center w-9 h-9 rounded-full bg-white shadow transition hover:bg-opacity-80"
                     style="color: {{ $card['color'] }}; border: 1px solid {{ $card['color'] }};">
                    <i class="{{ $card['icon'] }}"></i>
                </div>
            </div>
            <img src="https://img.icons8.com/fluency/48/graph-report.png"
                 class="absolute bottom-2 right-2 w-8 h-8 opacity-10 pointer-events-none select-none"
                 alt="Chart decoration" />
        </div>
    @endforeach
        </div>

    </div>

    {{-- Middle sections --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-5">

        {{-- Monthly Report --}}
        <section class="md:col-span-6 bg-white rounded-2xl p-6 shadow-md select-none flex flex-col min-h-[440px] overflow-y-auto scrollbar-hide">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-semibold text-lg text-[#1E293B]">Monthly Report</h3>
                <div class="relative inline-block text-left">
                    <button id="dropdownBtn" type="button"
                        class="inline-flex justify-center items-center space-x-2 text-sm text-[#475569] border border-[#CBD5E1] rounded-lg px-4 py-2 hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition"
                        aria-expanded="false" aria-haspopup="true">
                        <i class="fas fa-calendar-alt"></i>
                        <span id="selectedOption">This Month</span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>

                    <!-- Dropdown menu -->
                    <div id="dropdownMenu"
                        class="origin-top-right absolute right-0 mt-2 w-40 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none opacity-0 pointer-events-none transition-opacity duration-200 z-10">
                        <div class="py-1">
                            <button class="block w-full text-left px-4 py-2 text-sm text-[#475569] hover:bg-blue-100 hover:text-blue-700" data-value="Today">Today</button>
                            <button class="block w-full text-left px-4 py-2 text-sm text-[#475569] hover:bg-blue-100 hover:text-blue-700" data-value="Last Week">Last Week</button>
                            <button class="block w-full text-left px-4 py-2 text-sm text-[#475569] hover:bg-blue-100 hover:text-blue-700" data-value="Last Month">Last Month</button>
                            <button class="block w-full text-left px-4 py-2 text-sm text-[#475569] hover:bg-blue-100 hover:text-blue-700" data-value="This Year">This Year</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex-grow relative w-full h-[320px]">
                <canvas id="reportChart" class="absolute top-0 left-0 w-full h-full"></canvas>
            </div>
        </section>

        <!-- Section Cash Flow -->
        <section class="md:col-span-3 bg-white rounded-2xl p-6 shadow-md select-none flex flex-col justify-between h-[440px] overflow-y-auto scrollbar-hide">
        <div>
            <div class="flex justify-between items-center mb-6">
            <h3 class="font-semibold text-lg text-[#1E293B]">Cash Flow</h3>
            <div class="relative inline-block text-left">
                <button id="cashflowDropdownBtn" type="button"
                class="inline-flex justify-center items-center space-x-2 text-sm text-[#475569] border border-[#CBD5E1] rounded-lg px-4 py-2 hover:bg-[#F1F5F9] focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 transition"
                aria-expanded="false" aria-haspopup="true">
                <i class="fas fa-calendar-alt"></i>
                <span id="cashflowSelectedOption">Weekly</span>
                <i class="fas fa-chevron-down text-xs"></i>
                </button>

                <!-- Dropdown menu -->
                <div id="cashflowDropdownMenu"
                class="origin-top-right absolute right-0 mt-2 w-40 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none opacity-0 pointer-events-none transition-opacity duration-200 z-10">
                <div class="py-1">
                    <button
                    class="block w-full text-left px-4 py-2 text-sm text-[#475569] hover:bg-blue-100 hover:text-blue-700 focus:bg-blue-100 focus:text-blue-700 transition"
                    data-value="Today">Today</button>
                    <button
                    class="block w-full text-left px-4 py-2 text-sm text-[#475569] hover:bg-blue-100 hover:text-blue-700 focus:bg-blue-100 focus:text-blue-700 transition"
                    data-value="Weekly">Weekly</button>
                    <button
                    class="block w-full text-left px-4 py-2 text-sm text-[#475569] hover:bg-blue-100 hover:text-blue-700 focus:bg-blue-100 focus:text-blue-700 transition"
                    data-value="Monthly">Monthly</button>
                    <button
                    class="block w-full text-left px-4 py-2 text-sm text-[#475569] hover:bg-blue-100 hover:text-blue-700 focus:bg-blue-100 focus:text-blue-700 transition"
                    data-value="Yearly">Yearly</button>
                </div>
                </div>
            </div>
            </div>

            <div class="flex flex-col items-center">
            <!-- Real Doughnut Chart -->
            <div class="relative w-full h-56 mb-6 ">
                <canvas id="cashflowChart" class="!w-full !h-full rounded-xl shadow-inner"></canvas>
            </div>

            <!-- Legend -->
            <div class="flex justify-between w-full text-xs text-[#475569] font-semibold mb-6">
                <div class="text-center">
                <div class="uppercase tracking-wide text-[#94A3B8]">Income</div>
                <div class="text-[#1E293B] text-lg">76%</div>
                <div class="w-4 h-1 mt-1 rounded-full bg-green-500 mx-auto"></div>
                </div>
                <div class="text-center">
                <div class="uppercase tracking-wide text-[#94A3B8]">Expense</div>
                <div class="text-[#475569] text-lg">23%</div>
                <div class="w-4 h-1 mt-1 rounded-full bg-red-500 mx-auto"></div>
                </div>
                <div class="text-center">
                <div class="uppercase tracking-wide text-[#94A3B8]">Other</div>
                <div class="text-[#94A3B8] text-lg">1%</div>
                <div class="w-4 h-1 mt-1 rounded-full bg-gray-400 mx-auto"></div>
                </div>
            </div>
            </div>
        </div>

        <div class="bg-[#E0E7FF] rounded-lg p-4 text-xs text-[#475569] text-center mt-4 flex flex-col items-center space-y-2">
            <i class="fas fa-sun text-[#4338CA] text-xl"></i>
            <div>
            You have <span class="font-semibold">$1.53</span> remaining funds over your period.
            <a class="text-[#3B82F6] underline ml-1" href="#">View Details</a>
            </div>
        </div>
        </section>

        {{-- Exchange Rate --}}
        <section class="md:col-span-3 bg-white rounded-2xl p-6 shadow-md hover:shadow-lg transition-all duration-300 select-none flex flex-col max-h-[440px] overflow-y-auto relative scrollbar-hide ">
        <h3 class="text-base font-bold text-[#1E293B] mb-5 flex items-center space-x-2">
            <i class="fas fa-exchange-alt text-[#3B82F6]"></i>
            <span>Exchange Rates Overview</span>
        </h3>

        <ul class="space-y-4 text-sm text-[#475569]">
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
            <li class="flex justify-between items-center px-3 py-2 bg-[#F8FAFC] rounded-lg shadow-sm hover:bg-[#EFF6FF] transition">
                <div class="flex items-center space-x-2">
                <img src="https://flagcdn.com/{{ $r['flag'] }}.svg" class="w-5 h-5 rounded-sm shadow" alt="{{ $r['country'] }} Flag" />
                <span class="font-semibold">{{ $r['country'] }}</span>
                </div>
                <div class="text-right">
                <div class="font-bold text-[#1E293B]">{{ $r['rate'] }}</div>
                <div class="text-[{{ $r['color'] }}] text-xs font-semibold">{{ $r['change'] }}</div>
                </div>
            </li>
            @endforeach
        </ul>

        <div class="mt-6 grid grid-cols-2 gap-3 text-[10px] text-[#64748B] font-bold">
            <div class="border border-[#CBD5E1] rounded-full px-3 py-1 text-center bg-[#F0FDF4] text-[#15803D]">HIGHER RATE</div>
            <div class="border border-[#CBD5E1] rounded-full px-3 py-1 text-center bg-[#FEF2F2] text-[#B91C1C]">LOWER RATE</div>
        </div>

        <!-- Decorative Background -->
        <img
            src="https://img.freepik.com/free-vector/foreign-exchange-concept-illustration_114360-7292.jpg?w=740&t=st=1717560000~exp=1717560600~hmac=8f4e3db6ac2646ae68c3c1ac3f879e80b857bfc07df1b1cc603e9cdd5f7865fc"
            alt="Exchange Illustration"
            class="absolute -bottom-4 -right-4 w-32 h-auto opacity-10 pointer-events-none select-none"
        />
        </section>

    </div>

    {{-- Bottom sections --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 shadow-lg">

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

    @include('layouts.footer')
  </main>
</div>

@endsection
