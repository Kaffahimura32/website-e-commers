<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Admin TOKO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2D4F3C;
            --bg-light: #F8F9F8;
            --white: #ffffff;
            --gray-light: #F0F2F0;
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
            -webkit-font-smoothing: antialiased;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .edit-card {
            background: var(--white);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 550px;
            border: 1px solid var(--gray-light);
        }

        .header-section {
            margin-bottom: 30px;
            text-align: center;
        }

        .header-section h2 {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .back-link {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: var(--transition);
        }

        .back-link:hover {
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid var(--gray-light);
            background: var(--bg-light);
            font-size: 14px;
            transition: var(--transition);
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
        }

        .image-preview-container {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
            padding: 15px;
            background: var(--bg-light);
            border-radius: 12px;
            border: 1px dashed var(--gray-light);
        }

        .image-preview {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .btn-update {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }

        .btn-update:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .file-input-label {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            display: block;
        }
    </style>
</head>
<body>

<div class="edit-card">
    <div class="header-section">
        <h2>Edit Detail Produk</h2>
        <a href="/admin/products" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
    </div>

    <form action="/admin/products/update/{{ $product->id }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="name" value="{{ $product->name }}" required>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="price" value="{{ $product->price }}" required>
            </div>
            
            <div class="form-group">
                <label>Kategori</label>
                <select name="category">
                    <option value="Makanan" {{ $product->category == 'Makanan' ? 'selected' : '' }}>Makanan</option>
                    <option value="Minuman" {{ $product->category == 'Minuman' ? 'selected' : '' }}>Minuman</option>
                    <option value="Snack" {{ $product->category == 'Snack' ? 'selected' : '' }}>Snack</option>
                    <option value="Lainnya" {{ $product->category == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Jumlah Stok</label>
            <input type="number" name="stock" value="{{ $product->stock }}">
        </div>

        <div class="form-group">
            <label>Deskripsi Produk</label>
            <textarea name="description" rows="4">{{ $product->description }}</textarea>
        </div>
        
        <div class="form-group">
            <label>Gambar Produk</label>
            @if($product->image)
                <div class="image-preview-container">
                    <img src="{{ asset('uploads/' . $product->image) }}" alt="Gambar Produk" class="image-preview">
                    <div style="font-size: 13px; color: var(--text-muted);">
                        Gambar saat ini<br>
                        <span style="font-size: 11px;">Unggah baru untuk mengganti</span>
                    </div>
                </div>
            @endif
            <input type="file" name="image" accept="image/*">
            <span class="file-input-label">*Biarkan kosong jika tidak ingin mengubah gambar</span>
        </div>

        <button type="submit" class="btn-update">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>