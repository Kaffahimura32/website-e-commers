<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOKO - Minimalist E-Commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #2D4F3C; /* Dark Green from the image */
            --bg-light: #F8F9F8;
            --white: #ffffff;
            --gray-light: #F0F2F0;
            --gray-medium: #E0E0E0;
            --text-dark: #1A1A1A;
            --text-muted: #666666;
            --transition: all 0.2s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--white);
            color: var(--text-dark);
            -webkit-font-smoothing: antialiased;
        }

        /* --- Header / Navbar --- */
        .navbar {
            background: var(--white);
            padding: 20px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid var(--gray-light);
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
            letter-spacing: 1px;
        }

        .search-container {
            flex: 0 1 450px;
            position: relative;
        }

        .search-container input {
            width: 100%;
            padding: 10px 20px 10px 40px;
            border-radius: 50px;
            border: none;
            background: var(--bg-light);
            font-size: 14px;
            color: var(--text-dark);
            transition: var(--transition);
        }

        .search-container input:focus {
            outline: none;
            background: #EDF0ED;
        }

        .search-container i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 14px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .nav-item {
            text-decoration: none;
            color: var(--text-dark);
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .nav-item:hover {
            color: var(--primary);
        }

        .nav-item i {
            font-size: 16px;
        }

        .cart-badge-container {
            position: relative;
        }

        .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--primary);
            color: white;
            font-size: 9px;
            padding: 2px 5px;
            border-radius: 10px;
            font-weight: 700;
        }

        /* --- Category Navigation --- */
        .categories-wrapper {
            padding: 30px 5% 20px;
            display: flex;
            gap: 12px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .categories-wrapper::-webkit-scrollbar {
            display: none;
        }

        .cat-btn {
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid var(--gray-medium);
            color: var(--text-dark);
            background: var(--white);
            transition: var(--transition);
            white-space: nowrap;
        }

        .cat-btn.active {
            background: var(--primary);
            color: var(--white);
            border-color: var(--primary);
        }

        /* --- Main Content --- */
        .main-container {
            padding: 20px 5% 80px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
        }

        /* --- UPDATE: Card Produk yang lebih modern --- */
        .product-card {
            background: var(--white);
            border: 1px solid #f0f0f0;
            border-radius: 15px;
            padding: 12px;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }

        .image-container {
            position: relative;
            width: 100%;
            height: 200px;
            background: #f9f9f9;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .stock-label {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.9);
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
            color: var(--text-dark);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .product-info h3 {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .product-price {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
        }

        .card-actions {
            display: grid;
            gap: 8px;
            margin-top: auto;
        }

        /* --- UPDATE: Tombol Utama & Badge Tambahan --- */
        .btn-primary {
            background-color: var(--primary); /* Menggunakan warna hijau tema kita */
            color: white;
            border-radius: 8px;
            padding: 12px 25px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .badge-paid {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 4px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Tombol Beli di Card */
        .btn-buy {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-buy:hover { opacity: 0.9; }

        .btn-cart {
            background: var(--white);
            color: var(--text-dark);
            border: 1px solid var(--gray-medium);
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-cart:hover { background: var(--bg-light); border-color: #bbb; }

        /* --- Footer --- */
        .footer {
            background: var(--white);
            border-top: 1px solid var(--gray-light);
            padding: 60px 5% 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid var(--gray-light);
            font-size: 12px;
            color: #999;
        }

        .footer-col h4 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-col ul {
            list-style: none;
            padding: 0;
        }

        .footer-col ul li {
            margin-bottom: 12px;
        }

        .footer-col ul li a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            transition: var(--transition);
        }

        .footer-col ul li a:hover {
            color: var(--primary);
            padding-left: 5px;
        }

        @media (max-width: 768px) {
            .navbar { padding: 15px 5%; }
            .search-container { display: none; }
            .product-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .image-container { height: 160px; }
            .product-card { padding: 10px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/" class="logo">TOKO</a>
        
        @auth
            @if(auth()->user()->role == 'admin')
                <div class="nav-links">
                    <a href="/admin/products" class="nav-item">Kelola Produk</a>
                    <a href="/admin/orders" class="nav-item">Pesanan Masuk</a>
                    
                    <div style="background: var(--primary); color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; display: flex; align-items: center; gap: 5px;">
                        <i class="fas fa-user-shield"></i> Admin Mode
                    </div>

                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background:none; border:none; cursor:pointer; color: #E91E63; font-weight: bold;" class="nav-item">
                            <i class="fas fa-sign-out-alt"></i> LOGOUT
                        </button>
                    </form>
                </div>
            @else
                <div class="search-container">
                    <form action="/" method="GET">
                        <i class="fas fa-search"></i>
                        <input type="text" name="keyword" placeholder="Cari produk..." value="{{ request('keyword') }}">
                    </form>
                </div>

                <div class="nav-links">
                    <a href="/my-orders" class="nav-item">
                        <i class="far fa-file-alt"></i> PESANAN SAYA
                    </a>
                    <a href="/cart" class="nav-item">
                        <div class="cart-badge-container">
                            <i class="fas fa-shopping-bag"></i>
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->first()?->items->count() ?? 0;
                            @endphp
                            @if($cartCount > 0)
                                <span class="badge">{{ $cartCount }}</span>
                            @endif
                        </div>
                        CART
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" style="background:none; border:none; cursor:pointer;" class="nav-item">
                            <i class="fas fa-sign-out-alt"></i> LOGOUT
                        </button>
                    </form>
                </div>
            @endif
        @else
            <div class="search-container">
                <form action="/" method="GET">
                    <i class="fas fa-search"></i>
                    <input type="text" name="keyword" placeholder="Cari produk..." value="{{ request('keyword') }}">
                </form>
            </div>
            <div class="nav-links">
                <a href="/login" class="nav-item" style="background: var(--primary); color: white; padding: 8px 20px; border-radius: 20px;">LOGIN</a>
            </div>
        @endauth
    </nav>

    <div class="categories-wrapper">
        <a href="/" class="cat-btn {{ request('category') == null ? 'active' : '' }}">Semua</a>
        <a href="/?category=Makanan" class="cat-btn {{ request('category') == 'Makanan' ? 'active' : '' }}">Makanan</a>
        <a href="/?category=Minuman" class="cat-btn {{ request('category') == 'Minuman' ? 'active' : '' }}">Minuman</a>
        <a href="/?category=Snack" class="cat-btn {{ request('category') == 'Snack' ? 'active' : '' }}">Snack</a>
        <a href="/?category=Lainnya" class="cat-btn {{ request('category') == 'Lainnya' ? 'active' : '' }}">Lainnya</a>
    </div>

    <div class="main-container">
        @if($products->isEmpty())
            <div class="empty-state">
                <i class="fas fa-search" style="font-size: 40px; margin-bottom: 20px; opacity: 0.2;"></i>
                <p>Produk tidak ditemukan</p>
            </div>
        @else
            <div class="product-grid">
                @foreach($products as $product)
                <div class="product-card">
                    <div class="image-container">
                        <img src="{{ $product->image ? asset('uploads/' . $product->image) : 'https://images.unsplash.com/photo-1516594798947-e65505dbb29d?q=80&w=600&auto=format&fit=crop' }}" alt="{{ $product->name }}">
                        <div class="stock-label">STOCK: {{ $product->stock }}</div>
                    </div>
                    <div class="product-info">
                        <h3>{{ $product->name }}</h3>
                        <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        
                        <form method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            
                            <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 15px;">
                                <button type="button" 
                                        onclick="changeQty(this, -1, {{ $product->stock }})" 
                                        style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 1px solid #ddd; background: #f8f9fa; border-radius: 6px; font-weight: bold; transition: 0.2s;">
                                    -
                                </button>

                                <input type="number" 
                                       name="quantity" 
                                       value="{{ $product->stock > 0 ? 1 : 0 }}" 
                                       min="{{ $product->stock > 0 ? 1 : 0 }}" 
                                       max="{{ $product->stock }}" 
                                       class="qty-input" 
                                       readonly 
                                       style="width: 45px; text-align: center; border: 1px solid #eee; border-radius: 6px; padding: 5px; font-weight: bold; background: #fff; -moz-appearance: textfield;">

                                <button type="button" 
                                        onclick="changeQty(this, 1, {{ $product->stock }})" 
                                        style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 1px solid #ddd; background: #f8f9fa; border-radius: 6px; font-weight: bold; transition: 0.2s;">
                                    +
                                </button>
                            </div>
                            
                            <div class="card-actions">
                                <button type="submit" formaction="{{ route('checkout.direct') }}" class="btn-buy" {{ $product->stock == 0 ? 'disabled' : '' }}>
                                    Beli Sekarang
                                </button>
                                <button type="submit" formaction="/cart/add" class="btn-cart" {{ $product->stock == 0 ? 'disabled' : '' }}>
                                    + Keranjang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <footer class="footer">
        @if(!(auth()->check() && auth()->user()->role == 'admin'))
            <div class="footer-grid">
                <div class="footer-col">
                    <h4 style="color: var(--primary);">TOKO</h4>
                    <p style="color: #0f0808ff; font-size: 13px; line-height: 1.6;">Toko Online</p>
                </div>
                <div class="footer-col">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="/">Beranda</a></li>
                        <li><a href="/my-orders">Pesanan</a></li>
                        <li><a href="/cart">Keranjang</a></li>
                    </ul>
                </div>
            </div>
        @endif
        <div class="footer-bottom">
            &copy; 2026 TOKO. Clean & Minimal Design.
        </div>
    </footer>

    <script>
        function changeQty(btn, val, maxStock) {
            // Cari input quantity yang berada dalam satu container dengan tombol yang diklik
            const container = btn.parentElement;
            const input = container.querySelector('.qty-input');
            
            let currentVal = parseInt(input.value);
            let newVal = currentVal + val;

            // Logika agar angka tidak kurang dari 1 dan tidak melebihi stok
            if (newVal >= 1 && newVal <= maxStock) {
                input.value = newVal;
            } else if (newVal > maxStock) {
                alert("Maaf, stok hanya tersedia " + maxStock + " unit.");
            }
        }
    </script>
</body>
</html>