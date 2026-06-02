@props(['product'])

@php
    $slug = data_get($product, 'slug');
    $name = data_get($product, 'name', 'Produk TechWise');
    $image = data_get($product, 'image');
    $price = data_get($product, 'price', 0);
    $category = data_get($product, 'category');
    $categoryName = is_string($category) ? $category : data_get($product, 'category.name', 'Komponen');
@endphp

<a href="{{ route('products.show', $slug) }}" 
   class="group block bg-white dark:bg-slate-900 rounded-3xl p-4 border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-500 relative overflow-hidden cursor-pointer">
    
    {{-- Gambar Produk --}}
    <div class="relative aspect-square rounded-2xl overflow-hidden mb-4 bg-slate-50 dark:bg-slate-950">
        <img src="{{ $image }}" 
             alt="{{ $name }}" 
             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        
        <div class="absolute inset-0 bg-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
    </div>

    {{-- Info Produk --}}
    <div class="space-y-1.5">
        <span class="text-[10px] font-black text-blue-600 dark:text-blue-400 uppercase tracking-widest">
            {{ $categoryName ?: 'Komponen' }}
        </span>
        
        <h3 class="font-bold text-slate-800 dark:text-slate-100 text-sm leading-snug line-clamp-2 min-h-[2.5rem]">
            {{ $name }}
        </h3>
        
        <div class="pt-2 flex items-center justify-between">
            <span class="text-sm font-black text-slate-900 dark:text-white">
                Rp {{ number_format($price, 0, ',', '.') }}
            </span>
            
            <div class="w-8 h-8 rounded-xl bg-slate-50 dark:bg-slate-800 text-slate-400 dark:text-slate-500 group-hover:bg-blue-600 group-hover:text-white transition-all flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            </div>
        </div>
    </div>
</a>
