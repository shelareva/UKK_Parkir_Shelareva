@extends('layouts.app')
@section('title', 'Rekap Transaksi')

@section('sidebar-menu')
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('owner.dashboard') }}" class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="{{ route('owner.rekap') }}"     class="nav-item active"><i class="fas fa-chart-bar"></i> Rekap Transaksi</a>
@endsection

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Rekap Transaksi</h1>
        <p>Rekap transaksi sesuai waktu yang diminta</p>
    </div>
    <button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak</button>
</div>

<div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="padding:16px 20px;">
        <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
            <div>
                <label class="form-label" style="font-size:12px;">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="{{ $dari }}" style="width:160px;">
            </div>
            <div>
                <label class="form-label" style="font-size:12px;">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="{{ $sampai }}" style="width:160px;">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('owner.rekap') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Reset</a>
        </form>
    </div>
</div>

<div class="card" style="margin-bottom:16px;background:linear-gradient(135deg,#fdf2f8,#fce7f3);">
    <div class="card-body" style="padding:16px 20px;display:flex;align-items:center;gap:16px;">
        <div style="width:44px;height:44px;background:linear-gradient(135deg,#f472b6,#db2777);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:18px;">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div>
            <p style="font-size:12px;color:#9ca3af;">Total Pendapatan ({{ $dari }} s/d {{ $sampai }})</p>
            <h2 style="font-size:24px;font-weight:700;color:#ec4899;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3>Detail Transaksi</h3></div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>No Transaksi</th><th>Tanggal</th><th>Plat</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Total</th><th>Petugas</th></tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td><small>{{ $t->no_transaksi }}</small></td>
                    <td>{{ $t->waktu_keluar->format('d/m/Y') }}</td>
                    <td><strong>{{ $t->kendaraan->plat_nomor }}</strong></td>
                    <td>{{ $t->waktu_masuk->format('H:i') }}</td>
                    <td>{{ $t->waktu_keluar->format('H:i') }}</td>
                    <td>{{ $t->durasi_jam }} jam</td>
                    <td><strong>Rp {{ number_format($t->biaya_total, 0, ',', '.') }}</strong></td>
                    <td>{{ $t->user->nama_lengkap ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:24px;">Tidak ada data pada periode ini</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        <span class="pagination-info">Total {{ $transaksis->total() }} transaksi</span>
        {{ $transaksis->links('vendor.pagination.simple-pink') }}
    </div>
</div>
@endsection

@push('styles')
<style>
@media print {
    .sidebar, .topbar, form, .btn, nav { display: none !important; }
    .main-wrapper { margin-left: 0 !important; }
}
</style>
@endpush
