@extends('layouts.app')
@section('title', 'Tambah Tarif')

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
<div class="page-header"><h1>Tambah Tarif</h1></div>
<div class="card" style="max-width:480px;">
    <div class="card-header"><h3>Form Tarif</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.tarif.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Jenis Kendaraan</label>
                <select name="jenis_kendaraan" class="form-control @error('jenis_kendaraan') is-invalid @enderror">
                    <option value="">-- Pilih Jenis --</option>
                    <option value="motor"   {{ old('jenis_kendaraan')=='motor'   ? 'selected' : '' }}>Motor</option>
                    <option value="mobil"   {{ old('jenis_kendaraan')=='mobil'   ? 'selected' : '' }}>Mobil</option>
                    <option value="lainnya" {{ old('jenis_kendaraan')=='lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                @error('jenis_kendaraan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Tarif per Jam (Rp)</label>
                <input type="number" name="tarif_per_jam" class="form-control @error('tarif_per_jam') is-invalid @enderror" value="{{ old('tarif_per_jam') }}" placeholder="Contoh: 4000" min="0">
                @error('tarif_per_jam')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('admin.tarif.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
