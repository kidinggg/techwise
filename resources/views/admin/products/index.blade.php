@extends('layouts.admin')

@section('title', 'Admin Products')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-white">Kelola Stok Produk</h1>
            <p class="mt-2 max-w-2xl text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                Daftar semua produk beserta informasi stok saat ini.
            </p>
        </div>

        <button type="button" disabled class="inline-flex cursor-not-allowed items-center justify-center rounded-xl bg-slate-200 px-5 py-3 text-xs font-black text-slate-500 dark:bg-slate-800 dark:text-slate-400">
            Tambah Produk
        </button>
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-5">
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 md:block">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-black uppercase tracking-widest text-slate-400 dark:bg-slate-950">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Stok</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($products as $product)
                        <tr>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-12 w-12 rounded-2xl object-cover">
                                    <span class="font-black text-slate-900 dark:text-white">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 font-black text-slate-900 dark:text-white">{{ $product->stock }}</td>
                            <td class="px-4 py-4">
                                <button type="button" disabled class="rounded-lg bg-slate-200 px-3 py-2 text-xs font-black text-slate-500 dark:bg-slate-800 dark:text-slate-400">Edit</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-sm font-bold text-slate-400">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="grid gap-3 md:hidden">
            @forelse($products as $product)
                <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
                    <div class="flex gap-3">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-16 w-16 rounded-2xl object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="line-clamp-2 text-sm font-black text-slate-900 dark:text-white">{{ $product->name }}</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ $product->category->name ?? '-' }}</p>
                            <p class="mt-2 text-sm font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="shrink-0 text-xs font-black text-slate-500">Stok {{ $product->stock }}</p>
                    </div>
                </div>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-200 p-8 text-center text-sm font-bold text-slate-400 dark:border-slate-800">Belum ada produk.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>
    </section>
</div>
@endsection
