<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir - {{ $transaksi->no_transaksi }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 12px; color: #000; background: #fff; padding: 20px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .row { display: flex; justify-content: space-between; margin: 3px 0; }
        .label { color: #555; }
        .total-row { font-size: 14px; font-weight: bold; margin-top: 6px; }
        .footer { text-align: center; margin-top: 12px; font-size: 11px; color: #555; }
        @media print { body { padding: 0; } }
    </style>
</head>
<body>
    <div class="center bold" style="font-size:16px;">PARKIR MAJU BERSAMA</div>
    <div class="center">Jl. Contoh No. 123, Jakarta</div>
    <div class="center">Telp. (021) 1234-5678</div>
    <div class="divider"></div>
    <div class="center bold">STRUK PARKIR</div>
    <div class="divider"></div>

    <div class="row"><span class="label">No. Transaksi</span><span>{{ $transaksi->no_transaksi }}</span></div>
    <div class="row"><span class="label">Plat Nomor</span><span class="bold">{{ $transaksi->kendaraan->plat_nomor }}</span></div>
    <div class="row"><span class="label">Jenis</span><span>{{ ucfirst($transaksi->kendaraan->jenis_kendaraan) }}</span></div>
    <div class="row"><span class="label">Area Parkir</span><span>{{ $transaksi->area->nama_area }}</span></div>
    <div class="row"><span class="label">Waktu Masuk</span><span>{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span class="label">Waktu Keluar</span><span>{{ $transaksi->waktu_keluar ? $transaksi->waktu_keluar->format('d/m/Y H:i') : '-' }}</span></div>
    <div class="row"><span class="label">Durasi</span><span>{{ $transaksi->durasi_jam ?? 0 }} jam</span></div>
    <div class="row"><span class="label">Tarif</span><span>Rp {{ number_format($transaksi->tarif->tarif_per_jam, 0, ',', '.') }}/jam</span></div>

    <div class="divider"></div>
    <div class="row total-row">
        <span>TOTAL BAYAR</span>
        <span>Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}</span>
    </div>
    <div class="divider"></div>

    <div class="footer">
        <p>Terima kasih, selamat jalan!</p>
        <p>{{ $transaksi->waktu_keluar ? $transaksi->waktu_keluar->format('d/m/Y H:i:s') : now()->format('d/m/Y H:i:s') }}</p>
        <p>Simpan struk ini sebagai bukti pembayaran</p>
    </div>

    <script>window.onload = function() { window.print(); }</script>
</body>
</html>
