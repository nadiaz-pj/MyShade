<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        // Kalau sudah login, redirect ke dashboard
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Cari admin berdasarkan username
        $admin = Admin::where('username', $request->username)->first();

        // Cek apakah admin ada dan password sesuai
        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return redirect()->back()
                             ->with('error', 'Username atau password salah!')
                             ->withInput();
        }

        // Simpan session login
        session([
            'admin_logged_in' => true,
            'admin_id'        => $admin->id_admin,
            'admin_username'  => $admin->username,
        ]);

        return redirect()->route('admin.dashboard')
                         ->with('success', 'Selamat datang, ' . $admin->username . '!');
    }

    // Logout
    public function logout()
    {
        // Hapus semua session admin
        session()->forget([
            'admin_logged_in',
            'admin_id',
            'admin_username',
        ]);

        return redirect()->route('admin.login')
                         ->with('success', 'Berhasil logout!');
    }
}
