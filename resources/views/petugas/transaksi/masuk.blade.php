@extends('layouts.app')
@section('title', 'Transaksi Masuk')

@section('sidebar-menu')
    <div class="sidebar-section">Transaksi</div>
    <a href="{{ route('petugas.dashboard') }}"        class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="{{ route('petugas.transaksi.masuk') }}"  class="nav-item active"><i class="fas fa-sign-in-alt"></i> Transaksi Masuk</a>
    <a href="{{ route('petugas.transaksi.index') }}"  class="nav-item"><i class="fas fa-list"></i> Daftar Transaksi</a>
@endsection

@section('content')
<div class="page-header">
    <h1>Transaksi Masuk</h1>
    <p>Catat kendaraan yang masuk</p>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h3>Data Kendaraan</h3></div>
        <div class="card-body">
            <form action="{{ route('petugas.transaksi.simpan-masuk') }}" method="POST" id="formMasuk">
                @csrf
                <div class="form-group">
                    <label class="form-label">Plat Nomor</label>
                    <div style="display:flex;gap:8px;">
                        <input type="text" name="plat_nomor" id="plat_nomor" class="form-control @error('plat_nomor') is-invalid @enderror"
                               placeholder="Contoh: B 1234 ABC" style="text-transform:uppercase;" value="{{ old('plat_nomor') }}">
                        <button type="button" class="btn btn-secondary" onclick="cariKendaraan()"><i class="fas fa-search"></i> Cari</button>
                    </div>
                    @error('plat_nomor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div id="info-kendaraan" style="display:none;background:#fdf2f8;border:1px solid #fbcfe8;border-radius:10px;padding:12px;margin-bottom:16px;">
                    <p style="font-size:12px;color:#9ca3af;margin-bottom:4px;">Data kendaraan ditemukan:</p>
                    <p id="info-jenis" style="font-size:13px;font-weight:600;color:#374151;"></p>
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="jenis_kendaraan" id="jenis_kendaraan" class="form-control">
                        <option value="motor">Motor</option>
                        <option value="mobil">Mobil</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Warna</label>
                    <input type="text" name="warna" id="warna" class="form-control" placeholder="Warna kendaraan">
                </div>
                <div class="form-group">
                    <label class="form-label">Pemilik</label>
                    <input type="text" name="pemilik" id="pemilik" class="form-control" placeholder="Nama pemilik">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Detail Masuk</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Area Parkir</label>
                    <select name="id_area" class="form-control @error('id_area') is-invalid @enderror" id="id_area">
                        <option value="">-- Pilih Area --</option>
                        @foreach($areas as $area)
                        <option value="{{ $area->id_area }}" {{ old('id_area') == $area->id_area ? 'selected' : '' }}>
                            {{ $area->nama_area }} (Tersedia: {{ $area->kapasitas - $area->terisi }})
                        </option>
                        @endforeach
                    </select>
                    @error('id_area')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Tarif</label>
                    <select name="id_tarif" class="form-control @error('id_tarif') is-invalid @enderror" id="id_tarif">
                        <option value="">-- Pilih Tarif --</option>
                        @foreach($tarifs as $tarif)
                        <option value="{{ $tarif->id_tarif }}" data-jenis="{{ $tarif->jenis_kendaraan }}" {{ old('id_tarif') == $tarif->id_tarif ? 'selected' : '' }}>
                            {{ ucfirst($tarif->jenis_kendaraan) }} - Rp {{ number_format($tarif->tarif_per_jam, 0, ',', '.') }}/jam
                        </option>
                        @endforeach
                    </select>
                    @error('id_tarif')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Masuk</label>
                    <input type="text" class="form-control" value="{{ now()->format('d/m/Y H:i:s') }}" readonly style="background:#f9fafb;">
                </div>
                <div class="form-group">
                    <label class="form-label">Petugas</label>
                    <input type="text" class="form-control" value="{{ auth()->user()->nama_lengkap }}" readonly style="background:#f9fafb;">
                </div>

                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" form="formMasuk" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Transaksi</button>
                    <a href="{{ route('petugas.transaksi.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function cariKendaraan() {
    const plat = document.getElementById('plat_nomor').value.trim().toUpperCase();
    if (!plat) return;

    fetch('{{ route("petugas.transaksi.cari") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ plat_nomor: plat })
    })
    .then(r => r.json())
    .then(data => {
        if (data) {
            document.getElementById('info-kendaraan').style.display = 'block';
            document.getElementById('info-jenis').textContent = `${data.jenis_kendaraan} | ${data.warna || '-'} | ${data.pemilik || '-'}`;
            document.getElementById('jenis_kendaraan').value = data.jenis_kendaraan;
            document.getElementById('warna').value = data.warna || '';
            document.getElementById('pemilik').value = data.pemilik || '';

            // Auto-select tarif
            const opts = document.getElementById('id_tarif').options;
            for (let o of opts) {
                if (o.dataset.jenis === data.jenis_kendaraan) { o.selected = true; break; }
            }
        } else {
            document.getElementById('info-kendaraan').style.display = 'none';
        }
    });
}

document.getElementById('plat_nomor').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') cariKendaraan();
    this.value = this.value.toUpperCase();
});
</script>
@endpush
