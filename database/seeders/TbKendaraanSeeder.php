<?php

namespace Database\Seeders;

use App\Models\TbKendaraan;
use Illuminate\Database\Seeder;

class TbKendaraanSeeder extends Seeder
{
    public function run(): void
    {
        $kendaraans = [
            ['plat_nomor' => 'B 1234 ABC', 'jenis_kendaraan' => 'mobil',  'warna' => 'Putih',  'pemilik' => 'Budi Santoso'],
            ['plat_nomor' => 'D 5678 DEF', 'jenis_kendaraan' => 'motor',  'warna' => 'Merah',  'pemilik' => 'Siti Rahayu'],
            ['plat_nomor' => 'F 9876 GHI', 'jenis_kendaraan' => 'mobil',  'warna' => 'Hitam',  'pemilik' => 'Andi Wijaya'],
            ['plat_nomor' => 'B 1111 JKL', 'jenis_kendaraan' => 'motor',  'warna' => 'Biru',   'pemilik' => 'Dewi Lestari'],
            ['plat_nomor' => 'E 2222 MNO', 'jenis_kendaraan' => 'motor',  'warna' => 'Hijau',  'pemilik' => 'Rudi Hartono'],
            ['plat_nomor' => 'B 3333 PQR', 'jenis_kendaraan' => 'mobil',  'warna' => 'Silver', 'pemilik' => 'Maya Sari'],
        ];

        foreach ($kendaraans as $k) {
            TbKendaraan::create($k);
        }
    }
}
