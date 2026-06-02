@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    {{-- ========== HERO CAROUSEL ========== --}}
    <div x-data="{ activeSlide: 1, slides: 3 }" x-init="setInterval(() => activeSlide = activeSlide < slides ? activeSlide + 1 : 1, 4000)" class="relative w-full h-[300px] md:h-[400px] rounded-[2rem] overflow-hidden mb-12 shadow-sm group">
        
        {{-- Slides --}}
        {{-- Slide 1 --}}
        <div x-show="activeSlide === 1" class="absolute inset-0 w-full h-full flex flex-col justify-center px-10 md:px-20 transition-opacity duration-500 bg-slate-900">
            <img src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?q=80&w=1442" class="absolute inset-0 w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/80 to-transparent"></div>
            <div class="relative z-10 max-w-lg">
                <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter mb-2">Setup <span class="text-blue-500">Keren</span><br>dan Powerful</h1>
                <p class="text-slate-300 text-sm md:text-base mb-6 font-medium">Aksesoris PC Performa Maksimal</p>
                <div class="flex items-center gap-4 mb-6">
                    <span class="line-through text-slate-400 text-sm">Rp15.000.000</span>
                    <span class="text-xl font-bold text-blue-500">Rp12.500.000</span>
                </div>
                <button class="px-8 py-3 bg-blue-600 text-white font-bold text-sm rounded-full hover:bg-blue-700 transition">Cek Sekarang</button>
            </div>
        </div>

        {{-- Slide 2 --}}
        <div x-show="activeSlide === 2" style="display: none;" class="absolute inset-0 w-full h-full flex flex-col justify-center px-10 md:px-20 transition-opacity duration-500 bg-slate-900">
            <img src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?q=80&w=1440" class="absolute inset-0 w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/80 to-transparent"></div>
            <div class="relative z-10 max-w-lg">
                <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter mb-2">Power Supply<br><span class="text-blue-500">Terbaik 2024</span></h1>
                <p class="text-slate-300 text-sm md:text-base mb-6 font-medium">Corsair RM Series - Gold Rated</p>
                <div class="flex items-center gap-4 mb-6">
                    <span class="line-through text-slate-400 text-sm">Rp3.200.000</span>
                    <span class="text-xl font-bold text-blue-500">Rp2.400.000</span>
                </div>
                <button class="px-8 py-3 bg-blue-600 text-white font-bold text-sm rounded-full hover:bg-blue-700 transition">Cek Sekarang</button>
            </div>
        </div>

        {{-- Slide 3 --}}
        <div x-show="activeSlide === 3" style="display: none;" class="absolute inset-0 w-full h-full flex flex-col justify-center px-10 md:px-20 transition-opacity duration-500 bg-slate-900">
            <img src="https://images.unsplash.com/photo-1591488320449-011701bb6704?q=80&w=1440" class="absolute inset-0 w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/80 to-transparent"></div>
            <div class="relative z-10 max-w-lg">
                <h1 class="text-4xl md:text-5xl font-black text-white uppercase tracking-tighter mb-2">VGA RTX 4080<br><span class="text-blue-500">Super 16GB</span></h1>
                <p class="text-slate-300 text-sm md:text-base mb-6 font-medium">Ray Tracing Ultra untuk Gamers</p>
                <div class="flex items-center gap-4 mb-6">
                    <span class="line-through text-slate-400 text-sm">Rp21.000.000</span>
                    <span class="text-xl font-bold text-blue-500">Rp18.900.000</span>
                </div>
                <button class="px-8 py-3 bg-blue-600 text-white font-bold text-sm rounded-full hover:bg-blue-700 transition">Cek Sekarang</button>
            </div>
        </div>

        {{-- Arrows --}}
        <button @click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slides" class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/20 hover:bg-white/40 backdrop-blur-md rounded-full flex items-center justify-center text-white transition opacity-0 group-hover:opacity-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <button @click="activeSlide = activeSlide < slides ? activeSlide + 1 : 1" class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-white/20 hover:bg-white/40 backdrop-blur-md rounded-full flex items-center justify-center text-white transition opacity-0 group-hover:opacity-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>

        {{-- Dots --}}
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 flex gap-2 z-20">
            @for ($i = 1; $i <= 3; $i++)
                <button @click="activeSlide = {{ $i }}" class="h-2 rounded-full transition-all duration-300" :class="activeSlide === {{ $i }} ? 'bg-blue-500 w-6' : 'bg-white/50 w-2'"></button>
            @endfor
        </div>
    </div>

    {{-- ========== FEATURES ========== --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 flex items-center gap-4 border border-slate-100 dark:border-slate-800 shadow-sm transition-colors">
            <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            </div>
            <div>
                <h4 class="font-bold text-slate-800 dark:text-white text-sm">Gratis Ongkir</h4>
                <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mt-0.5">Pembelian > Rp 100rb</p>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 flex items-center gap-4 border border-slate-100 dark:border-slate-800 shadow-sm transition-colors">
            <div class="w-12 h-12 bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h4 class="font-bold text-slate-800 dark:text-white text-sm">Produk Original</h4>
                <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mt-0.5">100% garansi asli</p>
            </div>
        </div>
        
        <div class="bg-white dark:bg-slate-900 rounded-3xl p-6 flex items-center gap-4 border border-slate-100 dark:border-slate-800 shadow-sm transition-colors">
            <div class="w-12 h-12 bg-orange-50 dark:bg-orange-900/30 text-orange-600 dark:text-orange-400 rounded-2xl flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </div>
            <div>
                <h4 class="font-bold text-slate-800 dark:text-white text-sm">Mudah Retur</h4>
                <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest mt-0.5">30 hari pengembalian</p>
            </div>
        </div>
    </div>

    {{-- ========== CATEGORY PILLS ========== --}}
    <div class="mb-10">
        <h3 class="text-xl font-bold dark:text-white mb-6">Kategori Pilihan</h3>
        <div class="flex flex-wrap gap-3">
            @foreach(['Komponen PC', 'Laptop Gaming', 'Aksesoris', 'Monitor'] as $category)
                <button class="px-6 py-2.5 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 font-bold text-[11px] rounded-full text-slate-700 dark:text-slate-300 hover:bg-blue-600 dark:hover:bg-blue-600 hover:text-white dark:hover:text-white transition-all active:scale-95 shadow-sm">
                    {{ $category }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- ========== PRODUCT GRID ========== --}}
    <div class="mb-16">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold dark:text-white">Produk Unggulan</h3>
            <a href="{{ route('products.index') }}" class="text-[11px] font-bold text-blue-600 dark:text-blue-400 hover:underline uppercase tracking-widest">Lihat Semua</a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @if(isset($featuredProducts) && count($featuredProducts) > 0)
                @foreach($featuredProducts as $item)
                    @include('components.product-card', ['product' => $item])
                @endforeach
            @else
                <div class="col-span-full text-center py-10 text-slate-500 dark:text-slate-400 text-sm border border-dashed border-slate-300 dark:border-slate-700 rounded-3xl">
                    Produk belum tersedia.
                </div>
            @endif
        </div>
    </div>

</div>
@endsection