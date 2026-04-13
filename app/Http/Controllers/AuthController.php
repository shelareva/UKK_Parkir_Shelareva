<?php

namespace App\Http\Controllers;

use App\Models\TbLogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = [
            'username'     => $request->username,
            'password'     => $request->password,
            'status_aktif' => 1,
        ];

        if (Auth::attempt($credentials, $request->boolean('ingat_saya'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            TbLogAktivitas::catat($user->id_user, 'Login ke sistem');
            return $this->redirectByRole($user->role);
        }

        return back()->withErrors(['username' => 'Username atau password salah, atau akun tidak aktif.'])->withInput();
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            TbLogAktivitas::catat(Auth::id(), 'Logout dari sistem');
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            'owner'   => redirect()->route('owner.dashboard'),
            default   => redirect()->route('login'),
        };
    }
}
