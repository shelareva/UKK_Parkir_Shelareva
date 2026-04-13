@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('sidebar-menu')
    <div class="sidebar-section">Master Data</div>
    <a href="{{ route('admin.user.index') }}"      class="nav-item"><i class="fas fa-users"></i> User</a>
    <a href="{{ route('admin.tarif.index') }}"     class="nav-item"><i class="fas fa-tags"></i> Tarif Parkir</a>
    <a href="{{ route('admin.area.index') }}"      class="nav-item"><i class="fas fa-map-marker-alt"></i> Area Parkir</a>
    <a href="{{ route('admin.kendaraan.index') }}" class="nav-item"><i class="fas fa-car"></i> Kendaraan</a>
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('admin.transaksi.index') }}" class="nav-item"><i class="fas fa-receipt"></i> Transaksi</a>
    <a href="{{ route('admin.log.index') }}"       class="nav-item"><i class="fas fa-history"></i> Log Aktivitas</a>
    <a href="{{ route('admin.dashboard') }}"       class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
@endsection

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
    <p>Ringkasan data parkir hari ini</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon pink"><i class="fas fa-car-side"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['kendaraan_masuk'] }}</h3>
            <p>Kendaraan Masuk</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-car"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['kendaraan_keluar'] }}</h3>
            <p>Kendaraan Keluar</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <h3>Rp {{ number_format($stats['pendapatan_hari'], 0, ',', '.') }}</h3>
            <p>Pendapatan Hari Ini</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-parking"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['slot_tersedia'] }}</h3>
            <p>Slot Tersedia</p>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3>Grafik Pendapatan (7 Hari)</h3>
        </div>
        <div class="card-body">
            <canvas id="grafikPendapatan" height="120"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Transaksi Terbaru</h3>
            <a href="{{ route('admin.transaksi.index') }}" style="font-size:12px;color:#ec4899;text-decoration:none;">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>No</th><th>Plat</th><th>Masuk</th><th>Keluar</th><th>Total</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $i => $t)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><strong>{{ $t->kendaraan->plat_nomor }}</strong></td>
                        <td>{{ $t->waktu_masuk->format('H:i') }}</td>
                        <td>{{ $t->waktu_keluar ? $t->waktu_keluar->format('H:i') : '-' }}</td>
                        <td>Rp {{ number_format($t->biaya_total, 0, ',', '.') }}</td>
                        <td><span class="badge badge-{{ $t->status }}">{{ strtoupper($t->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="text-align:center;color:#9ca3af;">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('grafikPendapatan').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($labels),
        datasets: [{
            label: 'Pendapatan',
            data: @json($data),
            borderColor: '#ec4899',
            backgroundColor: 'rgba(236,72,153,.1)',
            borderWidth: 2,
            fill: true,
            tension: .4,
            pointBackgroundColor: '#ec4899',
            pointRadius: 4,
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
