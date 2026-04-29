<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Saya</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: auto; }
        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #f8f9fa; }
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .pending { background: #fff3cd; color: #856404; }
        .paid { background: #cce5ff; color: #004085; }
        .sukses { background: #d4edda; color: #155724; }
        .ditolak { background: #f8d7da; color: #721c24; }
        .btn-detail { text-decoration: none; color: #007bff; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>📦 Pesanan Saya</h2>
        <a href="/" style="text-decoration: none; color: #666;">&larr; Kembali ke Toko</a>

        @if($orders->isEmpty())
            <p style="text-align: center; padding: 40px; color: #888;">Anda belum pernah melakukan pemesanan.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Tgl</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td style="font-weight: bold;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $order->status }}">{{ $order->status }}</span>
                        </td>
                        <td>
                            <a href="/invoice/{{ $order->id }}" class="btn-detail">Lihat Invoice</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

</body>
</html>