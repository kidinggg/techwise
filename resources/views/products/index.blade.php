@extends('layouts.app')
@section('title', 'Katalog Produk')
@section('content')

<div class="max-w-7xl mx-auto px-4 py-8">
    
    {{-- Header Minimalis --}}
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-slate-100 dark:border-slate-800 pb-8">
        <div>
            <h2 class="text-3xl md:text-5xl font-black text-slate-900 dark:text-white tracking-tighter">Katalog <span class="text-blue-600">Produk</span></h2>
            <p class="text-slate-500 mt-3 text-sm font-medium">Eksplorasi laptop, komponen PC, dan aksesoris original bergaransi.</p>
        </div>
        
        {{-- Search Bar Elegan --}}
        <div class="w-full md:w-80 relative">
            <input type="text" placeholder="Cari laptop atau komponen..." class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white rounded-2xl px-5 py-3.5 pl-12 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all shadow-sm">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
    </div>

    {{-- Filter Kategori --}}
    <div class="mb-10 flex flex-wrap gap-3">
        @foreach(['Semua', 'Laptop Gaming', 'Laptop Produktivitas', 'Graphics Card', 'Memory (RAM)', 'Storage'] as $index => $cat)
            <button class="px-5 py-2.5 {{ $index === 0 ? 'bg-slate-900 text-white dark:bg-white dark:text-slate-900' : 'bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:border-blue-600 hover:text-blue-600' }} text-[11px] font-bold rounded-full transition-all active:scale-95 shadow-sm">
                {{ $cat }}
            </button>
        @endforeach
    </div>

    {{-- Grid Produk --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-16">
        @foreach($products as $item)
            @include('components.product-card', ['product' => $item])
        @endforeach
    </div>

</div>
@endsection