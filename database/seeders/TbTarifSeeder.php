<?php

namespace Database\Seeders;

use App\Models\TbTarif;
use Illuminate\Database\Seeder;

class TbTarifSeeder extends Seeder
{
    public function run(): void
    {
        $tarifs = [
            ['jenis_kendaraan' => 'motor',   'tarif_per_jam' => 2000],
            ['jenis_kendaraan' => 'mobil',   'tarif_per_jam' => 4000],
            ['jenis_kendaraan' => 'lainnya', 'tarif_per_jam' => 6000],
        ];

        foreach ($tarifs as $tarif) {
            TbTarif::create($tarif);
        }
    }
}
