<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Minimalis</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
        .box { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; color: #333; }
        .item { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .total { font-size: 1.2em; font-weight: bold; margin: 20px 0; color: #4CAF50; }
        button { width: 100%; padding: 12px; background: #28a745; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Checkout</h2>
    <div class="items">
        @foreach($cartItems as $item)
        <div class="item" style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <span>{{ $item->product->name }} (x{{ $item->quantity }})</span>
            <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
        </div>
        @endforeach
    </div>
    
    <div class="total" style="font-weight: bold; margin-top: 20px; border-top: 1px solid #ccc; padding-top: 10px;">
        Total: Rp {{ number_format($totalPrice, 0, ',', '.') }}
    </div>

    <form action="/checkout/process" method="POST" style="margin-top: 20px;">
        @csrf
        <div style="margin-bottom: 15px;">
            <label>Pilih Metode Pembayaran:</label><br>
            <input type="radio" name="payment_method" value="COD" required> COD <br>
            <input type="radio" name="payment_method" value="Transfer" required> Transfer
        </div>
        
        <button type="submit">Bayar Sekarang</button>
    </form>

    <div style="margin-top: 25px; display: flex; justify-content: center; gap: 15px;">
        <a href="/cart" style="text-decoration: none; color: #666; font-size: 14px; border: 1px solid #ddd; padding: 8px 15px; border-radius: 6px; transition: 0.3s;">
            ← Keranjang
        </a>
        <a href="/" style="text-decoration: none; color: #666; font-size: 14px; border: 1px solid #ddd; padding: 8px 15px; border-radius: 6px; transition: 0.3s;">
            Home
        </a>
    </div>
</div>

</body>
</html>