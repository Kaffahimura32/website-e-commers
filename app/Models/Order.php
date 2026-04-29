<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // 🔥 user_id WAJIB dimasukkan ke sini agar tidak error saat proses simpan
    protected $fillable = [
        'user_id', 
        'total_price', 
        'payment_method', 
        'status', 
        'payment_proof'
    ];

    /**
     * Relasi ke OrderItem (Satu pesanan punya banyak barang)
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi ke User (Satu pesanan dimiliki oleh satu user)
     * Tambahkan ini agar kamu bisa memanggil $order->user->name di dashboard admin
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}