<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| 1. GUEST ROUTES (Pintu Masuk - Belum Login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Login untuk Pelanggan Biasa
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);

    // Login Khusus Admin
    Route::get('/admin/login', [LoginController::class, 'adminIndex']);
    Route::post('/admin/login', [LoginController::class, 'adminAuthenticate']);

    // Register Khusus Pelanggan
    Route::get('/register', [RegisterController::class, 'index']);
    Route::post('/register', [RegisterController::class, 'store']);

    // Register Khusus Admin
    Route::get('/admin/register', [RegisterController::class, 'adminIndex']);
    Route::post('/admin/register', [RegisterController::class, 'adminStore']);
});

/*
|--------------------------------------------------------------------------
| 2. AUTH ROUTES (Sudah Login - Umum/Pelanggan)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // Halaman Utama & Logout
    Route::get('/', [ProductController::class, 'index'])->name('home');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Fitur Keranjang (Hanya Pelanggan)
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::post('/cart/increase/{id}', [CartController::class, 'increase']);
    Route::post('/cart/decrease/{id}', [CartController::class, 'decrease']);
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Fitur Checkout & Pesanan Saya
    Route::get('/checkout', [OrderController::class, 'checkout']);
    Route::post('/checkout/direct', [OrderController::class, 'directCheckout'])->name('checkout.direct');
    Route::post('/checkout/process', [OrderController::class, 'process']);
    Route::get('/my-orders', [OrderController::class, 'myOrders']);
    
    // Invoice & Bukti Bayar
    Route::get('/invoice/{id}', [OrderController::class, 'invoice']);
    Route::post('/upload-proof/{id}', [OrderController::class, 'uploadProof']);
});

/*
|--------------------------------------------------------------------------
| 3. ADMIN ONLY ROUTES (Khusus Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Manajemen Produk
    Route::get('/products', [ProductController::class, 'adminIndex']);
    Route::post('/products/add', [ProductController::class, 'store']);
    Route::get('/products/edit/{id}', [ProductController::class, 'edit']);
    Route::put('/products/update/{id}', [ProductController::class, 'update']);
    Route::delete('/products/delete/{id}', [ProductController::class, 'destroy']);
    
    // Manajemen Pesanan Pelanggan
    Route::get('/orders', [OrderController::class, 'adminOrders']);
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status');
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| 4. SHORTCUT PEMBUAT ADMIN (Jalankan sekali di browser)
|--------------------------------------------------------------------------
*/
Route::get('/buat-admin-cepat', function () {
    // Cek dulu apakah email ini sudah terdaftar atau belum
    $cek = User::where('email', 'admin@gmail.com')->first();
    
    if (!$cek) {
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@gmail.com',
            'password' => Hash::make('12345678'), // Passwordnya: 12345678
            'role'     => 'admin', 
        ]);
        return "Akun Admin Berhasil Dibuat! Silahkan login dengan email: admin@gmail.com dan password: 12345678";
    }

    return "Akun admin@gmail.com sudah ada sebelumnya.";
});