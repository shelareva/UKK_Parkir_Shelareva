<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TbLogAktivitas;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $query = TbLogAktivitas::with('user')->orderByDesc('waktu_aktivitas');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('aktivitas', 'like', "%$s%")
                  ->orWhereHas('user', fn($u) => $u->where('nama_lengkap', 'like', "%$s%"));
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_aktivitas', $request->tanggal);
        }

        $logs = $query->paginate(15)->withQueryString();
        return view('admin.log.index', compact('logs'));
    }
}
