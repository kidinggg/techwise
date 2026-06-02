@extends('layouts.app')

@section('title', $product['name'])

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12 mb-20">

    {{-- Breadcrumb --}}
    <nav class="flex mb-10 text-[11px] font-bold text-slate-400 uppercase tracking-widest items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-600 transition">Beranda</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('products.index') }}" class="hover:text-blue-600 transition">Produk</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
        <span class="text-slate-800 dark:text-slate-200">{{ $product['category'] }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
        
        {{-- KIRI: Galeri Gambar --}}
        <div class="space-y-6">
            <div class="bg-slate-50 dark:bg-slate-900/50 rounded-[2.5rem] p-8 border border-slate-100 dark:border-slate-800 flex items-center justify-center relative overflow-hidden group">
                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="w-full h-auto object-cover rounded-3xl shadow-2xl group-hover:scale-105 transition-transform duration-700">
            </div>
        </div>

        {{-- KANAN: Detail & Aksi --}}
        <div class="flex flex-col justify-center">
            <div class="inline-flex px-4 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-[10px] font-black uppercase tracking-widest rounded-full self-start mb-6">
                {{ $product['category'] }}
            </div>

            <h1 class="text-4xl md:text-6xl font-black text-slate-900 dark:text-white tracking-tight leading-[0.9] mb-4">
                {{ $product['name'] }}
            </h1>
            
            <div class="flex items-center gap-4 mb-8">
                <div class="flex text-yellow-400 gap-0.5">
                    @for($i=0; $i<5; $i++)
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <span class="text-xs font-bold text-slate-400 border-l border-slate-200 dark:border-slate-800 pl-4 uppercase tracking-widest">128 Ulasan Pelanggan</span>
            </div>

            <div class="text-4xl font-black text-blue-600 dark:text-blue-500 mb-10">
                Rp {{ number_format($product['price'], 0, ',', '.') }}
            </div>

            {{-- Spesifikasi Card --}}
            <div class="bg-slate-50 dark:bg-slate-900/30 rounded-3xl p-6 border border-slate-100 dark:border-slate-800 mb-10">
                <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-4">Spesifikasi Utama</h3>
                <div class="grid grid-cols-2 gap-4">
                    @foreach($product['specifications'] ?? [] as $key => $value)
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $key }}</p>
                            <p class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Form Add To Cart --}}
            <form action="{{ route('cart.store') }}" method="POST" x-data="{ qty: 1 }" class="flex flex-col sm:flex-row gap-4 items-stretch">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                
                <div class="flex items-center bg-white dark:bg-slate-950 rounded-2xl border border-slate-200 dark:border-slate-800 p-1 shadow-sm">
                    <button type="button" @click="qty = Math.max(1, qty - 1)" class="w-12 h-12 flex items-center justify-center text-slate-500 hover:text-blue-600 transition-all font-bold text-lg">-</button>
                    <input type="number" name="quantity" x-model="qty" class="w-12 text-center bg-transparent text-sm font-black dark:text-white outline-none border-none focus:ring-0" readonly>
                    <button type="button" @click="qty = Math.min({{ $product['stock'] }}, qty + 1)" class="w-12 h-12 flex items-center justify-center text-slate-500 hover:text-blue-600 transition-all font-bold text-lg">+</button>
                </div>

                <button type="submit" class="flex-1 bg-blue-600 text-white font-bold text-sm py-4 px-8 rounded-2xl hover:bg-blue-700 transition active:scale-95 flex items-center justify-center gap-3 shadow-xl shadow-blue-600/20 group">
                    <svg class="w-5 h-5 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Tambah ke Keranjang
                </button>
            </form>
            
            <div class="mt-6 flex items-center gap-2 text-slate-500">
                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                <p class="text-[11px] font-bold uppercase tracking-widest">Stok Aman: {{ $product['stock'] }} Unit Tersedia</p>
            </div>
        </div>
    </div>

    {{-- Deskripsi --}}
    <div class="mt-24 max-w-3xl">
        <h3 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight mb-6">Deskripsi Produk</h3>
        <div class="prose dark:prose-invert text-slate-500 dark:text-slate-400 leading-relaxed font-medium">
            {{ $product['description'] }}
        </div>
    </div>

</div>
@endsection