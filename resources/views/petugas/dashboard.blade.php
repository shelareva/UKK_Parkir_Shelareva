@extends('layouts.app')
@section('title', 'Dashboard Petugas')

@section('sidebar-menu')
    <div class="sidebar-section">Transaksi</div>
    <a href="{{ route('petugas.dashboard') }}"        class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="{{ route('petugas.transaksi.masuk') }}"  class="nav-item"><i class="fas fa-sign-in-alt"></i> Transaksi Masuk</a>
    <a href="{{ route('petugas.transaksi.index') }}"  class="nav-item"><i class="fas fa-list"></i> Daftar Transaksi</a>
@endsection

@section('content')
<div class="page-header">
    <h1>Dashboard Petugas</h1>
    <p>Selamat datang, {{ auth()->user()->nama_lengkap }}</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon pink"><i class="fas fa-sign-in-alt"></i></div>
        <div class="stat-info"><h3>{{ $stats['masuk_hari_ini'] }}</h3><p>Masuk Hari Ini</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-sign-out-alt"></i></div>
        <div class="stat-info"><h3>{{ $stats['keluar_hari_ini'] }}</h3><p>Keluar Hari Ini</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-car"></i></div>
        <div class="stat-info"><h3>{{ $stats['sedang_parkir'] }}</h3><p>Sedang Parkir</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info"><h3>Rp {{ number_format($stats['pendapatan_hari'], 0, ',', '.') }}</h3><p>Pendapatan Hari Ini</p></div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3>Kendaraan Aktif Parkir</h3>
            <a href="{{ route('petugas.transaksi.masuk') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Transaksi Masuk</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead><tr><th>Plat</th><th>Area</th><th>Masuk</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($transaksiAktif as $t)
                    <tr>
                        <td><strong>{{ $t->kendaraan->plat_nomor }}</strong></td>
                        <td>{{ $t->area->nama_area }}</td>
                        <td>{{ $t->waktu_masuk->format('H:i') }}</td>
                        <td>
                            <a href="{{ route('petugas.transaksi.keluar', $t->id_parkir) }}" class="btn btn-danger btn-sm">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;color:#9ca3af;">Tidak ada kendaraan parkir</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Status Area Parkir</h3></div>
        <div class="card-body">
            @foreach($areas as $area)
            @php $pct = $area->kapasitas > 0 ? ($area->terisi / $area->kapasitas * 100) : 0; @endphp
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;">
                    <span>{{ $area->nama_area }}</span>
                    <span style="color:#9ca3af;">{{ $area->terisi }}/{{ $area->kapasitas }}</span>
                </div>
                <div style="background:#fce7f3;border-radius:20px;height:8px;overflow:hidden;">
                    <div style="background:{{ $pct >= 90 ? '#ef4444' : ($pct >= 70 ? '#f97316' : '#ec4899') }};width:{{ $pct }}%;height:100%;border-radius:20px;transition:width .3s;"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
