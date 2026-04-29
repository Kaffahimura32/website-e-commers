<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // --- 🚪 PINTU LOGIN PELANGGAN (USER) ---
    
    public function index()
    {
        // Menampilkan resources/views/login.blade.php
        return view('login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            // Cek jika yang login BUKAN customer, paksa keluar
            if (auth()->user()->role !== 'customer') {
                Auth::logout();
                return back()->with('loginError', 'Pintu ini khusus untuk Pelanggan!')->withInput();
            }

            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->with('loginError', 'Email atau Password salah!')->withInput();
    }

    // --- 🔐 PINTU LOGIN KHUSUS ADMIN ---

    public function adminIndex()
    {
        // Menampilkan resources/views/admin/login.blade.php
        return view('admin.login');
    }

    public function adminAuthenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            // Cek jika yang login ADALAH admin
            if (auth()->user()->role === 'admin') {
                $request->session()->regenerate();
                return redirect()->intended('/admin/products');
            }

            // Jika pelanggan mencoba masuk ke pintu admin, tendang keluar
            Auth::logout();
            return back()->with('loginError', 'Akses ditolak! Anda bukan Admin.')->withInput();
        }

        return back()->with('loginError', 'Email atau Password Admin salah!')->withInput();
    }

    // --- 🚪 LOGOUT ---

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Setelah logout, kita arahkan ke halaman login utama
        return redirect('/login');
    }
}