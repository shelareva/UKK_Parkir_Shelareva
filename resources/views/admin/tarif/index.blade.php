@extends('layouts.app')
@section('title', 'Tarif Parkir')

@section('sidebar-menu')
    <div class="sidebar-section">Master Data</div>
    <a href="{{ route('admin.user.index') }}"      class="nav-item"><i class="fas fa-users"></i> User</a>
    <a href="{{ route('admin.tarif.index') }}"     class="nav-item active"><i class="fas fa-tags"></i> Tarif Parkir</a>
    <a href="{{ route('admin.area.index') }}"      class="nav-item"><i class="fas fa-map-marker-alt"></i> Area Parkir</a>
    <a href="{{ route('admin.kendaraan.index') }}" class="nav-item"><i class="fas fa-car"></i> Kendaraan</a>
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('admin.log.index') }}"       class="nav-item"><i class="fas fa-history"></i> Log Aktivitas</a>
    <a href="{{ route('admin.dashboard') }}"       class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
@endsection

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Tarif Parkir</h1>
        <p>Kelola tarif parkir per jenis kendaraan</p>
    </div>
    <a href="{{ route('admin.tarif.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Tarif</a>
</div>

<div class="card">
    <div class="card-header"><h3>Daftar Tarif</h3></div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>No</th><th>Jenis Kendaraan</th><th>Tarif / Jam</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($tarifs as $i => $tarif)
                <tr>
                    <td>{{ $tarifs->firstItem() + $i }}</td>
                    <td><span class="badge badge-{{ $tarif->jenis_kendaraan }}">{{ ucfirst($tarif->jenis_kendaraan) }}</span></td>
                    <td><strong>Rp {{ number_format($tarif->tarif_per_jam, 0, ',', '.') }}</strong></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.tarif.edit', $tarif->id_tarif) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.tarif.destroy', $tarif->id_tarif) }}" method="POST" onsubmit="return confirm('Hapus tarif ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" style="text-align:center;color:#9ca3af;padding:24px;">Belum ada tarif</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        <span class="pagination-info">Total {{ $tarifs->total() }} data</span>
        {{ $tarifs->links('vendor.pagination.simple-pink') }}
    </div>
</div>
@endsection
