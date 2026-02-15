<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class FurnitureSeeder extends Seeder
{
    public function run()
    {
        // Disable foreign key checks to truncate tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Product::truncate();
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categories = [
            ['nama_kategori' => 'Sofa', 'icon' => 'fa-couch'],
            ['nama_kategori' => 'Kitchen Set', 'icon' => 'fa-kitchen-set'],
            ['nama_kategori' => 'Meja', 'icon' => 'fa-table'],
            ['nama_kategori' => 'Kursi', 'icon' => 'fa-chair'],
            ['nama_kategori' => 'Lemari', 'icon' => 'fa-vault'],
        ];

        foreach ($categories as $catData) {
            $category = Category::create($catData);

            if ($catData['nama_kategori'] == 'Sofa') {
                Product::create([
                    'category_id' => $category->id,
                    'nama_produk' => 'Sofa Minimalis Premium',
                    'harga' => 4500000,
                    'deskripsi' => 'Sofa premium dengan desain minimalis modern.',
                    'gambar' => 'fotos/4h1rjt6RJsCyI9q76Z4VHur7DQbOpWh32dwBaEXt.jpg'
                ]);
            }

            if ($catData['nama_kategori'] == 'Kitchen Set') {
                Product::create([
                    'category_id' => $category->id,
                    'nama_produk' => 'Kitchen Set Modern',
                    'harga' => 15000000,
                    'deskripsi' => 'Set dapur lengkap dengan material berkualitas.',
                    'gambar' => 'fotos/ERF33uZno7KZr07lIrxGokWSlIQrh0sgQeI5mPBw.jpg'
                ]);
            }

            if ($catData['nama_kategori'] == 'Meja') {
                Product::create([
                    'category_id' => $category->id,
                    'nama_produk' => 'Meja Coffee Storage',
                    'harga' => 3200000,
                    'deskripsi' => 'Meja kopi dengan tempat penyimpanan terintegrasi.',
                    'gambar' => 'built in table/18 Stunning Coffee Tables With Built-in Storage.jpg'
                ]);
            }

            if ($catData['nama_kategori'] == 'Kursi') {
                Product::create([
                    'category_id' => $category->id,
                    'nama_produk' => 'Kursi Kerja Ergonomis',
                    'harga' => 850000,
                    'deskripsi' => 'Kursi kerja nyaman untuk produktivitas.',
                    'gambar' => 'fotos/FJ2TnXM59OWZI58OMAC4tg5K3dLwU35zs6B5EaQo.jpg'
                ]);
            }

            if ($catData['nama_kategori'] == 'Lemari') {
                Product::create([
                    'category_id' => $category->id,
                    'nama_produk' => 'Lemari Pakaian Elegan',
                    'harga' => 5600000,
                    'deskripsi' => 'Lemari pakaian luas dengan desain elegan.',
                    'gambar' => 'fotos/qykFG5wYaa0b40ATYHVKLCzZrsozknc2juG265uk.png'
                ]);
            }
        }
    }
}
