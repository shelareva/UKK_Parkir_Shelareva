@extends('layouts.app')
@section('title', 'Area Parkir')

@section('sidebar-menu')
    <div class="sidebar-section">Master Data</div>
    <a href="{{ route('admin.user.index') }}"      class="nav-item"><i class="fas fa-users"></i> User</a>
    <a href="{{ route('admin.tarif.index') }}"     class="nav-item"><i class="fas fa-tags"></i> Tarif Parkir</a>
    <a href="{{ route('admin.area.index') }}"      class="nav-item active"><i class="fas fa-map-marker-alt"></i> Area Parkir</a>
    <a href="{{ route('admin.kendaraan.index') }}" class="nav-item"><i class="fas fa-car"></i> Kendaraan</a>
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('admin.log.index') }}"       class="nav-item"><i class="fas fa-history"></i> Log Aktivitas</a>
    <a href="{{ route('admin.dashboard') }}"       class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
@endsection

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Area Parkir</h1>
        <p>Kelola area parkir dan kapasitas</p>
    </div>
    <a href="{{ route('admin.area.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Area</a>
</div>

<div class="card">
    <div class="card-header"><h3>Daftar Area</h3></div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>No</th><th>Nama Area</th><th>Kapasitas</th><th>Terisi</th><th>Tersedia</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($areas as $i => $area)
                <tr>
                    <td>{{ $areas->firstItem() + $i }}</td>
                    <td><strong>{{ $area->nama_area }}</strong></td>
                    <td>{{ $area->kapasitas }}</td>
                    <td>{{ $area->terisi }}</td>
                    <td>
                        <span class="badge {{ ($area->kapasitas - $area->terisi) > 0 ? 'badge-aktif' : 'badge-nonaktif' }}">
                            {{ $area->kapasitas - $area->terisi }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.area.edit', $area->id_area) }}" class="btn btn-warning btn-icon btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.area.destroy', $area->id_area) }}" method="POST" onsubmit="return confirm('Hapus area ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:24px;">Belum ada area</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        <span class="pagination-info">Total {{ $areas->total() }} data</span>
        {{ $areas->links('vendor.pagination.simple-pink') }}
    </div>
</div>
@endsection
