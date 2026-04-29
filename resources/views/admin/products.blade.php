<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - Admin TOKO</title>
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
            --warning: #FFC107;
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

        .admin-container {
            max-width: 1000px;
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
            transition: var(--transition);
        }

        .back-btn:hover {
            color: var(--primary);
        }

        .nav-actions {
            margin-bottom: 30px;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-outline {
            background: white;
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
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

        /* Form Styling */
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            border: 1px solid var(--gray-light);
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-muted);
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 15px;
            border-radius: 8px;
            border: 1px solid var(--gray-light);
            background: var(--bg-light);
            font-size: 14px;
            transition: var(--transition);
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
        }

        /* Table Styling */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            border-bottom: 2px solid var(--gray-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 15px;
            font-size: 14px;
            color: var(--text-dark);
            border-bottom: 1px solid var(--gray-light);
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .price-tag {
            font-weight: 600;
            color: var(--primary);
        }

        .category-badge {
            background: var(--bg-light);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background: #FFF9C4;
            color: #FBC02D;
        }

        .btn-delete {
            background: #FFEBEE;
            color: #D32F2F;
        }

        .action-btn:hover {
            transform: scale(1.1);
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="header-section">
        <div>
            <a href="/" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Toko</a>
            <h2>Kelola Produk</h2>
        </div>
        <div class="nav-links">
            <a href="/admin/orders" class="btn btn-outline">
                <i class="fas fa-shopping-cart"></i> Lihat Pesanan
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-title">
            <i class="fas fa-plus-circle" style="color: var(--primary);"></i> Tambah Produk Baru
        </div>
        <form action="/admin/products/add" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="name" placeholder="Contoh: Kopi Gayo" required>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="price" placeholder="0" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category">
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Snack">Snack</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
        </form>
    </div>

    <div class="card" style="padding: 0; overflow: hidden;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td style="font-weight: 500;">{{ $product->name }}</td>
                        <td class="price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td><span class="category-badge">{{ $product->category }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="/admin/products/edit/{{ $product->id }}" class="action-btn btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                <form action="/admin/products/delete/{{ $product->id }}" method="POST" style="margin:0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn btn-delete" onclick="return confirm('Yakin hapus {{ $product->name }}?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($products->isEmpty())
            <div style="padding: 40px; text-align: center; color: var(--text-muted);">
                <i class="fas fa-box-open" style="font-size: 40px; margin-bottom: 15px; opacity: 0.2;"></i>
                <p>Belum ada produk tersedia.</p>
            </div>
        @endif
    </div>
</div>

</body>
</html>