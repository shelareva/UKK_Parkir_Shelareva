@extends('layouts.app')
@section('title', 'Daftar Transaksi')

@section('sidebar-menu')
    <div class="sidebar-section">Transaksi</div>
    <a href="{{ route('petugas.dashboard') }}"        class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="{{ route('petugas.transaksi.masuk') }}"  class="nav-item"><i class="fas fa-sign-in-alt"></i> Transaksi Masuk</a>
    <a href="{{ route('petugas.transaksi.index') }}"  class="nav-item active"><i class="fas fa-list"></i> Daftar Transaksi</a>
@endsection

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Daftar Transaksi</h1>
        <p>Semua data transaksi parkir</p>
    </div>
    <a href="{{ route('petugas.transaksi.masuk') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Transaksi Masuk</a>
</div>

<div class="card">
    <div class="card-header">
        <h3>Transaksi</h3>
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="search" class="form-control" style="width:200px;" placeholder="Cari plat nomor..." value="{{ request('search') }}">
            <select name="status" class="form-control" style="width:130px;">
                <option value="">Semua Status</option>
                <option value="masuk"  {{ request('status')=='masuk'  ? 'selected' : '' }}>Masuk</option>
                <option value="keluar" {{ request('status')=='keluar' ? 'selected' : '' }}>Keluar</option>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>No Transaksi</th><th>Plat</th><th>Area</th><th>Masuk</th><th>Keluar</th><th>Durasi</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                <tr>
                    <td><small>{{ $t->no_transaksi }}</small></td>
                    <td><strong>{{ $t->kendaraan->plat_nomor }}</strong></td>
                    <td>{{ $t->area->nama_area }}</td>
                    <td>{{ $t->waktu_masuk->format('d/m H:i') }}</td>
                    <td>{{ $t->waktu_keluar ? $t->waktu_keluar->format('d/m H:i') : '-' }}</td>
                    <td>{{ $t->durasi_jam ? $t->durasi_jam . ' jam' : '-' }}</td>
                    <td>{{ $t->biaya_total > 0 ? 'Rp ' . number_format($t->biaya_total, 0, ',', '.') : '-' }}</td>
                    <td><span class="badge badge-{{ $t->status }}">{{ strtoupper($t->status) }}</span></td>
                    <td>
                        <div style="display:flex;gap:4px;">
                            @if($t->status === 'masuk')
                            <a href="{{ route('petugas.transaksi.keluar', $t->id_parkir) }}" class="btn btn-danger btn-sm btn-icon" title="Proses Keluar"><i class="fas fa-sign-out-alt"></i></a>
                            @else
                            <a href="{{ route('petugas.transaksi.struk', $t->id_parkir) }}" class="btn btn-success btn-sm btn-icon" title="Lihat Struk"><i class="fas fa-receipt"></i></a>
                            @endif
                        </div>
                    </td>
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
