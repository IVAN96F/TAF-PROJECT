<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
      protected $guarded = [];

    // 2. Ini penghubung ke tabel Produk
    // Supaya nanti bisa panggil: $cart->product->nama_produk
    public function product() {
        return $this->belongsTo(Product::class);
    }
}
