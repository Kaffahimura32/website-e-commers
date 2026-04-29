<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    // Menentukan kolom yang boleh diisi secara massal
    protected $fillable = ['user_id', 'product_id', 'quantity'];

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    // 🔥 RELASI KE PRODUK
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}