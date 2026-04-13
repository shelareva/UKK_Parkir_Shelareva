@extends('layouts.app')
@section('title', 'Struk Parkir')

@section('sidebar-menu')
    <div class="sidebar-section">Transaksi</div>
    <a href="{{ route('petugas.dashboard') }}"        class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    <a href="{{ route('petugas.transaksi.masuk') }}"  class="nav-item"><i class="fas fa-sign-in-alt"></i> Transaksi Masuk</a>
    <a href="{{ route('petugas.transaksi.index') }}"  class="nav-item active"><i class="fas fa-list"></i> Daftar Transaksi</a>
@endsection

@section('content')
<div class="page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Log Parkir</h1>
        <p>Detail transaksi parkir</p>
    </div>
    <div style="display:flex;gap:8px;">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
        <a href="{{ route('petugas.transaksi.struk-pdf', $transaksi->id_parkir) }}" target="_blank" class="btn btn-secondary"><i class="fas fa-file-pdf"></i> PDF</a>
        <a href="{{ route('petugas.transaksi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<div style="max-width:420px;margin:0 auto;">
    <div class="card" id="struk-print">
        <div class="card-body" style="padding:28px;">
            <!-- Header -->
            <div style="text-align:center;margin-bottom:20px;padding-bottom:16px;border-bottom:2px dashed #fbcfe8;">
                <div style="width:50px;height:50px;background:linear-gradient(135deg,#f472b6,#db2777);border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:22px;font-weight:800;margin:0 auto 10px;">P</div>
                <h2 style="font-size:16px;font-weight:700;color:#1f2937;">PARKIR MAJU BERSAMA</h2>
                <p style="font-size:11px;color:#9ca3af;">Jl. Contoh No. 123, Jakarta</p>
                <p style="font-size:11px;color:#9ca3af;">Telp. (021) 1234-5678</p>
                <div style="margin-top:10px;font-size:13px;font-weight:700;color:#ec4899;letter-spacing:1px;">STRUK PARKIR</div>
            </div>

            <!-- Detail -->
            <table style="width:100%;font-size:13px;margin-bottom:16px;">
                <tr>
                    <td style="color:#9ca3af;padding:4px 0;width:45%;">No. Transaksi</td>
                    <td style="font-weight:600;">: {{ $transaksi->no_transaksi }}</td>
                </tr>
                <tr>
                    <td style="color:#9ca3af;padding:4px 0;">Plat Nomor</td>
                    <td style="font-weight:600;">: {{ $transaksi->kendaraan->plat_nomor }}</td>
                </tr>
                <tr>
                    <td style="color:#9ca3af;padding:4px 0;">Jenis Kendaraan</td>
                    <td>: {{ ucfirst($transaksi->kendaraan->jenis_kendaraan) }}</td>
                </tr>
                <tr>
                    <td style="color:#9ca3af;padding:4px 0;">Area Parkir</td>
                    <td>: {{ $transaksi->area->nama_area }}</td>
                </tr>
                <tr>
                    <td style="color:#9ca3af;padding:4px 0;">Waktu Masuk</td>
                    <td>: {{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td style="color:#9ca3af;padding:4px 0;">Waktu Keluar</td>
                    <td>: {{ $transaksi->waktu_keluar ? $transaksi->waktu_keluar->format('d/m/Y H:i') : '-' }}</td>
                </tr>
                <tr>
                    <td style="color:#9ca3af;padding:4px 0;">Durasi</td>
                    <td>: {{ $transaksi->durasi_jam ?? 0 }} jam</td>
                </tr>
                <tr>
                    <td style="color:#9ca3af;padding:4px 0;">Tarif</td>
                    <td>: Rp {{ number_format($transaksi->tarif->tarif_per_jam, 0, ',', '.') }}/jam</td>
                </tr>
            </table>

            <!-- Total -->
            <div style="border-top:2px dashed #fbcfe8;padding-top:14px;margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;font-size:14px;font-weight:700;color:#1f2937;margin-bottom:6px;">
                    <span>Total Bayar</span>
                    <span style="color:#ec4899;">Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Footer -->
            <div style="text-align:center;padding-top:14px;border-top:2px dashed #fbcfe8;">
                <p style="font-size:12px;color:#9ca3af;">Terima kasih, selamat jalan!</p>
                <p style="font-size:11px;color:#9ca3af;margin-top:4px;">{{ $transaksi->waktu_keluar ? $transaksi->waktu_keluar->format('d/m/Y H:i:s') : now()->format('d/m/Y H:i:s') }}</p>
                <p style="font-size:11px;color:#fbcfe8;margin-top:8px;">Simpan struk ini sebagai bukti pembayaran</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
@media print {
    .sidebar, .topbar, .page-header .btn, .btn { display: none !important; }
    .main-wrapper { margin-left: 0 !important; }
    .page-content { padding: 0 !important; }
    #struk-print { box-shadow: none !important; border: none !important; max-width: 100% !important; }
}
</style>
@endpush
