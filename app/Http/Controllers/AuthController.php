<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm() {
        $title = 'Login';
        return view('auth.login', compact('title'));
    }

    public function login(Request $request) {
        // Mengambil hanya input 'username' dan 'password' dari request
        $credentials = $request->only('username', 'password');

        // Mencoba melakukan autentifikasi dengan data yang diberikan
        if (Auth::attempt($credentials)) {
            // Jika berhasil, regenerasi session untuk mencegah session fixation attack
            $request->session()->regenerate();
            // Redirect ke halaman aspirasi
            return redirect()->route('aspirasi.index')->with('success', 'Login berhasil!');
        }
            // Jika autentidikasi gagal, kembali ke halaman sebelumnya dengan pesan error
            return back()->withErrors(['username' => 'Username atau password salah']);
    }

    public function logout(Request $request) {
        // Melakukan proses logout pengguna yang sedang login
        Auth::logout();
        // Menghapus semua sesi pengguna untuk mencegah sesi yang masih aktif setelah logout
        $request->session()->invalidate();
        // Menghasilkan kembali token sesi baru untuk menghindari serangan CSRF
        $request->session()->regenerateToken();
        // Redirect ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Logout berhasil.');
    }
}