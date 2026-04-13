<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TbLogAktivitas;
use App\Models\TbUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = TbUser::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%$s%")
                  ->orWhere('username', 'like', "%$s%");
            });
        }
        $users = $query->orderBy('id_user')->paginate(10)->withQueryString();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'username'     => 'required|string|max:50|unique:tb_user,username',
            'password'     => 'required|string|min:6|confirmed',
            'role'         => 'required|in:admin,petugas,owner',
        ]);

        TbUser::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
            'status_aktif' => $request->boolean('status_aktif', true) ? 1 : 0,
        ]);

        TbLogAktivitas::catat(auth()->id(), "Tambah User: {$request->username}");
        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(TbUser $user)
    {
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, TbUser $user)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'username'     => 'required|string|max:50|unique:tb_user,username,' . $user->id_user . ',id_user',
            'password'     => 'nullable|string|min:6|confirmed',
            'role'         => 'required|in:admin,petugas,owner',
        ]);

        $data = [
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'role'         => $request->role,
            'status_aktif' => $request->boolean('status_aktif') ? 1 : 0,
        ];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        TbLogAktivitas::catat(auth()->id(), "Edit User: {$request->username}");
        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(TbUser $user)
    {
        if ($user->id_user === auth()->id()) {
            return back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $username = $user->username;
        $user->delete();
        TbLogAktivitas::catat(auth()->id(), "Hapus User: $username");
        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus.');
    }
}
