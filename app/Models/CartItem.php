<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 🔥 PASTIKAN BARIS INI ADA DI ATAS
use App\Models\Product; 

class CartItem extends Model
{
    use HasFactory;

    // Menentukan kolom yang boleh diisi
    protected $fillable = ['cart_id', 'product_id', 'quantity'];

    // 🔥 RELASI KE PRODUK (Sudah benar di sini)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}