# Dokumentasi Projek Toko Online

Projek ini adalah aplikasi E-Commerce (Toko Online) berbasis web yang dibangun menggunakan framework **Laravel**. Aplikasi ini mendukung dua peran utama, yaitu **Admin** dan **Pelanggan**, dengan fitur lengkap mulai dari manajemen produk hingga proses transaksi.

## 🚀 Teknologi yang Digunakan
- **Framework**: Laravel 10/11
- **Bahasa Pemrograman**: PHP
- **Database**: MySQL/MariaDB
- **Frontend**: Blade Templating, Vanilla CSS (Custom styling)
- **Tooling**: Vite (untuk aset frontend)

---

## 🛠️ Fitur Utama

### 1. Autentikasi & Multi-Role
- **Login & Register**: Sistem masuk dan pendaftaran terpisah untuk Pelanggan dan Admin.
- **Middleware**: Keamanan akses halaman berdasarkan status login dan role user.
- **Logout**: Fitur keluar akun yang aman.

### 2. Fitur Pelanggan (Customer)
- **Halaman Produk**: Menampilkan daftar produk yang tersedia beserta harga, stok, dan kategori.
- **Keranjang Belanja (Cart)**:
    - Menambah produk ke keranjang.
    - Mengatur jumlah (qty) produk (Tambah/Kurang).
    - Menghapus produk dari keranjang.
- **Checkout**: Proses pemesanan produk dari keranjang belanja.
- **Pesanan Saya (My Orders)**: Melihat riwayat pesanan dan status transaksi.
- **Bukti Pembayaran**: Fitur unggah bukti transfer/bayar untuk diproses oleh admin.
- **Invoice**: Melihat detail pesanan dalam format invoice.

### 3. Fitur Admin (Dashboard)
- **Manajemen Produk (CRUD)**:
    - Menambah produk baru (dengan gambar, kategori, dan stok).
    - Mengubah informasi produk.
    - Menghapus produk.
- **Manajemen Pesanan**:
    - Melihat semua daftar pesanan masuk dari pelanggan.
    - Memvalidasi bukti pembayaran.
    - Mengubah status pesanan (Contoh: Pending -> Processing -> Completed).
    - Menghapus riwayat pesanan jika diperlukan.

---

## 🗄️ Struktur Database Utama

### Tabel `users`
Menyimpan data pengguna (Admin & Pelanggan) dengan kolom pembeda `role`.

### Tabel `products`
Menyimpan informasi barang: `name`, `price`, `stock`, `category`, `description`, dan `image`.

### Tabel `carts` & `cart_items`
Menyimpan data keranjang belanja sementara milik pengguna sebelum melakukan checkout.

### Tabel `orders` & `order_items`
- **Orders**: Menyimpan data transaksi utama seperti `total_price`, `payment_method`, `status`, dan `payment_proof`.
- **Order Items**: Menyimpan rincian produk apa saja yang dibeli dalam satu transaksi.

---

## 🏁 Cara Instalasi (Lokal)

1. **Clone/Download** projek ini ke folder `www` (Laragon) atau `htdocs` (XAMPP).
2. Buka terminal di folder projek.
3. Jalankan perintah install dependensi:
   ```bash
   composer install
   npm install
   ```
4. Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database.
5. Generate kunci aplikasi:
   ```bash
   php artisan key:generate
   ```
6. Jalankan migrasi database:
   ```bash
   php artisan migrate
   ```
7. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   *Atau gunakan Laragon virtual host.*

---

## 🔑 Akun Demo
Untuk mencoba fitur admin dengan cepat, jalankan route berikut di browser:
`http://localhost:8000/buat-admin-cepat`

**Detail Akun Default:**
- **Email**: `admin@gmail.com`
- **Password**: `12345678`
- **Role**: Admin

---
*Dokumentasi ini dibuat secara otomatis untuk memberikan gambaran teknis mengenai progres projek Toko Online.*
