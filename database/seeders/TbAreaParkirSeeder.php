<?php

namespace Database\Seeders;

use App\Models\TbAreaParkir;
use Illuminate\Database\Seeder;

class TbAreaParkirSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            ['nama_area' => 'A - Lantai 1', 'kapasitas' => 40, 'terisi' => 0],
            ['nama_area' => 'B - Lantai 2', 'kapasitas' => 40, 'terisi' => 0],
            ['nama_area' => 'C - Lantai 3', 'kapasitas' => 30, 'terisi' => 0],
            ['nama_area' => 'D - Basement', 'kapasitas' => 30, 'terisi' => 0],
        ];

        foreach ($areas as $area) {
            TbAreaParkir::create($area);
        }
    }
}
