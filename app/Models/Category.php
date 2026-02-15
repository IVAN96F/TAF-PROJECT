<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Izinkan kita mengisi semua kolom (nama_kategori, icon)
    protected $guarded = [];

    // Relasi: Satu Kategori punya Banyak Produk
    public function products() {
        return $this->hasMany(Product::class);
    }
}