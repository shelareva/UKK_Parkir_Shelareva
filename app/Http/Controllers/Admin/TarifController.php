<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TbLogAktivitas;
use App\Models\TbTarif;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = TbTarif::orderBy('id_tarif')->paginate(10);
        return view('admin.tarif.index', compact('tarifs'));
    }

    public function create()
    {
        return view('admin.tarif.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam'   => 'required|numeric|min:0',
        ]);

        TbTarif::create($request->only('jenis_kendaraan', 'tarif_per_jam'));
        TbLogAktivitas::catat(auth()->id(), "Tambah Tarif: {$request->jenis_kendaraan}");
        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil ditambahkan.');
    }

    public function edit(TbTarif $tarif)
    {
        return view('admin.tarif.edit', compact('tarif'));
    }

    public function update(Request $request, TbTarif $tarif)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam'   => 'required|numeric|min:0',
        ]);

        $tarif->update($request->only('jenis_kendaraan', 'tarif_per_jam'));
        TbLogAktivitas::catat(auth()->id(), "Edit Tarif: {$request->jenis_kendaraan}");
        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil diperbarui.');
    }

    public function destroy(TbTarif $tarif)
    {
        $jenis = $tarif->jenis_kendaraan;
        $tarif->delete();
        TbLogAktivitas::catat(auth()->id(), "Hapus Tarif: $jenis");
        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil dihapus.');
    }
}
