{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@php 
$user = auth()->user();
@endphp

@section('title', 'Dashboard')

@section('content')
<div class="flex-1 transition-all duration-300 ease-in-out overflow-y-auto h-screen scrollbar-hide">
  <main class="flex-1 p-6 md:p-8 overflow-y-auto bg-[#F9FAFC] text-[#1E293B] font-['Inter',sans-serif] scrollbar-hide">
    
    {{-- Breadcrumb --}}
    <div class="flex justify-end text-xs text-[#94A3B8] mb-4 space-x-1 select-none">
      <span>Admin | Beranda</span>
      <i class="fas fa-chevron-right text-[#3B82F6]"></i>
      <span class="text-[#3B82F6] font-semibold">Dashboard</span>
    </div>

    <h2 class="font-semibold text-[#1E293B] mb-4">Dashboard Keuangan</h2>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-6">

      {{-- Welcome Card --}}
      <div class="md:col-span-4 rounded-2xl p-6 text-white font-semibold bg-gradient-to-br from-[#3B82F6] via-[#6366F1] to-[#4338CA] relative overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
        <div class="z-10 relative">
          <h3 class="text-2xl font-bold leading-snug mb-4 drop-shadow-md">
            Selamat Datang, {{ $user->name }} 👋<br />
            Ringkasan Keuangan Anda
          </h3>
          <p class="text-sm text-[#E0E7FF] mb-4 leading-relaxed">
            Anda login sebagai <strong>{{ ucfirst($user->role->name) }}</strong>. Pantau performa bisnis Anda dan ambil keputusan lebih cepat.
          </p>

          <ul class="text-sm text-[#E0E7FF] space-y-1 mb-5">
            <li>📈 Pendapatan Bulan Ini: <strong class="text-white">Rp {{ number_format($totalIncome, 0, ',', '.') }}</strong></li>
            <li>📄 Tagihan Belum Dibayar: <strong class="text-white">{{ $unpaidCount }}</strong></li>
            <li>🕒 Terakhir Pembayaran: <strong class="text-white">{{ $latestPaidAt ? \Carbon\Carbon::parse($latestPaidAt)->format('d M Y') : '-' }}</strong></li>
          </ul>

          <a href="{{ route($user->role->name . '.reports.income') }}" class="inline-block bg-[#10B981] px-5 py-2 rounded-lg text-sm font-bold hover:bg-[#059669] transition-all shadow-md hover:shadow-lg">
            Lihat Laporan
          </a>
        </div>
        <img src="https://img.freepik.com/free-vector/financial-profit-growth-graph-illustration_33099-2587.jpg?w=740"
          alt="Financial Growth Illustration"
          class="absolute bottom-0 right-0 w-36 h-28 object-contain opacity-10 pointer-events-none select-none" />
      </div>

      {{-- Total Income Card --}}
      <div class="md:col-span-4 bg-white rounded-2xl p-6 shadow-md hover:shadow-xl transition-all duration-300 relative overflow-hidden">
        <div class="font-semibold text-sm text-[#475569] tracking-wide mb-4">💼 Total Income</div>
        <div class="text-4xl font-extrabold text-[#1E293B] mb-2 tracking-tight">
          Rp {{ number_format($totalIncome, 0, ',', '.') }}
        </div>
        @if ($latestPaidAt)
        <div class="text-sm text-[#94A3B8] mb-5 italic">
          Terakhir Dibayar: {{ \Carbon\Carbon::parse($latestPaidAt)->format('d M Y') }}
        </div>
        @endif
        <div class="flex space-x-4">
          <button class="flex-1 text-sm font-semibold text-[#3B82F6] border border-[#3B82F6] rounded-lg py-2 hover:bg-[#EFF6FF] transition duration-200">
            <i class="fas fa-receipt mr-1"></i> Laporan Pendapatan
          </button>
          <a href="{{ route($user->role->name . '.reports.income') }}"
            class="flex-1 text-center text-sm font-semibold text-[#EF4444] border border-[#FCA5A5] rounded-lg py-2 hover:bg-[#FEE2E2] transition duration-200">
            <i class="fas fa-external-link-alt mr-1"></i> Details
          </a>
        </div>
        <img src="https://img.freepik.com/free-vector/credit-card-concept-illustration_114360-2006.jpg?w=740"
          alt="Finance Illustration"
          class="absolute -bottom-2 -right-4 w-40 h-auto opacity-10 pointer-events-none select-none" />
      </div>

      {{-- Summary Cards --}}
      <div class="md:col-span-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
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
              <div class="text-2xl font-extrabold text-[#1E293B]">{{ $card['value'] }}</div>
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

      {{-- Income Chart --}}
      <div class="md:col-span-12 bg-white rounded-2xl p-6 shadow-md mt-6">
        <h3 class="text-lg font-bold text-[#1E293B] mb-4">Grafik Pendapatan Bulanan</h3>
        <canvas id="incomeChart" height="100"></canvas>
      </div>
    </div>

    {{-- Footer --}}
    @include('layouts.footer')
  </main>
</div>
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
