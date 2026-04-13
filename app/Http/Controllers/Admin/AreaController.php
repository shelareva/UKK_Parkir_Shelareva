<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TbAreaParkir;
use App\Models\TbLogAktivitas;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        $areas = TbAreaParkir::orderBy('id_area')->paginate(10);
        return view('admin.area.index', compact('areas'));
    }

    public function create()
    {
        return view('admin.area.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_area' => 'required|string|max:50',
            'kapasitas' => 'required|integer|min:1',
        ]);

        TbAreaParkir::create([
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas,
            'terisi'    => 0,
        ]);
        TbLogAktivitas::catat(auth()->id(), "Tambah Area: {$request->nama_area}");
        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil ditambahkan.');
    }

    public function edit(TbAreaParkir $area)
    {
        return view('admin.area.edit', compact('area'));
    }

    public function update(Request $request, TbAreaParkir $area)
    {
        $request->validate([
            'nama_area' => 'required|string|max:50',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $area->update($request->only('nama_area', 'kapasitas'));
        TbLogAktivitas::catat(auth()->id(), "Edit Area: {$request->nama_area}");
        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil diperbarui.');
    }

    public function destroy(TbAreaParkir $area)
    {
        $nama = $area->nama_area;
        $area->delete();
        TbLogAktivitas::catat(auth()->id(), "Hapus Area: $nama");
        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil dihapus.');
    }
}
