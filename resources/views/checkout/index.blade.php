<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - TOKO</title>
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 500px;
        }

        .card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            border: 1px solid var(--gray-light);
        }

        h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--primary);
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: -0.5px;
        }

        .order-summary {
            margin-bottom: 25px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px dashed var(--gray-light);
        }

        .item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .item-price {
            font-size: 14px;
            color: var(--text-dark);
            font-weight: 600;
        }

        .total-section {
            background: var(--bg-light);
            padding: 20px;
            border-radius: 16px;
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .total-price {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary);
        }

        form {
            margin-top: 30px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        select {
            width: 100%;
            padding: 14px 18px;
            border-radius: 12px;
            border: 1px solid var(--gray-medium);
            background: var(--bg-light);
            font-size: 14px;
            color: var(--text-dark);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 18px;
        }

        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(45, 79, 60, 0.05);
        }

        .btn-pay {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(45, 79, 60, 0.2);
        }

        .btn-pay:hover {
            opacity: 0.95;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(45, 79, 60, 0.3);
        }

        .navigation-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--gray-light);
        }

        .nav-link {
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        @media (max-width: 500px) {
            .card { padding: 30px 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h1>Checkout</h1>

        <div class="order-summary">
            @foreach($cartItems as $item)
                <div class="item">
                    <span class="item-name">{{ $item->product->name }} <span style="font-weight: 700;">x{{ $item->quantity }}</span></span>
                    <span class="item-price">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <div class="total-section">
            <span class="total-label">Total Pembayaran</span>
            <span class="total-price">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
        </div>

        <form action="/checkout/process" method="POST">
            @csrf
            
            <label for="payment_method">Metode Pembayaran</label>
            <select name="payment_method" id="payment_method" required>
                <option value="" disabled selected>Pilih Metode Pembayaran</option>
                <option value="cod">Cash on Delivery (COD)</option>
                <option value="transfer">Transfer Bank</option>
            </select>

            <button type="submit" class="btn-pay">
                Bayar Sekarang <i class="fas fa-lock" style="margin-left: 8px; font-size: 13px;"></i>
            </button>
        </form>

        <div class="navigation-actions">
            <a href="/" class="nav-link">
                <i class="fas fa-arrow-left"></i> Home
            </a>
            <a href="/cart" class="nav-link">
                Keranjang <i class="fas fa-shopping-cart"></i>
            </a>
        </div>
    </div>
</div>

</body>
</html>