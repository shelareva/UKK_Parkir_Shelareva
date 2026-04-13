<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\TbTransaksi;
use App\Models\TbAreaParkir;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $stats = [
            'masuk_hari_ini'   => TbTransaksi::whereDate('waktu_masuk', $today)->count(),
            'keluar_hari_ini'  => TbTransaksi::whereDate('waktu_keluar', $today)->where('status', 'keluar')->count(),
            'sedang_parkir'    => TbTransaksi::where('status', 'masuk')->count(),
            'pendapatan_hari'  => TbTransaksi::whereDate('waktu_keluar', $today)->where('status', 'keluar')->sum('biaya_total'),
        ];

        $transaksiAktif = TbTransaksi::with(['kendaraan', 'area'])
            ->where('status', 'masuk')
            ->orderByDesc('waktu_masuk')
            ->limit(5)
            ->get();

        $areas = TbAreaParkir::all();

        return view('petugas.dashboard', compact('stats', 'transaksiAktif', 'areas'));
    }
}
