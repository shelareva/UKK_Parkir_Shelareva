<?php

namespace Database\Seeders;

use App\Models\TbAreaParkir;
use App\Models\TbTransaksi;
use Illuminate\Database\Seeder;

class TbTransaksiSeeder extends Seeder
{
    public function run(): void
    {
        // Beberapa transaksi selesai (keluar)
        $selesai = [
            ['id_kendaraan' => 1, 'id_tarif' => 2, 'id_area' => 1, 'id_user' => 2, 'durasi' => 2],
            ['id_kendaraan' => 2, 'id_tarif' => 1, 'id_area' => 1, 'id_user' => 2, 'durasi' => 3],
            ['id_kendaraan' => 3, 'id_tarif' => 2, 'id_area' => 2, 'id_user' => 3, 'durasi' => 1],
            ['id_kendaraan' => 4, 'id_tarif' => 1, 'id_area' => 2, 'id_user' => 2, 'durasi' => 4],
            ['id_kendaraan' => 6, 'id_tarif' => 2, 'id_area' => 3, 'id_user' => 3, 'durasi' => 2],
        ];

        foreach ($selesai as $i => $t) {
            $masuk  = now()->subHours($t['durasi'] + 1);
            $keluar = now()->subHour();
            $tarif  = \App\Models\TbTarif::find($t['id_tarif']);
            $biaya  = TbTransaksi::hitungBiaya($t['durasi'], $tarif->tarif_per_jam);

            TbTransaksi::create([
                'id_kendaraan' => $t['id_kendaraan'],
                'waktu_masuk'  => $masuk,
                'waktu_keluar' => $keluar,
                'id_tarif'     => $t['id_tarif'],
                'durasi_jam'   => $t['durasi'],
                'biaya_total'  => $biaya,
                'status'       => 'keluar',
                'id_user'      => $t['id_user'],
                'id_area'      => $t['id_area'],
                'no_transaksi' => TbTransaksi::generateNoTransaksi(),
            ]);
        }

        // 1 transaksi aktif (masih parkir)
        TbTransaksi::create([
            'id_kendaraan' => 5,
            'waktu_masuk'  => now()->subHours(2),
            'id_tarif'     => 1,
            'status'       => 'masuk',
            'id_user'      => 2,
            'id_area'      => 1,
            'no_transaksi' => TbTransaksi::generateNoTransaksi(),
            'biaya_total'  => 0,
        ]);

        // Update terisi area
        TbAreaParkir::find(1)->update(['terisi' => 1]);
    }
}
