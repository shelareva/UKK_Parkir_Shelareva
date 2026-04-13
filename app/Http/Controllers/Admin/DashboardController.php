<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TbTransaksi;
use App\Models\TbUser;
use App\Models\TbAreaParkir;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'kendaraan_masuk'  => TbTransaksi::whereDate('waktu_masuk', $today)->count(),
            'kendaraan_keluar' => TbTransaksi::whereDate('waktu_keluar', $today)->where('status', 'keluar')->count(),
            'pendapatan_hari'  => TbTransaksi::whereDate('waktu_keluar', $today)->where('status', 'keluar')->sum('biaya_total'),
            'slot_tersedia'    => TbAreaParkir::sum(DB::raw('kapasitas - terisi')),
        ];

        // Grafik pendapatan 7 hari terakhir
        $grafik = TbTransaksi::select(
                DB::raw('DATE(waktu_keluar) as tanggal'),
                DB::raw('SUM(biaya_total) as total')
            )
            ->where('status', 'keluar')
            ->whereBetween('waktu_keluar', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->keyBy('tanggal');

        $labels  = [];
        $data    = [];
        $days    = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        for ($i = 6; $i >= 0; $i--) {
            $date      = now()->subDays($i)->toDateString();
            $labels[]  = $days[now()->subDays($i)->dayOfWeek];
            $data[]    = $grafik[$date]->total ?? 0;
        }

        $transaksiTerbaru = TbTransaksi::with(['kendaraan', 'area'])
            ->orderByDesc('id_parkir')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'labels', 'data', 'transaksiTerbaru'));
    }
}
