@extends('layouts.app')

@php
$user = auth()->user();
@endphp

@section('title', 'Dashboard')

@section('content')
{{-- <div class="flex-1 transition-all duration-300 ease-in-out  h-screen scrollbar-hide">
  <main class="flex-1 p-4 sm:p-6 md:p-8  bg-[#F9FAFC] text-[#1E293B] font-['Inter',sans-serif] scrollbar-hide"> --}}

<div class="">
  <main class="container p-4 sm:p-6 md:p-8 bg-[#F9FAFC] text-[#1E293B] font-['Inter', sans-serif] scrollbar-hide">
    {{-- Breadcrumb --}}
    <div class="breadcrumb flex justify-end text-[10px] sm:text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
      <span>Admin | Dashboard</span>
      <i class="fas fa-chevron-right text-[#3B82F6]"></i>
      <span class="text-[#3B82F6] font-semibold">Dashboard</span>
    </div>

    <h2 class="font-semibold text-lg sm:text-xl text-[#1E293B] mb-4">Dashboard </h2>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-6">

        {{-- Welcome Card --}}
        <div class="md:col-span-4 rounded-2xl p-4 sm:p-6 text-white font-semibold bg-gradient-to-br from-[#3B82F6] via-[#6366F1] to-[#4338CA] relative overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 group">

            <div class="relative z-10">
                <h3 class="text-2xl sm:text-3xl font-bold leading-snug mb-3 drop-shadow-md tracking-wide">
                    Selamat Datang, {{ $user->name }} 👋
                </h3>
                <p class="text-sm text-indigo-100 mb-4 leading-relaxed">
                    Anda login sebagai <span class="font-bold">{{ ucfirst($user->role->name) }}</span>. Pantau data transaksi anda secara berkala.
                </p>

                <ul class="text-sm text-indigo-100 space-y-1 mb-6">
                    <li>📈 <span class="text-indigo-50">Pendapatan Bulan Ini:</span> <strong class="text-white">Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong></li>
                    <li>📄 <span class="text-indigo-50">Tagihan Belum Dibayar:</span> <strong class="text-white">{{ $unpaidCount }}</strong></li>
                    <li>🕒 <span class="text-indigo-50">Terakhir Pembayaran:</span> <strong class="text-white">{{ $latestPaidAt ? \Carbon\Carbon::parse($latestPaidAt)->format('d M Y') : '-' }}</strong></li>
                </ul>

                <a href="{{ route($user->role->name . '.transactions.index') }}"
                class="inline-block bg-emerald-500 hover:bg-emerald-600 px-5 py-2 rounded-lg text-sm font-bold text-white shadow-md hover:shadow-lg transition duration-300 ease-in-out">
                    📊 Lihat Transaksi
                </a>
            </div>

            {{-- Illustration --}}
            <img src="https://img.freepik.com/free-vector/financial-profit-growth-graph-illustration_33099-2587.jpg?w=740"
                alt="Financial Growth Illustration"
                class="absolute bottom-0 right-0 w-28 sm:w-40 h-24 sm:h-32 object-contain opacity-15 group-hover:opacity-20 pointer-events-none select-none transition-all duration-300" />
        </div>

        {{-- Total Income Card --}}
        <div class="md:col-span-4 bg-gradient-to-br from-white via-slate-50 to-slate-100 rounded-2xl p-4 sm:p-6 shadow-lg hover:shadow-2xl transition-all duration-300 relative overflow-hidden group border border-slate-200">

            {{-- Title --}}
            <div class="flex items-center gap-2 mb-3 text-xs sm:text-sm font-semibold tracking-wide text-slate-500 uppercase">
                <span class="text-base">💼</span> <span>Total Pemasukan</span>
            </div>

            {{-- Nominal --}}
            <div class="text-2xl sm:text-4xl font-black text-slate-800 leading-tight tracking-tight mb-2 drop-shadow-sm">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </div>

            {{-- Terakhir dibayar --}}
            @if ($latestPaidAt)
                <div class="text-xs sm:text-sm text-slate-500 mb-6 italic">
                    Terakhir Dibayar:
                    <span class="text-slate-700 font-semibold">
                        {{ \Carbon\Carbon::parse($latestPaidAt)->format('d M Y') }}
                    </span>
                </div>
            @endif

            {{-- Actions --}}
            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row gap-3 z-10 relative">
              <a href=""
            {{-- {{ route($user->role->name . '.report.export') }} --}}
                class="flex-1 py-2 px-4 text-sm font-medium text-[#2563EB] bg-white border border-[#3B82F6] rounded-lg shadow hover:bg-[#EFF6FF] hover:shadow-md transition-all duration-200 flex items-center justify-center gap-2">
                  <i class="fas fa-file-excel text-[#2563EB]"></i> Laporan Pendapatan
              </a>

                <a href="{{ route($user->role->name . '.reports.income') }}"
                class="flex-1 py-2 px-4 text-sm font-medium text-[#DC2626] bg-white border border-[#FCA5A5] rounded-lg shadow hover:bg-[#FEE2E2] hover:shadow-md transition-all duration-200 flex items-center justify-center gap-2">
                    <i class="fas fa-external-link-alt text-[#DC2626]"></i> Detail
                </a>
            </div>

            {{-- Illustration --}}
            <img src="https://img.freepik.com/free-vector/credit-card-concept-illustration_114360-2006.jpg?w=740"
                alt="Finance Illustration"
                class="absolute bottom-0 right-0 w-32 sm:w-44 opacity-10 group-hover:opacity-15 transition-all duration-500 pointer-events-none select-none" />
        </div>

        {{-- Summary Cards --}}
        <div class="md:col-span-4 grid grid-cols-2 gap-4">
        @php
          $cards = [
            ['label' => 'Total Pendapatan', 'value' => 'Rp ' . number_format($totalIncome, 0, ',', '.'), 'icon' => 'fas fa-dollar-sign', 'color' => '#3B82F6', 'bg' => 'from-blue-100 to-white'],
            ['label' => 'Tagihan Belum Dibayar', 'value' => $unpaidCount, 'icon' => 'fas fa-file-invoice-dollar', 'color' => '#EF4444', 'bg' => 'from-red-100 to-white'],
            ['label' => 'Total Client', 'value' => $clientCount, 'icon' => 'fas fa-users', 'color' => '#10B981', 'bg' => 'from-emerald-100 to-white'],
            ['label' => 'Transaksi Bulan Ini', 'value' => $transactionCount, 'icon' => 'fas fa-calendar-check', 'color' => '#FBBF24', 'bg' => 'from-yellow-100 to-white'],
          ];
        @endphp
        @foreach ($cards as $card)
        <div class="bg-gradient-to-br {{ $card['bg'] }} rounded-2xl p-4 shadow-md hover:shadow-xl transition-all duration-300 relative overflow-hidden">
          <div class="flex justify-between items-start mb-4">
            <div>
              <div class="uppercase text-[10px] text-[#64748B] tracking-widest mb-5">{{ $card['label'] }}</div>
              <div class="text-base sm:text-2xl font-extrabold text-[#1E293B]">{{ $card['value'] }}</div>
            </div>
            <div class="flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white shadow transition hover:bg-opacity-80"
              style="color: {{ $card['color'] }}; border: 1px solid {{ $card['color'] }};">
              <i class="{{ $card['icon'] }}"></i>
            </div>
          </div>
          <img src="https://img.icons8.com/fluency/48/graph-report.png"
            class="absolute bottom-2 right-2 w-6 sm:w-8 h-6 sm:h-8 opacity-10 pointer-events-none select-none"
            alt="Chart decoration" />
        </div>
        @endforeach
        </div>

        {{-- Income Chart --}}
        <div class="md:col-span-12 bg-white rounded-2xl p-4 sm:p-6 shadow-md mt-6 overflow-x-auto">
            <h3 class="text-base sm:text-lg font-bold text-[#1E293B] mb-4">Grafik Pendapatan Bulanan</h3>
            <div class="w-full min-w-[320px] sm:min-w-full">
              <canvas id="incomeChart" height="200" class="w-full"></canvas>
            </div>
        </div>
    </div>
      </main>
</div>

    {{-- Footer --}}
    @include('layouts.footer')

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('incomeChart')?.getContext('2d');
    if (ctx) {
      new Chart(ctx, {
        type: 'line',
        data: {
          labels: {!! json_encode($months) !!},
          datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode($monthlyIncomes) !!},
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            borderColor: '#3B82F6',
            borderWidth: 3,
            fill: true,
            tension: 0.4
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: false }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                callback: function(value) {
                  return 'Rp ' + Number(value).toLocaleString('id-ID');
                }
              }
            }
          }
        }
      });
    } else {
      console.error("❌ Canvas #incomeChart not found");
    }
  });
</script>
@endpush
