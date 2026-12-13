<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login administrator
    public function login(Request $request)
    {
        // Memvalidasi input username dan password
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Memeriksa kecocokan username dan password
        if (Auth::attempt($credentials)) {
            // Memperbarui session setelah login berhasil
            $request->session()->regenerate();

            // Mengarahkan admin ke dashboard
            return redirect()->route('admin.dashboard');
        }

        // Kembali ke halaman login jika gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    // Memproses logout administrator
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghapus session pengguna
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Kembali ke halaman login
        return redirect()->route('login');
    }
}