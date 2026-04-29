<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            
            // Menghubungkan ke tabel orders
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            
            // Menghubungkan ke tabel products
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            
            $table->integer('quantity');
            $table->decimal('price', 12, 2);
            
            // 🔥 WAJIB ADA: Ini untuk mengatasi error "Unknown column updated_at"
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};