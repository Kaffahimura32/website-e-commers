<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // 🔥 KODE FILLABLE DIPERBARUI DI SINI (Ditambah deskripsi dan stok)
    protected $fillable = [
    'name', 
    'price', 
    'stock', 
    'category', // 🔥 WAJIB ADA
    'description', 
    'image'
    ];
}