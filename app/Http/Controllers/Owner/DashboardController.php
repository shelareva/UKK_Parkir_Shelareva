<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\TbTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();
        $bulanIni = now()->format('Y-m');

        $stats = [
            'pendapatan_hari'   => TbTransaksi::whereDate('waktu_keluar', $today)->where('status', 'keluar')->sum('biaya_total'),
            'pendapatan_bulan'  => TbTransaksi::whereYear('waktu_keluar', now()->year)
                                    ->whereMonth('waktu_keluar', now()->month)
                                    ->where('status', 'keluar')->sum('biaya_total'),
            'total_transaksi'   => TbTransaksi::where('status', 'keluar')->count(),
            'rata_harian'       => TbTransaksi::where('status', 'keluar')
                                    ->whereMonth('waktu_keluar', now()->month)
                                    ->avg('biaya_total') ?? 0,
        ];

        // Grafik bulanan 6 bulan terakhir
        $grafik = TbTransaksi::select(
                DB::raw('YEAR(waktu_keluar) as tahun'),
                DB::raw('MONTH(waktu_keluar) as bulan'),
                DB::raw('SUM(biaya_total) as total')
            )
            ->where('status', 'keluar')
            ->whereBetween('waktu_keluar', [now()->subMonths(5)->startOfMonth(), now()->endOfMonth()])
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')->orderBy('bulan')
            ->get();

        $bulanLabels = [];
        $bulanData   = [];
        $namaBulan   = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        for ($i = 5; $i >= 0; $i--) {
            $dt = now()->subMonths($i);
            $bulanLabels[] = $namaBulan[$dt->month];
            $found = $grafik->first(fn($g) => $g->tahun == $dt->year && $g->bulan == $dt->month);
            $bulanData[] = $found ? $found->total : 0;
        }

        $transaksiTerbaru = TbTransaksi::with(['kendaraan', 'area'])
            ->where('status', 'keluar')
            ->orderByDesc('waktu_keluar')
            ->limit(10)
            ->get();

        return view('owner.dashboard', compact('stats', 'bulanLabels', 'bulanData', 'transaksiTerbaru'));
    }

    public function rekap(Request $request)
    {
        $dari   = $request->dari   ?? now()->startOfMonth()->toDateString();
        $sampai = $request->sampai ?? now()->toDateString();

        $transaksis = TbTransaksi::with(['kendaraan', 'area', 'user'])
            ->where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->orderByDesc('waktu_keluar')
            ->paginate(15)
            ->withQueryString();

        $totalPendapatan = TbTransaksi::where('status', 'keluar')
            ->whereBetween('waktu_keluar', [$dari . ' 00:00:00', $sampai . ' 23:59:59'])
            ->sum('biaya_total');

        return view('owner.rekap', compact('transaksis', 'totalPendapatan', 'dari', 'sampai'));
    }
}
