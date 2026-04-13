@extends('layouts.app')
@section('title', 'Semua Transaksi')

@section('sidebar-menu')
    <div class="sidebar-section">Master Data</div>
    <a href="{{ route('admin.user.index') }}"      class="nav-item"><i class="fas fa-users"></i> User</a>
    <a href="{{ route('admin.tarif.index') }}"     class="nav-item"><i class="fas fa-tags"></i> Tarif Parkir</a>
    <a href="{{ route('admin.area.index') }}"      class="nav-item"><i class="fas fa-map-marker-alt"></i> Area Parkir</a>
    <a href="{{ route('admin.kendaraan.index') }}" class="nav-item"><i class="fas fa-car"></i> Kendaraan</a>
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('admin.transaksi.index') }}" class="nav-item active"><i class="fas fa-receipt"></i> Transaksi</a>
    <a href="{{ route('admin.log.index') }}"       class="nav-item"><i class="fas fa-history"></i> Log Aktivitas</a>
    <a href="{{ route('admin.dashboard') }}"       class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
@endsection

@section('content')
<div class="page-header">
    <h1>Semua Transaksi</h1>
    <p>Daftar seluruh transaksi parkir</p>
</div>

<div class="card">
    <div class="card-header">
        <h3>Daftar Transaksi</h3>
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="search" class="form-control" style="width:200px;" placeholder="Cari plat nomor..." value="{{ request('search') }}">
            <select name="status" class="form-control" style="width:130px;">
                <option value="">Semua Status</option>
                <option value="masuk"  {{ request('status')=='masuk'  ? 'selected' : '' }}>Masuk</option>
                <option value="keluar" {{ request('status')=='keluar' ? 'selected' : '' }}>Keluar</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></a>
        </form>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No Transaksi</th>
                    <th>Plat</th>
                    <th>Area</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Petugas</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td><small style="color:#9ca3af;">{{ $t->no_transaksi }}</small></td>
                    <td><strong>{{ $t->kendaraan->plat_nomor }}</strong></td>
                    <td>{{ $t->area->nama_area }}</td>
                    <td>{{ $t->waktu_masuk->format('d/m/Y H:i') }}</td>
                    <td>{{ $t->waktu_keluar ? $t->waktu_keluar->format('d/m/Y H:i') : '-' }}</td>
                    <td>{{ $t->durasi_jam ? $t->durasi_jam . ' jam' : '-' }}</td>
                    <td>{{ $t->biaya_total > 0 ? 'Rp ' . number_format($t->biaya_total, 0, ',', '.') : '-' }}</td>
                    <td>{{ $t->user->nama_lengkap ?? '-' }}</td>
                    <td><span class="badge badge-{{ $t->status }}">{{ strtoupper($t->status) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="9" style="text-align:center;color:#9ca3af;padding:24px;">Belum ada transaksi</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        <span class="pagination-info">Total {{ $transaksis->total() }} data</span>
        {{ $transaksis->links('vendor.pagination.simple-pink') }}
    </div>
</div>
@endsection
