@extends('layouts.app')
@section('title', 'Kelola User')

@section('sidebar-menu')
    <div class="sidebar-section">Master Data</div>
    <a href="{{ route('admin.user.index') }}"      class="nav-item active"><i class="fas fa-users"></i> User</a>
    <a href="{{ route('admin.tarif.index') }}"     class="nav-item"><i class="fas fa-tags"></i> Tarif Parkir</a>
    <a href="{{ route('admin.area.index') }}"      class="nav-item"><i class="fas fa-map-marker-alt"></i> Area Parkir</a>
    <a href="{{ route('admin.kendaraan.index') }}" class="nav-item"><i class="fas fa-car"></i> Kendaraan</a>
    <div class="sidebar-section">Laporan</div>
    <a href="{{ route('admin.log.index') }}"       class="nav-item"><i class="fas fa-history"></i> Log Aktivitas</a>
    <a href="{{ route('admin.dashboard') }}"       class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
@endsection

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Kelola User</h1>
        <p>Kelola data pengguna sistem</p>
    </div>
    <a href="{{ route('admin.user.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah User</a>
</div>

<div class="card">
    <div class="card-header">
        <h3>Daftar User</h3>
        <form method="GET" style="display:flex;gap:8px;">
            <input type="text" name="search" class="form-control" style="width:220px;" placeholder="Cari nama / username..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>No</th><th>Nama Lengkap</th><th>Username</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td>{{ $users->firstItem() + $i }}</td>
                    <td><strong>{{ $user->nama_lengkap }}</strong></td>
                    <td>{{ $user->username }}</td>
                    <td><span class="badge badge-{{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                    <td><span class="badge {{ $user->status_aktif ? 'badge-aktif' : 'badge-nonaktif' }}">{{ $user->status_aktif ? 'Aktif' : 'Non-aktif' }}</span></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.user.edit', $user->id_user) }}" class="btn btn-warning btn-icon btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                            @if($user->id_user !== auth()->id())
                            <form action="{{ route('admin.user.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-icon btn-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:24px;">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination-wrapper">
        <span class="pagination-info">Total {{ $users->total() }} data</span>
        {{ $users->links('vendor.pagination.simple-pink') }}
    </div>
</div>
@endsection
