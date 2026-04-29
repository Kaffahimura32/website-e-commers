<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // 🔥 Kolom yang boleh diisi secara massal
    protected $fillable = [
        'order_id', 
        'product_id', 
        'quantity', 
        'price'
    ];

    /**
     * Relasi ke Model Product
     * Menghubungkan setiap item pesanan dengan datanya di tabel products
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}