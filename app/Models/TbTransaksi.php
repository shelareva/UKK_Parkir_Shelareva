<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbTransaksi extends Model
{
    protected $table = 'tb_transaksi';
    protected $primaryKey = 'id_parkir';

    protected $fillable = [
        'id_kendaraan', 'waktu_masuk', 'waktu_keluar',
        'id_tarif', 'durasi_jam', 'biaya_total',
        'status', 'id_user', 'id_area', 'no_transaksi',
    ];

    protected $casts = [
        'waktu_masuk'  => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    public function kendaraan()
    {
        return $this->belongsTo(TbKendaraan::class, 'id_kendaraan', 'id_kendaraan');
    }

    public function tarif()
    {
        return $this->belongsTo(TbTarif::class, 'id_tarif', 'id_tarif');
    }

    public function user()
    {
        return $this->belongsTo(TbUser::class, 'id_user', 'id_user');
    }

    public function area()
    {
        return $this->belongsTo(TbAreaParkir::class, 'id_area', 'id_area');
    }

    /**
     * Generate nomor transaksi unik
     */
    public static function generateNoTransaksi(): string
    {
        $prefix = 'TRK-' . date('Ymd');
        $last   = self::where('no_transaksi', 'like', $prefix . '%')
                      ->orderByDesc('id_parkir')
                      ->first();
        $seq    = $last ? (int) substr($last->no_transaksi, -4) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Hitung biaya berdasarkan durasi dan tarif
     */
    public static function hitungBiaya(int $durasiJam, float $tarifPerJam): float
    {
        $jam = max(1, $durasiJam); // minimal 1 jam
        return $jam * $tarifPerJam;
    }
}
