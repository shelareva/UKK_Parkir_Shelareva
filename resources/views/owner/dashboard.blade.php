@extends('layouts.app')
@section('title', 'Dashboard Owner')

@section('sidebar-menu')
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('owner.dashboard') }}" class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="{{ route('owner.rekap') }}"     class="nav-item"><i class="fas fa-chart-bar"></i> Rekap Transaksi</a>
@endsection

@section('content')
<div class="page-header">
    <h1>Dashboard Owner</h1>
    <p>Ringkasan laporan dan pendapatan</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <h3>Rp {{ number_format($stats['pendapatan_hari'], 0, ',', '.') }}</h3>
            <p>Pendapatan Hari Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon pink"><i class="fas fa-calendar-alt"></i></div>
        <div class="stat-info">
            <h3>Rp {{ number_format($stats['pendapatan_bulan'], 0, ',', '.') }}</h3>
            <p>Pendapatan Bulan Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-receipt"></i></div>
        <div class="stat-info">
            <h3>{{ number_format($stats['total_transaksi']) }}</h3>
            <p>Total Transaksi</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-chart-line"></i></div>
        <div class="stat-info">
            <h3>Rp {{ number_format($stats['rata_harian'], 0, ',', '.') }}</h3>
            <p>Rata-rata Harian</p>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3>Pendapatan (Grafik)</h3>
            <span style="font-size:12px;color:#9ca3af;">6 Bulan Terakhir</span>
        </div>
        <div class="card-body">
            <canvas id="grafikBulanan" height="130"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Transaksi Terbaru</h3>
            <a href="{{ route('owner.rekap') }}" style="font-size:12px;color:#ec4899;text-decoration:none;">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Total</th></tr></thead>
                <tbody>
                    @forelse($transaksiTerbaru as $t)
                    <tr>
                        <td>{{ $t->waktu_keluar->format('d/m/Y') }}</td>
                        <td>{{ $t->waktu_masuk->format('H:i') }}</td>
                        <td>{{ $t->waktu_keluar->format('H:i') }}</td>
                        <td><strong>Rp {{ number_format($t->biaya_total, 0, ',', '.') }}</strong></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:#9ca3af;">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('grafikBulanan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($bulanLabels),
        datasets: [{
            label: 'Pendapatan',
            data: @json($bulanData),
            backgroundColor: 'rgba(244,114,182,.6)',
            borderColor: '#ec4899',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#fce7f3' }, ticks: { callback: v => 'Rp ' + (v/1000) + 'k' } },
            x: { grid: { display: false } }
        }
    }
});
</script>
@endpush
