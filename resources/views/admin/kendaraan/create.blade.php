@extends('layouts.app')
@section('title', 'Tambah Kendaraan')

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
<div class="page-header"><h1>Tambah Kendaraan</h1></div>
<div class="card" style="max-width:560px;">
    <div class="card-header"><h3>Form Kendaraan</h3></div>
    <div class="card-body">
        <form action="{{ route('admin.kendaraan.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Plat Nomor</label>
                <input type="text" name="plat_nomor" class="form-control @error('plat_nomor') is-invalid @enderror" value="{{ old('plat_nomor') }}" placeholder="Contoh: B 1234 ABC" style="text-transform:uppercase;">
                @error('plat_nomor')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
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
                <label class="form-label">Warna</label>
                <input type="text" name="warna" class="form-control" value="{{ old('warna') }}" placeholder="Warna kendaraan">
            </div>
            <div class="form-group">
                <label class="form-label">Pemilik</label>
                <input type="text" name="pemilik" class="form-control" value="{{ old('pemilik') }}" placeholder="Nama pemilik">
            </div>
            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
