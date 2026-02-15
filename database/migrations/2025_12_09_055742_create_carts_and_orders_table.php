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
        // 1. Tabel Cart (Keranjang)
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            // Relasi ke tabel products
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->integer('qty')->default(1);
            $table->timestamps();
        });

        // 2. Tabel Order (Pesanan Utama)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pembeli');
            $table->text('alamat');
            $table->string('no_hp');
            $table->decimal('total_harga', 15, 2);
            $table->string('status')->default('Dikemas'); // Status default
            $table->timestamps();
        });

        // 3. Tabel Order Items (Rincian Barang yg dibeli)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel orders
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('nama_produk');
            $table->integer('qty');
            $table->integer('harga_satuan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Urutan hapus harus dibalik (Anak dulu baru Induk)
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('carts');
    }
};