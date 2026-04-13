<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\TbAreaParkir;
use App\Models\TbKendaraan;
use App\Models\TbLogAktivitas;
use App\Models\TbTarif;
use App\Models\TbTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = TbTransaksi::with(['kendaraan', 'area', 'user'])
            ->orderByDesc('id_parkir');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->whereHas('kendaraan', fn($q) => $q->where('plat_nomor', 'like', "%$s%"));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transaksis = $query->paginate(10)->withQueryString();
        return view('petugas.transaksi.index', compact('transaksis'));
    }

    public function masuk()
    {
        $areas  = TbAreaParkir::where('terisi', '<', DB::raw('kapasitas'))->get();
        $tarifs = TbTarif::all();
        return view('petugas.transaksi.masuk', compact('areas', 'tarifs'));
    }

    public function cariKendaraan(Request $request)
    {
        $kendaraan = TbKendaraan::where('plat_nomor', strtoupper($request->plat_nomor))->first();
        return response()->json($kendaraan);
    }

    public function simpanMasuk(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:15',
            'id_area'    => 'required|exists:tb_area_parkir,id_area',
            'id_tarif'   => 'required|exists:tb_tarif,id_tarif',
        ]);

        $platNomor = strtoupper(trim($request->plat_nomor));

        // Cek apakah kendaraan sudah parkir
        $kendaraan = TbKendaraan::where('plat_nomor', $platNomor)->first();
        if ($kendaraan) {
            $aktif = TbTransaksi::where('id_kendaraan', $kendaraan->id_kendaraan)
                ->where('status', 'masuk')->first();
            if ($aktif) {
                return back()->with('error', "Kendaraan $platNomor masih dalam status parkir.");
            }
        } else {
            // Auto-create kendaraan baru
            $tarif     = TbTarif::find($request->id_tarif);
            $kendaraan = TbKendaraan::create([
                'plat_nomor'      => $platNomor,
                'jenis_kendaraan' => $tarif->jenis_kendaraan,
                'warna'           => $request->warna ?? '-',
                'pemilik'         => $request->pemilik ?? '-',
            ]);
        }

        $area = TbAreaParkir::find($request->id_area);
        if ($area->terisi >= $area->kapasitas) {
            return back()->with('error', 'Area parkir sudah penuh.');
        }

        DB::transaction(function () use ($kendaraan, $request, $area) {
            TbTransaksi::create([
                'id_kendaraan'  => $kendaraan->id_kendaraan,
                'waktu_masuk'   => now(),
                'id_tarif'      => $request->id_tarif,
                'status'        => 'masuk',
                'id_user'       => auth()->id(),
                'id_area'       => $request->id_area,
                'no_transaksi'  => TbTransaksi::generateNoTransaksi(),
                'biaya_total'   => 0,
            ]);
            $area->increment('terisi');
        });

        TbLogAktivitas::catat(auth()->id(), "Transaksi Masuk: $platNomor");
        return redirect()->route('petugas.transaksi.index')->with('success', "Kendaraan $platNomor berhasil masuk.");
    }

    public function keluar(int $id)
    {
        $transaksi = TbTransaksi::with(['kendaraan', 'tarif', 'area'])->findOrFail($id);
        if ($transaksi->status === 'keluar') {
            return back()->with('error', 'Transaksi sudah selesai.');
        }
        return view('petugas.transaksi.keluar', compact('transaksi'));
    }

    public function simpanKeluar(Request $request, int $id)
    {
        $request->validate([
            'bayar' => 'required|numeric|min:0',
        ]);

        $transaksi = TbTransaksi::with(['kendaraan', 'tarif', 'area'])->findOrFail($id);

        if ($transaksi->status === 'keluar') {
            return back()->with('error', 'Transaksi sudah selesai.');
        }

        $waktuKeluar = now();
        $durasiMenit = $transaksi->waktu_masuk->diffInMinutes($waktuKeluar);
        $durasiJam   = (int) ceil($durasiMenit / 60);
        $biaya       = TbTransaksi::hitungBiaya($durasiJam, $transaksi->tarif->tarif_per_jam);

        DB::transaction(function () use ($transaksi, $waktuKeluar, $durasiJam, $biaya) {
            $transaksi->update([
                'waktu_keluar' => $waktuKeluar,
                'durasi_jam'   => $durasiJam,
                'biaya_total'  => $biaya,
                'status'       => 'keluar',
            ]);
            $transaksi->area->decrement('terisi');
        });

        TbLogAktivitas::catat(auth()->id(), "Transaksi Keluar: {$transaksi->kendaraan->plat_nomor}, Total: Rp " . number_format($biaya, 0, ',', '.'));

        return redirect()->route('petugas.transaksi.struk', $transaksi->id_parkir)
            ->with('success', 'Transaksi selesai.');
    }

    public function struk(int $id)
    {
        $transaksi = TbTransaksi::with(['kendaraan', 'tarif', 'area', 'user'])->findOrFail($id);
        return view('petugas.transaksi.struk', compact('transaksi'));
    }

    public function strukPdf(int $id)
    {
        $transaksi = TbTransaksi::with(['kendaraan', 'tarif', 'area', 'user'])->findOrFail($id);
        return view('petugas.transaksi.struk_pdf', compact('transaksi'));
    }
}
