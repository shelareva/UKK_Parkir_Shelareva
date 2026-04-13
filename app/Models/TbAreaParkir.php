<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbAreaParkir extends Model
{
    protected $table = 'tb_area_parkir';
    protected $primaryKey = 'id_area';

    protected $fillable = ['nama_area', 'kapasitas', 'terisi'];

    public function transaksi()
    {
        return $this->hasMany(TbTransaksi::class, 'id_area', 'id_area');
    }

    public function getSlotsAvailableAttribute(): int
    {
        return $this->kapasitas - $this->terisi;
    }
}
