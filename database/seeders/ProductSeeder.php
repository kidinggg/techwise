<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Kategori
        $categories = ['Laptop Gaming', 'Graphics Card', 'Memory (RAM)', 'Storage', 'Monitor', 'Aksesoris'];
        $categoryIds = [];

        foreach ($categories as $cat) {
            $id = DB::table('categories')->insertGetId([
                'name' => $cat,
                'slug' => Str::slug($cat),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $categoryIds[$cat] = $id;
        }

        // Buat Produk
        $products = [
            ['name' => 'Laptop ASUS ROG Zephyrus G14 (2024)', 'price' => 28500000, 'category' => 'Laptop Gaming', 'image' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?q=80&w=800'],
            ['name' => 'VGA NVIDIA RTX 4080 Super 16GB', 'price' => 18900000, 'category' => 'Graphics Card', 'image' => 'https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=800'],
            ['name' => 'RAM Corsair Vengeance RGB 32GB DDR5', 'price' => 3200000, 'category' => 'Memory (RAM)', 'image' => 'https://images.unsplash.com/photo-1541029071515-84cc54f84dc5?q=80&w=800'],
            ['name' => 'SSD Samsung 990 PRO 2TB NVMe', 'price' => 2800000, 'category' => 'Storage', 'image' => 'https://images.unsplash.com/photo-1597852074816-d933c7d2b988?q=80&w=800'],
        ];

        foreach ($products as $p) {
            DB::table('products')->insert([
                'category_id' => $categoryIds[$p['category']],
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'sku' => 'SKU-' . strtoupper(Str::random(6)),
                'price' => $p['price'],
                'image' => $p['image'],
                'stock' => 50,
                'description' => 'Produk unggulan TechWise untuk performa maksimal.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}