<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TbKendaraan;
use App\Models\TbLogAktivitas;
use App\Models\TbUser;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $query = TbKendaraan::with('user');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('plat_nomor', 'like', "%$s%")
                  ->orWhere('pemilik', 'like', "%$s%");
            });
        }
        $kendaraans = $query->orderBy('id_kendaraan')->paginate(10)->withQueryString();
        return view('admin.kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        $users = TbUser::where('status_aktif', 1)->orderBy('nama_lengkap')->get();
        return view('admin.kendaraan.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plat_nomor'      => 'required|string|max:15|unique:tb_kendaraan,plat_nomor',
            'jenis_kendaraan' => 'required|string|max:20',
            'warna'           => 'nullable|string|max:20',
            'pemilik'         => 'nullable|string|max:100',
            'id_user'         => 'nullable|exists:tb_user,id_user',
        ]);

        TbKendaraan::create($request->only('plat_nomor', 'jenis_kendaraan', 'warna', 'pemilik', 'id_user'));
        TbLogAktivitas::catat(auth()->id(), "Tambah Kendaraan: {$request->plat_nomor}");
        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(TbKendaraan $kendaraan)
    {
        $users = TbUser::where('status_aktif', 1)->orderBy('nama_lengkap')->get();
        return view('admin.kendaraan.edit', compact('kendaraan', 'users'));
    }

    public function update(Request $request, TbKendaraan $kendaraan)
    {
        $request->validate([
            'plat_nomor'      => 'required|string|max:15|unique:tb_kendaraan,plat_nomor,' . $kendaraan->id_kendaraan . ',id_kendaraan',
            'jenis_kendaraan' => 'required|string|max:20',
            'warna'           => 'nullable|string|max:20',
            'pemilik'         => 'nullable|string|max:100',
            'id_user'         => 'nullable|exists:tb_user,id_user',
        ]);

        $kendaraan->update($request->only('plat_nomor', 'jenis_kendaraan', 'warna', 'pemilik', 'id_user'));
        TbLogAktivitas::catat(auth()->id(), "Edit Kendaraan: {$request->plat_nomor}");
        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function destroy(TbKendaraan $kendaraan)
    {
        $plat = $kendaraan->plat_nomor;
        $kendaraan->delete();
        TbLogAktivitas::catat(auth()->id(), "Hapus Kendaraan: $plat");
        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil dihapus.');
    }
}
