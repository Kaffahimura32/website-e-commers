<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Form Daftar User/Pelanggan
    public function index() {
        return view('register');
    }

    // Proses Simpan User
    public function store(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3'
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['role'] = 'customer'; // Otomatis jadi pelanggan

        User::create($validatedData);

        return redirect('/login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    // Form Daftar Admin (Opsional)
    public function adminIndex() {
        return view('admin.register');
    }

    // Proses Simpan Admin
    public function adminStore(Request $request) {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:3'
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $validatedData['role'] = 'admin'; // Set sebagai admin

        User::create($validatedData);

        return redirect('/admin/login')->with('success', 'Akun Admin berhasil dibuat!');
    }
}