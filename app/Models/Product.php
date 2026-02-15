<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Izinkan simpan data (nama, harga, deskripsi, gambar, category_id)
    protected $guarded = [];

    // Relasi: Satu Produk milik Satu Kategori
    // Laravel otomatis mencari kolom 'category_id' di database
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'nama_produk', 'nama_produk');
    }

    public function getSoldCountAttribute()
    {
        return OrderItem::where('nama_produk', $this->nama_produk)->sum('qty');
    }
}