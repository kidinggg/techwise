<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman Katalog / Semua Produk
     */
    public function index()
    {
        // Ambil data produk beserta relasi kategori dari database
        $productsData = Product::with('category')->orderBy('created_at', 'desc')->get();
        
        // Format data agar strukturnya konsisten saat dikirim ke View
        $products = $productsData->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => $product->price,
                'category' => $product->category->name ?? 'Umum',
                'image' => $product->image
            ];
        });

        return view('products.index', compact('products'));
    }

    /**
     * Menampilkan halaman Detail Produk spesifik berdasarkan Slug
     */
    public function show($slug)
    {
        // Cari produk berdasarkan slug, firstOrFail() otomatis ke 404 jika tidak ketemu
        $productData = Product::with('category')->where('slug', $slug)->firstOrFail();
        
        // Format data produk agar spesifikasi tidak NULL dan View show.blade.php tidak error
        $product = [
            'id' => $productData->id,
            'name' => $productData->name,
            'slug' => $productData->slug,
            'price' => $productData->price,
            'category' => $productData->category->name ?? 'Kategori',
            'image' => $productData->image,
            'description' => $productData->description ?? 'Deskripsi produk ini belum tersedia.',
            'stock' => $productData->stock,
            
           
            'specifications' => [
                'SKU' => $productData->sku ?? 'SKU-' . strtoupper(substr(md5($productData->name), 0, 6)),
                'Kondisi' => 'Baru & Original',
                'Garansi' => 'Resmi 1 Tahun',
                'Status' => $productData->is_active ? 'Tersedia' : 'Stok Habis'
            ]
        ];

        return view('products.show', compact('product'));
    }
}