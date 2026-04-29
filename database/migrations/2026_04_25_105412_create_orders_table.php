<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // 🔥 Baris paling penting: Menghubungkan pesanan ke tabel users
            // onDelete('cascade') artinya jika user dihapus, pesanannya juga ikut terhapus
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            
            // Menggunakan decimal(12, 2) agar akurat untuk perhitungan uang
            $table->decimal('total_price', 12, 2); 
            
            $table->string('payment_method');
            
            // Status default diset ke 'pending' saat pertama kali dipesan
            $table->string('status')->default('pending');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};