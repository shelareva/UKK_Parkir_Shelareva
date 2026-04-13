@extends('layouts.app')
@section('title', 'Transaksi Keluar')

@section('sidebar-menu')
    <div class="sidebar-section">Transaksi</div>
    <a href="{{ route('petugas.dashboard') }}"        class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="{{ route('petugas.transaksi.masuk') }}"  class="nav-item"><i class="fas fa-sign-in-alt"></i> Transaksi Masuk</a>
    <a href="{{ route('petugas.transaksi.index') }}"  class="nav-item active"><i class="fas fa-list"></i> Daftar Transaksi</a>
@endsection

@section('content')
<div class="page-header">
    <h1>Transaksi Keluar</h1>
    <p>Selesaikan transaksi kendaraan</p>
</div>

@php
    $now        = now();
    $durasiMenit = $transaksi->waktu_masuk->diffInMinutes($now);
    $durasiJam   = (int) ceil($durasiMenit / 60);
    $biaya       = max(1, $durasiJam) * $transaksi->tarif->tarif_per_jam;
@endphp

<div class="grid-2">
    <div class="card">
        <div class="card-header"><h3>Data Transaksi</h3></div>
        <div class="card-body">
            <table style="width:100%;font-size:13px;">
                <tr><td style="color:#9ca3af;padding:6px 0;width:40%;">Plat Nomor</td><td><strong>{{ $transaksi->kendaraan->plat_nomor }}</strong></td></tr>
                <tr><td style="color:#9ca3af;padding:6px 0;">Jenis</td><td>{{ ucfirst($transaksi->kendaraan->jenis_kendaraan) }}</td></tr>
                <tr><td style="color:#9ca3af;padding:6px 0;">Area Parkir</td><td>{{ $transaksi->area->nama_area }}</td></tr>
                <tr><td style="color:#9ca3af;padding:6px 0;">Waktu Masuk</td><td>{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</td></tr>
                <tr><td style="color:#9ca3af;padding:6px 0;">Waktu Keluar</td><td>{{ $now->format('d/m/Y H:i') }}</td></tr>
                <tr><td style="color:#9ca3af;padding:6px 0;">Durasi</td><td>{{ $durasiJam }} jam {{ $durasiMenit % 60 }} menit</td></tr>
                <tr><td style="color:#9ca3af;padding:6px 0;">Tarif</td><td>Rp {{ number_format($transaksi->tarif->tarif_per_jam, 0, ',', '.') }}/jam</td></tr>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><h3>Pembayaran</h3></div>
        <div class="card-body">
            <div style="background:linear-gradient(135deg,#fdf2f8,#fce7f3);border-radius:12px;padding:20px;margin-bottom:20px;text-align:center;">
                <p style="font-size:13px;color:#9ca3af;margin-bottom:4px;">Total Biaya</p>
                <h2 style="font-size:32px;font-weight:700;color:#ec4899;">Rp {{ number_format($biaya, 0, ',', '.') }}</h2>
            </div>

            <form action="{{ route('petugas.transaksi.simpan-keluar', $transaksi->id_parkir) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Bayar (Rp)</label>
                    <input type="number" name="bayar" id="bayar" class="form-control @error('bayar') is-invalid @enderror"
                           placeholder="Masukkan nominal bayar" min="{{ $biaya }}" value="{{ old('bayar') }}"
                           oninput="hitungKembalian({{ $biaya }})">
                    @error('bayar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Kembalian</label>
                    <input type="text" id="kembalian" class="form-control" readonly style="background:#dcfce7;color:#16a34a;font-weight:600;" value="Rp 0">
                </div>
                <div style="display:flex;gap:10px;margin-top:8px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan & Cetak</button>
                    <a href="{{ route('petugas.transaksi.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function hitungKembalian(biaya) {
    const bayar = parseFloat(document.getElementById('bayar').value) || 0;
    const kembalian = bayar - biaya;
    const el = document.getElementById('kembalian');
    if (kembalian >= 0) {
        el.value = 'Rp ' + kembalian.toLocaleString('id-ID');
        el.style.background = '#dcfce7';
        el.style.color = '#16a34a';
    } else {
        el.value = 'Kurang Rp ' + Math.abs(kembalian).toLocaleString('id-ID');
        el.style.background = '#fee2e2';
        el.style.color = '#dc2626';
    }
}
</script>
@endpush
