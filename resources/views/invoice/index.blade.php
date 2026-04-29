<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $order->id }} - TOKO</title>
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
            
            --status-text-pending: #856404;
            --status-text-paid: #155724;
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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            width: 100%;
            max-width: 550px;
        }

        .invoice-card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            border: 1px solid var(--gray-light);
            position: relative;
            overflow: hidden;
        }

        .invoice-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: var(--primary);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending { background: var(--status-pending); color: var(--status-text-pending); }
        .status-paid { background: var(--status-paid); color: var(--status-text-paid); }
        .status-sukses { background: var(--status-sukses); color: var(--status-text-sukses); }
        .status-ditolak { background: var(--status-ditolak); color: var(--status-text-ditolak); }

        .detail-section {
            background: var(--bg-light);
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 30px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed var(--gray-medium);
        }

        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            text-align: right;
        }

        .total-row {
            margin-top: 5px;
        }

        .total-price {
            font-size: 20px;
            font-weight: 800;
            color: var(--primary);
        }

        .instruction-box {
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 25px;
            border: 1px solid transparent;
        }

        .transfer-box {
            background: #F0F7FF;
            border-color: #D6E9FF;
            color: #004085;
        }

        .cod-box {
            background: #FFF8F1;
            border-color: #FFE5D0;
            color: #854D0E;
        }

        .instruction-header {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .bank-details {
            font-size: 18px;
            font-weight: 800;
            margin: 10px 0;
            letter-spacing: 0.5px;
        }

        .upload-section {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px dashed var(--gray-light);
        }

        .upload-section h3 {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--text-dark);
        }

        .file-input-wrapper {
            margin-bottom: 15px;
        }

        input[type="file"] {
            font-size: 13px;
            color: var(--text-muted);
        }

        .btn-upload {
            width: 100%;
            background: var(--primary);
            color: white;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-upload:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .proof-preview {
            width: 100%;
            border-radius: 12px;
            margin-top: 15px;
            border: 1px solid var(--gray-medium);
        }

        .btn-home {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px;
            background: var(--white);
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid var(--gray-medium);
            transition: var(--transition);
        }

        .btn-home:hover {
            background: var(--gray-light);
            color: var(--primary);
        }

        @media (max-width: 500px) {
            .invoice-card { padding: 30px 20px; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="invoice-card">
        <div class="header">
            <h1>Invoice #{{ $order->id }}</h1>
            <div class="status-badge status-{{ $order->status }}">
                {{ $order->status }}
            </div>
        </div>

        <div class="detail-section">
            <div class="detail-row">
                <span class="label">Metode Pembayaran</span>
                <span class="value">{{ strtoupper($order->payment_method) }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Produk</span>
                <div class="value">
                    @foreach($order->items as $item)
                        {{ $item->product->name }} <span style="color: var(--text-muted);">x{{ $item->quantity }}</span><br>
                    @endforeach
                </div>
            </div>
            <div class="detail-row total-row">
                <span class="label" style="font-size: 15px; color: var(--text-dark);">Total</span>
                <span class="total-price">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        @if(strtoupper($order->payment_method) == 'TRANSFER')
            <div class="instruction-box transfer-box">
                <div class="instruction-header">
                    <i class="fas fa-university"></i> Instruksi Transfer
                </div>
                <p style="font-size: 13px; opacity: 0.9;">Silakan transfer tepat sesuai total ke:</p>
                <div class="bank-details">BCA 123-456-7890</div>
                <p style="font-size: 13px; font-weight: 600;">A/N Toko Online</p>
            </div>

            <div class="upload-section">
                @if($order->payment_proof)
                    <div style="text-align: center;">
                        <p style="color: #059669; font-weight: 700; font-size: 14px; margin-bottom: 10px;">
                            <i class="fas fa-check-circle"></i> Bukti Pembayaran Terunggah
                        </p>
                        <img src="{{ asset('uploads/' . $order->payment_proof) }}" class="proof-preview" alt="Bukti Transfer">
                        <p style="font-size: 12px; color: var(--text-muted); margin-top: 10px;">Admin akan segera memverifikasi pesanan Anda.</p>
                    </div>
                @else
                    <h3>Unggah Bukti Transfer</h3>
                    <form action="/order/upload-proof/{{ $order->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="file-input-wrapper">
                            <input type="file" name="payment_proof" required>
                        </div>
                        <button type="submit" class="btn-upload">Unggah Sekarang</button>
                    </form>
                @endif
            </div>
        @else
            <div class="instruction-box cod-box">
                <div class="instruction-header">
                    <i class="fas fa-hand-holding-dollar"></i> Bayar di Tempat (COD)
                </div>
                <p style="font-size: 14px; line-height: 1.6;">
                    Pesanan Anda telah kami terima. Silakan siapkan uang tunai sebesar 
                    <strong style="color: #92400E;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong> 
                    saat kurir tiba di alamat Anda.
                </p>
            </div>
            <p style="text-align: center; font-size: 12px; color: var(--text-muted); margin-bottom: 25px;">
                <i class="fas fa-info-circle"></i> Tidak perlu mengunggah bukti pembayaran untuk metode COD.
            </p>
        @endif

        <a href="/" class="btn-home">
            <i class="fas fa-house"></i> Kembali ke Toko
        </a>
    </div>
</div>

</body>
</html>