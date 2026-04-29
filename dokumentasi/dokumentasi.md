# 📘 Dokumentasi Project Toko Online (Laravel)

Dokumentasi ini berisi rangkuman detail fitur, alur kerja, struktur _database_, dan rekam jejak pengembangan dari aplikasi e-commerce sederhana berbasis Laravel.

## 👨‍💻 Informasi Project

- **Nama Project**: Toko Online
- **Framework**: Laravel
- **Tujuan**: Membuat website _e-commerce_ yang fungsional dengan fitur keranjang, _checkout_ langsung, dan panel admin untuk manajemen pesanan.

---

## 🌟 1. Fitur Aplikasi

Sistem ini terbagi menjadi dua hak akses utama: **Pelanggan (Front-End)** dan **Admin (Back-End)**.

### 🛍️ Sisi Pelanggan (Front-End)

- **Katalog Produk (Home):**
    - Menampilkan daftar produk dalam bentuk _grid/card_ yang rapi.
    - Informasi produk meliputi: Gambar, Nama, Harga, Deskripsi singkat, dan Sisa Stok.
- **Pencarian & Filter:**
    - Kolom pencarian untuk mencari produk berdasarkan nama.
    - Filter kategori cepat (Semua, Makanan, Minuman, Snack, Lainnya).
- **Sistem Pembelian (Dua Jalur):**
    - **Jalur Keranjang (+ Keranjang):** Memasukkan produk ke keranjang belanja untuk dibeli nanti secara bersamaan.
    - **Jalur Langsung (Beli Sekarang):** Memungkinkan pelanggan mengatur _Quantity_ (Qty) di halaman depan dan langsung menuju _checkout_ tanpa melewati keranjang.
- **Keranjang Belanja (Cart):**
    - Mengubah jumlah barang dengan tombol `+` (Tambah) dan `-` (Kurang). Jika Qty = 1 lalu dikurangi, item otomatis terhapus.
    - Tombol Hapus khusus untuk membuang produk dari keranjang.
    - Sistem validasi: Mencegah _checkout_ jika keranjang kosong (menampilkan notifikasi _error_ merah).
- **Checkout & Pembayaran:**
    - Validasi stok otomatis: Mencegah pelanggan membeli barang melebihi stok gudang.
    - Pemilihan metode pembayaran (Tunai/COD atau Transfer).
    - Halaman Invoice untuk menampilkan ID Pesanan, daftar produk, total harga, dan status.
- **Upload Bukti Pembayaran:**
    - Upload gambar bukti transfer (Validasi: JPG / PNG).
    - Disimpan dengan aman ke folder `public/uploads`.

### 🛡️ Sisi Admin (Back-End)

_(Hanya dapat diakses oleh user dengan email `admin@gmail.com`)_

- **Manajemen Produk (CRUD):**
    - Menambah, melihat, dan menghapus produk di database.
    - **Edit Lanjutan:** Admin dapat memperbarui Nama, Harga, Kategori, Deskripsi, dan Jumlah Stok.
    - **Upload Gambar Asli:** Admin dapat mengunggah foto produk yang akan langsung tayang di halaman depan.
- **Manajemen Pesanan (Order Management):**
    - Melihat daftar semua pesanan masuk dalam bentuk tabel.
    - **Detail Pesanan:** Melihat rincian spesifik barang yang dibeli pelanggan (misal: _Dada Ayam (x2)_).
    - **Update Status:** Mengubah status pesanan secara _real-time_ (_Pending_, _Paid_, _Sukses_, _Ditolak_).
    - **Review Bukti Pembayaran:** Melihat lampiran foto transfer dari pelanggan.
    - **Hapus Pesanan:** Membersihkan data pesanan (dilengkapi fitur _pop-up_ konfirmasi untuk mencegah salah hapus).

---

## 🎯 2. Alur Aplikasi (User Flow)

1. User masuk ke halaman **Home**.
2. User memilih produk (bisa menggunakan fitur cari/filter).
3. User menekan tombol **+ Keranjang** (atau **Beli Sekarang**).
4. User masuk ke halaman **Cart** dan menyesuaikan jumlah barang.
5. User menekan tombol **Checkout**.
6. User memilih metode pembayaran dan memproses pesanan.
7. Sistem membuat Order, mengurangi stok otomatis, dan memunculkan **Invoice**.
8. User mengunggah **Bukti Pembayaran** (jika memilih metode Transfer).
9. Admin mengecek bukti bayar dan melakukan **Update Status** pesanan.

---

## 🗄️ 3. Struktur & Relasi Database

Sistem ini didukung oleh 5 tabel utama yang saling berelasi erat:

### 📦 Tabel Utama

- **`products`**: `id`, `name`, `price`, `description`, `stock`, `image`, `category`, `timestamps`
- **`carts`**: `id`, `user_id`, `timestamps`
- **`orders`**: `id`, `user_id`, `total_price`, `payment_method`, `status`, `payment_proof`, `timestamps`

### 🔗 Tabel Pivot / Relasi

- **`cart_items`**: `id`, `cart_id`, `product_id`, `quantity`, `timestamps`
- **`order_items`**: `id`, `order_id`, `product_id`, `quantity`, `price`, `timestamps`
    > _Catatan: `price` disimpan di `order_items` agar riwayat harga di invoice tidak berubah meskipun admin mengubah harga produk di masa depan._

### 🔄 Peta Relasi (Eloquent)

- `Cart` **hasMany** `CartItem` | `CartItem` **belongsTo** `Product`
- `Order` **hasMany** `OrderItem` | `OrderItem` **belongsTo** `Product`

---

## 💡 4. Logika Teknis Khusus (Highlight)

- **Direct Checkout Session:** Menggunakan fungsi `session('direct_checkout')` untuk memisahkan jalur pembelian "Beli Sekarang" agar datanya tidak bentrok dengan data di dalam tabel keranjang.
- **File Storage Management:** Seluruh _file_ unggahan (bukti bayar & gambar produk) dikelola dalam satu pintu direktori yaitu `public/uploads` menggunakan `getClientOriginalName()` dan sistem _rename_ berbasis waktu (`time()`) untuk mencegah duplikasi nama _file_.
- **UI/UX Optimization:** Menggunakan _CSS inline_ dan internal yang dioptimalkan, seperti penggunaan `object-fit: cover` untuk menjaga proporsi gambar produk (agar tidak gepeng) dan implementasi Flexbox untuk tata letak yang responsif.

---

## ⚠️ 5. Riwayat Pemecahan Masalah (Troubleshooting)

- ❌ **Error:** `Unknown column updated_at`
    - ✔️ **Solusi:** Menambahkan method `$table->timestamps()` di dalam _file_ migration untuk tabel yang bersangkutan.
- ❌ **Error:** `Attempt to read property "name" on null`
    - ✔️ **Solusi:** Terjadi karena relasi produk terputus. Diselesaikan dengan mengisi tabel `products` dan memastikan `product_id` di keranjang memiliki pasangan data yang valid di tabel produk, serta menambahkan logika fallback di view (`{{ $item->product ? $item->product->name : 'Produk Dihapus' }}`).

---

## 🚧 6. Pengembangan Selanjutnya (To-Do List)

Project ini telah mencapai status **Mini E-Commerce Functional**. Beberapa ide untuk pengembangan (_scaling_) selanjutnya:

- [ ] Halaman "Pesanan Saya" (Order History) untuk melihat resi / status bagi pelanggan.
- [ ] Fitur Registrasi (Daftar Akun) mandiri untuk pengguna baru.
- [ ] Integrasi AJAX / Livewire agar keranjang bisa ter-update tanpa _reload_ halaman.
- [ ] Migrasi UI ke _framework_ CSS modern seperti Tailwind CSS atau Bootstrap.

---

✍️ **Dibuat oleh:** Mahasiswa Teknik Informatika  
📅 **Pembaruan Terakhir:** April 2026
