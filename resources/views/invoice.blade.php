<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Pesanan</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .container { border: 1px solid #ccc; padding: 20px; max-width: 500px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Invoice Pesanan #{{ $order->id }}</h1>
        <p><strong>Total Harga:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        <p><strong>Metode Pembayaran:</strong> {{ strtoupper($order->payment_method) }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <hr>
        <a href="{{ route('home') }}">Kembali ke Belanja</a>
    </div>
</body>
</html>