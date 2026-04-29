<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Admin TOKO</title>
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
            
            --status-pending: #FFF9C4;
            --status-paid: #C8E6C9;
            --status-sukses: #B3E5FC;
            --status-ditolak: #FFCDD2;
            
            --status-text-pending: #FBC02D;
            --status-text-paid: #2E7D32;
            --status-text-sukses: #0277BD;
            --status-text-ditolak: #C62828;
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

        .admin-container {
            max-width: 1100px;
            margin: auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-section h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }

        .back-btn {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: var(--transition);
        }

        .back-btn:hover {
            color: var(--primary);
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 14px;
            background: #ECFDF5;
            color: #047857;
            border: 1px solid #D1FAE5;
        }

        .card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            border: 1px solid var(--gray-light);
            overflow: hidden;
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 18px 15px;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            border-bottom: 2px solid var(--gray-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 20px 15px;
            font-size: 14px;
            color: var(--text-dark);
            border-bottom: 1px solid var(--gray-light);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .order-items {
            list-style: none;
            font-size: 13px;
            color: var(--text-muted);
        }

        .order-items li {
            margin-bottom: 5px;
        }

        .order-items strong {
            color: var(--text-dark);
        }

        .total-price {
            font-weight: 700;
            color: var(--primary);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pending { background: var(--status-pending); color: var(--status-text-pending); }
        .status-paid { background: var(--status-paid); color: var(--status-text-paid); }
        .status-sukses { background: var(--status-sukses); color: var(--status-text-sukses); }
        .status-ditolak { background: var(--status-ditolak); color: var(--status-text-ditolak); }

        .update-form {
            display: flex;
            gap: 8px;
            margin-top: 10px;
        }

        .update-form select {
            padding: 6px 10px;
            border-radius: 6px;
            border: 1px solid var(--gray-medium);
            font-size: 12px;
            background: var(--bg-light);
        }

        .btn-update-status {
            background: var(--primary);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .proof-link {
            font-size: 12px;
            font-weight: 600;
            color: #E91E63;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-delete {
            color: #D32F2F;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            transition: var(--transition);
            opacity: 0.6;
        }

        .btn-delete:hover {
            opacity: 1;
            transform: scale(1.1);
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="header-section">
        <div>
            <a href="/admin/products" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Produk</a>
            <h2>Daftar Pesanan Masuk</h2>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Detail Pesanan</th>
                        <th>Total</th>
                        <th>Status & Aksi</th>
                        <th>Bukti</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td style="color: var(--text-muted); font-weight: 600;">#{{ $loop->iteration }}</td>
                        <td>
                            <div style="font-weight: 700; color: var(--text-dark);">{{ $order->user ? $order->user->name : 'Guest' }}</div>
                            <div style="font-size: 11px; color: var(--text-muted);">{{ $order->user ? $order->user->email : '-' }}</div>
                        </td>
                        <td>
                            <span style="font-weight: 600; font-size: 12px;">{{ strtoupper($order->payment_method) }}</span>
                        </td>
                        <td>
                            <ul class="order-items">
                                @foreach($order->items as $item)
                                    <li>
                                        {{ $item->product ? $item->product->name : 'Produk Dihapus' }} 
                                        <strong>(x{{ $item->quantity }})</strong>
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <span class="total-price">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            <span class="status-badge status-{{ $order->status }}">{{ $order->status }}</span>
                            
                            <form action="/admin/orders/{{ $order->id }}/status" method="POST" class="update-form">
                                @csrf
                                @method('PATCH') 
                                <select name="status">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Paid</option>
                                    <option value="sukses" {{ $order->status == 'sukses' ? 'selected' : '' }}>Sukses</option>
                                    <option value="ditolak" {{ $order->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                                <button type="submit" class="btn-update-status">Update</button>
                            </form>
                        </td>
                        <td>
                            @if($order->payment_proof)
                                <a href="/uploads/{{ $order->payment_proof }}" target="_blank" class="proof-link">
                                    <i class="fas fa-image"></i> Lihat Bukti
                                </a>
                            @else
                                <span style="color: #999; font-size: 12px; font-style: italic;">Belum ada</span>
                            @endif
                        </td>
                        <td>
                            <form action="/admin/orders/{{ $order->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" title="Hapus Pesanan">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($orders->isEmpty())
            <div style="padding: 60px; text-align: center; color: var(--text-muted);">
                <i class="fas fa-receipt" style="font-size: 40px; margin-bottom: 15px; opacity: 0.2;"></i>
                <p>Belum ada pesanan masuk.</p>
            </div>
        @endif
    </div>
</div>

</body>
</html>