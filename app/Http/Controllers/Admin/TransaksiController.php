<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TbTransaksi;
use Illuminate\Http\Request;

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

        $transaksis = $query->paginate(15)->withQueryString();
        return view('admin.transaksi.index', compact('transaksis'));
    }
}
