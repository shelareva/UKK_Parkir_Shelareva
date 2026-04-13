@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('sidebar-menu')
    <div class="sidebar-section">Master Data</div>
    <a href="{{ route('admin.user.index') }}"      class="nav-item"><i class="fas fa-users"></i> User</a>
    <a href="{{ route('admin.tarif.index') }}"     class="nav-item"><i class="fas fa-tags"></i> Tarif Parkir</a>
    <a href="{{ route('admin.area.index') }}"      class="nav-item"><i class="fas fa-map-marker-alt"></i> Area Parkir</a>
    <a href="{{ route('admin.kendaraan.index') }}" class="nav-item"><i class="fas fa-car"></i> Kendaraan</a>
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('admin.log.index') }}"       class="nav-item active"><i class="fas fa-history"></i> Log Aktivitas</a>
    <a href="{{ route('admin.dashboard') }}"       class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
@endsection

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Log Aktivitas</h1>
        <p>Rekam jejak aktivitas pengguna sistem</p>
    </div>
    <a href="{{ route('admin.log.index') }}?{{ http_build_query(array_merge(request()->all(), ['export'=>1])) }}" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak</a>
</div>

<div class="card">
    <div class="card-header">
        <h3>Daftar Log</h3>
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="search" class="form-control" style="width:200px;" placeholder="Cari aktivitas..." value="{{ request('search') }}">
            <input type="date" name="tanggal" class="form-control" style="width:160px;" value="{{ request('tanggal') }}">
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
            <a href="{{ route('admin.log.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></a>
        </form>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>No</th><th>Waktu</th><th>User</th><th>Aksi</th><th>Detail</th></tr>
            </thead>
            <tbody>
                @forelse($logs as $i => $log)
                <tr>
                    <td>{{ $logs->firstItem() + $i }}</td>
                    <td style="white-space:nowrap;">{{ $log->waktu_aktivitas->format('d/m/Y H:i:s') }}</td>
                    <td>
                        <strong>{{ $log->user->nama_lengkap ?? '-' }}</strong><br>
                        <small style="color:#9ca3af;">{{ $log->user->role ?? '' }}</small>
                    </td>
                    <td>
                        @php $kata = explode(':', $log->aktivitas)[0] ?? ''; @endphp
                        <span class="badge {{ str_contains($log->aktivitas,'Login') ? 'badge-aktif' : (str_contains($log->aktivitas,'Hapus') ? 'badge-nonaktif' : 'badge-petugas') }}">
                            {{ $kata }}
                        </span>
                    </td>
                    <td>{{ $log->aktivitas }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#9ca3af;padding:24px;">Belum ada log</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        <span class="pagination-info">Total {{ $logs->total() }} data</span>
        {{ $logs->links('vendor.pagination.simple-pink') }}
    </div>
</div>
@endsection
