<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - TOKO</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2D4F3C;
            --bg-light: #F8F9F8;
            --white: #ffffff;
            --gray-light: #F0F2F0;
            --gray-medium: #E0E0E0;
            --text-dark: #1A1A1A;
            --text-muted: #666666;
            --danger: #E91E63;
            --transition: all 0.2s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            padding: 40px 5%;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header-section h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .back-btn {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .back-btn:hover {
            color: var(--primary);
        }

        /* Cart Items */
        .cart-grid {
            display: grid;
            gap: 20px;
        }

        .cart-card {
            background: var(--white);
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid var(--gray-light);
            transition: var(--transition);
        }

        .cart-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }

        .item-image {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            overflow: hidden;
            background: var(--bg-light);
            flex-shrink: 0;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-info {
            flex-grow: 1;
        }

        .item-info h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--text-dark);
        }

        .item-price {
            font-size: 15px;
            color: var(--primary);
            font-weight: 700;
        }

        .item-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Quantity Controls */
        .qty-controls {
            display: flex;
            align-items: center;
            background: var(--bg-light);
            border-radius: 10px;
            padding: 5px;
            border: 1px solid var(--gray-light);
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: var(--text-dark);
            font-weight: bold;
            cursor: pointer;
            border-radius: 6px;
            transition: var(--transition);
        }

        .qty-btn:hover {
            background: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .qty-value {
            min-width: 30px;
            text-align: center;
            font-size: 14px;
            font-weight: 700;
        }

        .btn-remove {
            color: var(--text-muted);
            background: none;
            border: none;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            padding: 10px;
        }

        .btn-remove:hover {
            color: var(--danger);
        }

        /* Summary Section */
        .cart-summary {
            margin-top: 40px;
            background: var(--white);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid var(--gray-light);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-info h2 {
            font-size: 14px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .total-info #cart-total {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
        }

        .btn-checkout {
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(45, 79, 60, 0.2);
        }

        .btn-checkout:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(45, 79, 60, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 100px 0;
        }

        .empty-state i {
            font-size: 60px;
            color: var(--gray-medium);
            margin-bottom: 20px;
        }

        .empty-state p {
            color: var(--text-muted);
            font-size: 16px;
            margin-bottom: 30px;
        }

        .alert {
            background: #FEE2E2;
            color: #B91C1C;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            text-align: center;
            border: 1px solid #FECACA;
        }

        @media (max-width: 600px) {
            .cart-card { flex-direction: column; text-align: center; }
            .cart-summary { flex-direction: column; gap: 20px; text-align: center; }
            .item-actions { justify-content: center; width: 100%; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header-section">
        <h1>Keranjang</h1>
        <a href="/" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Toko</a>
    </div>

    @if(session('error'))
        <div class="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="cart-grid">
        @php $total = 0; @endphp
        
        @forelse($cart->items as $item)
            @php
                $product = $item->product;
                $price = $product ? $product->price : 0;
                $total += $price * $item->quantity;
            @endphp
            
            <div class="cart-card" id="item-{{ $item->id }}">
                <div class="item-image">
                    <img src="{{ ($product && $product->image) ? asset('uploads/' . $product->image) : 'https://images.unsplash.com/photo-1516594798947-e65505dbb29d?q=80&w=200&auto=format&fit=crop' }}" alt="{{ $product ? $product->name : 'Produk' }}">
                </div>
                
                <div class="item-info">
                    <h3>{{ $product ? $product->name : 'Produk Dihapus' }}</h3>
                    <p class="item-price">Rp {{ number_format($price, 0, ',', '.') }}</p>
                </div>

                <div class="item-actions">
                    <div class="qty-controls">
                        <button class="qty-btn" onclick="updateCart('decrease', {{ $item->id }})">-</button>
                        <span class="qty-value" id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                        <button class="qty-btn" onclick="updateCart('increase', {{ $item->id }})">+</button>
                    </div>
                    
                    <button onclick="updateCart('remove', {{ $item->id }})" class="btn-remove" title="Hapus item">
                        <i class="far fa-trash-can"></i>
                    </button>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fas fa-shopping-basket"></i>
                <p>Keranjang belanja Anda masih kosong.</p>
                <a href="/" class="btn-checkout" style="display: inline-block;">Mulai Belanja</a>
            </div>
        @endforelse
    </div>

    @if($cart->items->isNotEmpty())
        <div class="cart-summary">
            <div class="total-info">
                <h2>Total Pembayaran</h2>
                <div id="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</div>
            </div>
            
            <a href="/checkout" class="btn-checkout">
                Lanjut ke Checkout <i class="fas fa-arrow-right" style="margin-left: 10px;"></i>
            </a>
        </div>
    @endif
</div>

<script>
function updateCart(action, itemId) {
    let url = '';
    let method = 'POST';

    if (action === 'increase') url = '/cart/increase/' + itemId;
    if (action === 'decrease') url = '/cart/decrease/' + itemId;
    if (action === 'remove') {
        url = '/cart/remove/' + itemId;
        method = 'DELETE'; 
    }

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(async response => {
        const isJson = response.headers.get('content-type')?.includes('application/json');
        const data = isJson ? await response.json() : null;

        if (!response.ok) {
            alert(data.message || 'Terjadi kesalahan');
            return;
        }

        if (data.success) {
            // Update total price with proper formatting
            document.getElementById('cart-total').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.total_price);

            if (data.deleted) {
                let card = document.getElementById('item-' + itemId);
                card.style.opacity = '0';
                card.style.transform = 'translateX(20px)';
                setTimeout(() => {
                    card.remove();
                    // Reload if cart is empty to show empty state
                    if (document.querySelectorAll('.cart-card').length === 0) {
                        location.reload();
                    }
                }, 300);
            } else {
                document.getElementById('qty-' + itemId).innerText = data.quantity;
            }
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>

</body>
</html>