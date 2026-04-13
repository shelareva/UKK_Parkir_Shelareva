@extends('layouts.app')
@section('title', 'Kelola Kendaraan')

@section('sidebar-menu')
    <div class="sidebar-section">Master Data</div>
    <a href="{{ route('admin.user.index') }}"      class="nav-item"><i class="fas fa-users"></i> User</a>
    <a href="{{ route('admin.tarif.index') }}"     class="nav-item"><i class="fas fa-tags"></i> Tarif Parkir</a>
    <a href="{{ route('admin.area.index') }}"      class="nav-item"><i class="fas fa-map-marker-alt"></i> Area Parkir</a>
    <a href="{{ route('admin.kendaraan.index') }}" class="nav-item active"><i class="fas fa-car"></i> Kendaraan</a>
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('admin.log.index') }}"       class="nav-item"><i class="fas fa-history"></i> Log Aktivitas</a>
    <a href="{{ route('admin.dashboard') }}"       class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
@endsection

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Kelola Kendaraan</h1>
        <p>Kelola data kendaraan</p>
    </div>
    <a href="{{ route('admin.kendaraan.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kendaraan</a>
</div>

<div class="card">
    <div class="card-header">
        <h3>Daftar Kendaraan</h3>
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="search" class="form-control" style="width:220px;" placeholder="Cari plat / pemilik..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>No</th><th>Plat Nomor</th><th>Jenis</th><th>Merek/Warna</th><th>Pemilik</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($kendaraans as $i => $k)
                <tr>
                    <td>{{ $kendaraans->firstItem() + $i }}</td>
                    <td><strong>{{ $k->plat_nomor }}</strong></td>
                    <td><span class="badge badge-{{ strtolower($k->jenis_kendaraan) }}">{{ ucfirst($k->jenis_kendaraan) }}</span></td>
                    <td>{{ $k->warna ?? '-' }}</td>
                    <td>{{ $k->pemilik ?? '-' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.kendaraan.edit', $k->id_kendaraan) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.kendaraan.destroy', $k->id_kendaraan) }}" method="POST" onsubmit="return confirm('Hapus kendaraan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:24px;">Belum ada kendaraan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        <span class="pagination-info">Total {{ $kendaraans->total() }} data</span>
        {{ $kendaraans->links('vendor.pagination.simple-pink') }}
    </div>
</div>
@endsection
