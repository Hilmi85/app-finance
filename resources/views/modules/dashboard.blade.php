@extends('layouts.app')

@php
    $user = auth()->user();
    $role = $user->role->name;
    $stats = [
        [
            'label' => 'Total pemasukan',
            'value' => 'Rp ' . number_format($totalIncome, 0, ',', '.'),
            'caption' => $latestPaidAt ? 'Terakhir dibayar ' . \Carbon\Carbon::parse($latestPaidAt)->format('d M Y') : 'Belum ada pembayaran',
            'icon' => 'fa-wallet',
            'tone' => 'blue',
        ],
        [
            'label' => 'Tagihan terbuka',
            'value' => number_format($unpaidCount, 0, ',', '.'),
            'caption' => 'Menunggu pembayaran',
            'icon' => 'fa-file-invoice-dollar',
            'tone' => 'amber',
        ],
        [
            'label' => 'Klien',
            'value' => number_format($clientCount, 0, ',', '.'),
            'caption' => 'Total klien terdaftar',
            'icon' => 'fa-users',
            'tone' => 'green',
        ],
        [
            'label' => 'Transaksi bulan ini',
            'value' => number_format($transactionCount, 0, ',', '.'),
            'caption' => 'Aktivitas bulan berjalan',
            'icon' => 'fa-exchange-alt',
            'tone' => 'violet',
        ],
    ];
@endphp

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-page">
        <header class="dashboard-heading">
            <div>
                <span class="dashboard-kicker">Ikhtisar keuangan</span>
                <h1>Dashboard</h1>
                <p>Pantau pemasukan, tagihan, dan aktivitas keuangan Anda.</p>
            </div>
        </header>

        <section class="dashboard-welcome" aria-label="Selamat datang">
            <div class="dashboard-welcome-copy">
                <span class="dashboard-welcome-label">Ruang kerja {{ ucfirst($role) }}</span>
                <h2>Selamat datang, {{ $user->name }}</h2>
                <p>Ringkasan keuangan Anda sudah diperbarui. Pilih pintasan untuk melanjutkan pekerjaan.</p>
            </div>
            <div class="dashboard-actions">
                <a href="{{ route($role . '.transactions.index') }}" class="dashboard-action dashboard-action-primary">
                    Lihat transaksi <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="{{ route($role . '.report.export') }}" class="dashboard-action dashboard-action-secondary">
                    <i class="fas fa-download" aria-hidden="true"></i> Unduh laporan
                </a>
            </div>
        </section>

        <section class="dashboard-stats" aria-label="Ringkasan keuangan">
            @foreach ($stats as $stat)
                <article class="dashboard-stat-card">
                    <div class="dashboard-stat-heading">
                        <span>{{ $stat['label'] }}</span>
                        <span class="dashboard-stat-icon dashboard-stat-icon-{{ $stat['tone'] }}">
                            <i class="fas {{ $stat['icon'] }}" aria-hidden="true"></i>
                        </span>
                    </div>
                    <strong class="dashboard-stat-value">{{ $stat['value'] }}</strong>
                    <p>{{ $stat['caption'] }}</p>
                </article>
            @endforeach
        </section>

        <section class="dashboard-panel" aria-labelledby="income-chart-title">
            <div class="dashboard-panel-heading">
                <div>
                    <span class="dashboard-kicker">Tren pemasukan</span>
                    <h2 id="income-chart-title">Pendapatan bulanan</h2>
                </div>
                <a href="{{ route($role . '.reports.income') }}" class="dashboard-report-link">
                    Lihat laporan <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
            <div class="dashboard-chart-wrap">
                <canvas id="incomeChart" aria-label="Grafik pendapatan bulanan" role="img"></canvas>
            </div>
        </section>
    </div>

    @include('layouts.footer')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('incomeChart');
        if (!canvas || typeof Chart === 'undefined') return;

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Pendapatan',
                    data: {!! json_encode($monthlyIncomes) !!},
                    borderColor: '#315f43',
                    backgroundColor: 'rgba(49, 95, 67, 0.09)',
                    borderWidth: 2.5,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#315f43',
                    pointBorderWidth: 2,
                    fill: true,
                    tension: 0.35,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#173b31',
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: (context) => 'Rp ' + Number(context.raw).toLocaleString('id-ID'),
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: '#77867c' },
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false, dash: [4, 4] },
                        grid: { color: '#edf1ec' },
                        ticks: {
                            color: '#77867c',
                            callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID'),
                        },
                    },
                },
            },
        });
    });
</script>
@endpush
