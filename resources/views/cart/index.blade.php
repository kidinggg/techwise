@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-7xl mx-auto px-4 pt-8 pb-48 md:py-12">
    <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">Keranjang</p>
            <h1 class="mt-2 text-3xl md:text-5xl font-black tracking-tight text-slate-900 dark:text-white">Keranjang Belanja</h1>
            <p class="mt-3 max-w-2xl text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                Cek ulang produk pilihan Anda sebelum lanjut ke pembayaran.
            </p>
        </div>

        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-xs font-bold text-slate-700 shadow-sm transition-all duration-300 hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-blue-500 dark:hover:text-blue-400">
            Lanjut Belanja
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-bold text-green-700 dark:border-green-900/60 dark:bg-green-900/20 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700 dark:border-red-900/60 dark:bg-red-900/20 dark:text-red-300">
            {{ session('error') }}
        </div>
    @endif

    @if($cart->items->isEmpty())
        <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-8 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-14">
            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-3xl bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17M17 17a2 2 0 110 4 2 2 0 010-4ZM7 17a2 2 0 110 4 2 2 0 010-4Z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-black tracking-tight text-slate-900 dark:text-white">Keranjang masih kosong</h2>
            <p class="mx-auto mt-3 max-w-md text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                Pilih laptop, komponen PC, atau aksesoris yang Anda butuhkan, lalu tambahkan ke keranjang.
            </p>
            <a href="{{ route('products.index') }}" class="mt-8 inline-flex items-center justify-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                Jelajahi Produk
            </a>
        </div>
    @else
        @php
            $selectableItems = $cart->items->map(function ($item) {
                $unitPrice = (float) $item->product->price + (float) ($item->variant?->price_adjustment ?? 0);

                return [
                    'id' => (string) $item->id,
                    'price' => $unitPrice,
                    'quantity' => (int) $item->quantity,
                ];
            })->values();
        @endphp

        <div
            x-data="{
                items: @js($selectableItems),
                selected: {},
                init() {
                    this.items.forEach((item) => this.selected[item.id] = true);
                },
                get selectedItems() {
                    return this.items.filter((item) => this.selected[item.id]);
                },
                get allSelected() {
                    return this.items.length > 0 && this.selectedItems.length === this.items.length;
                },
                toggleAll() {
                    const nextValue = ! this.allSelected;
                    this.items.forEach((item) => this.selected[item.id] = nextValue);
                },
                get selectedQuantity() {
                    return this.selectedItems.reduce((total, item) => total + item.quantity, 0);
                },
                get selectedSubtotal() {
                    return this.selectedItems.reduce((total, item) => total + (item.price * item.quantity), 0);
                },
                formatRupiah(value) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                }
            }"
            class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]"
        >
            <div class="space-y-4">
                <div class="flex items-center justify-between rounded-3xl border border-slate-100 bg-white px-4 py-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:px-5">
                    <label class="flex cursor-pointer items-center gap-3 text-sm font-black text-slate-800 dark:text-slate-100">
                        <input type="checkbox" :checked="allSelected" @change="toggleAll()" class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-600/20 dark:border-slate-700 dark:bg-slate-950">
                        <span>Pilih Semua</span>
                    </label>
                    <span class="text-xs font-bold text-slate-400" x-text="selectedQuantity + ' item dipilih'"></span>
                </div>

                @foreach($cart->items as $item)
                    @php
                        $unitPrice = (float) $item->product->price + (float) ($item->variant?->price_adjustment ?? 0);
                        $lineSubtotal = $unitPrice * $item->quantity;
                        $availableStock = $item->variant ? $item->variant->stock : $item->product->stock;
                    @endphp

                    <div class="rounded-3xl border border-slate-100 bg-white p-3 shadow-sm transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 dark:border-slate-800 dark:bg-slate-900 md:p-5">
                        <div class="grid grid-cols-[auto_6rem_minmax(0,1fr)] gap-3 md:grid-cols-[auto_112px_minmax(0,1fr)] md:gap-4">
                            <div class="flex pt-9 md:pt-11">
                                <input type="checkbox" x-model="selected['{{ $item->id }}']" class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-600/20 dark:border-slate-700 dark:bg-slate-950">
                            </div>

                            <a href="{{ route('products.show', $item->product->slug) }}" class="block h-24 w-24 overflow-hidden rounded-2xl bg-slate-50 dark:bg-slate-950 md:h-28 md:w-28">
                                <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover transition-all duration-300 hover:scale-105">
                            </a>

                            <div class="min-w-0">
                                <div class="flex gap-2 md:gap-4">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-[10px] font-black uppercase tracking-widest text-blue-600 dark:text-blue-400">
                                            {{ $item->product->category->name ?? 'Produk TechWise' }}
                                        </p>
                                        <a href="{{ route('products.show', $item->product->slug) }}" class="mt-1 line-clamp-2 block text-sm font-black leading-snug text-slate-900 transition-all duration-300 hover:text-blue-600 dark:text-white dark:hover:text-blue-400 md:text-base">
                                            {{ $item->product->name }}
                                        </a>
                                        @if($item->variant)
                                            <p class="mt-1 text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $item->variant->name }}</p>
                                        @endif
                                    </div>

                                    <form method="POST" action="{{ route('cart.destroy', $item->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-xl text-slate-400 transition-all duration-300 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20 dark:hover:text-red-400 md:h-10 md:w-10 md:rounded-2xl" aria-label="Hapus produk">
                                            <svg class="h-4 w-4 md:h-5 md:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m-9 0 1 14h8l1-14M10 11v6m4-6v6"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>

                                <div class="mt-3 grid gap-3 md:mt-5 md:grid-cols-3 md:items-end md:gap-4">
                                    <div>
                                        <p class="hidden text-[10px] font-black uppercase tracking-widest text-slate-400 md:block">Harga</p>
                                        <p class="mt-1 text-sm font-black text-blue-600 dark:text-blue-400 md:text-slate-900 md:dark:text-white">Rp {{ number_format($unitPrice, 0, ',', '.') }}</p>
                                    </div>

                                    <form x-data="{ qty: {{ $item->quantity }} }" x-ref="quantityForm" method="POST" action="{{ route('cart.update', $item->id) }}" class="flex items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" x-model="qty">

                                        <div class="flex items-center rounded-xl border border-slate-200 bg-slate-50 p-0.5 dark:border-slate-800 dark:bg-slate-950 md:rounded-2xl md:p-1">
                                            <button type="button" @click="qty = Math.max(1, qty - 1); $nextTick(() => $refs.quantityForm.submit())" class="flex h-8 w-8 items-center justify-center rounded-lg text-base font-black text-slate-500 transition-all duration-300 hover:bg-white hover:text-blue-600 dark:hover:bg-slate-900 dark:hover:text-blue-400 md:h-10 md:w-10 md:rounded-xl md:text-lg">-</button>
                                            <input type="number" x-model="qty" min="1" max="{{ $availableStock }}" readonly class="h-8 w-9 border-0 bg-transparent text-center text-xs font-black text-slate-900 focus:ring-0 dark:text-white md:h-10 md:w-12 md:text-sm">
                                            <button type="button" @click="qty = Math.min({{ max(1, $availableStock) }}, qty + 1); $nextTick(() => $refs.quantityForm.submit())" class="flex h-8 w-8 items-center justify-center rounded-lg text-base font-black text-slate-500 transition-all duration-300 hover:bg-white hover:text-blue-600 dark:hover:bg-slate-900 dark:hover:text-blue-400 md:h-10 md:w-10 md:rounded-xl md:text-lg">+</button>
                                        </div>
                                    </form>

                                    <div class="hidden md:block md:text-right">
                                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Subtotal</p>
                                        <p class="mt-1 text-base font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($lineSubtotal, 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                <p class="mt-3 text-[10px] font-bold uppercase tracking-widest text-slate-400 md:mt-4 md:text-[11px]">Stok tersedia: {{ $availableStock }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <aside class="hidden h-fit rounded-3xl border border-slate-100 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:block lg:sticky lg:top-24">
                <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Ringkasan Belanja</h2>

                <div class="mt-6 space-y-4 text-sm font-bold">
                    <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                        <span>Total Item</span>
                        <span x-text="selectedQuantity + ' item'"></span>
                    </div>
                    <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                        <span>Subtotal</span>
                        <span x-text="formatRupiah(selectedSubtotal)"></span>
                    </div>
                    <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                        <span>Diskon</span>
                        <span>Rp0</span>
                    </div>
                </div>

                <div class="my-6 border-t border-slate-100 dark:border-slate-800"></div>

                <div class="flex items-end justify-between">
                    <span class="text-sm font-black text-slate-900 dark:text-white">Total Tagihan</span>
                    <span class="text-2xl font-black text-blue-600 dark:text-blue-400" x-text="formatRupiah(selectedSubtotal)"></span>
                </div>

                <form method="GET" action="{{ route('checkout.index') }}" class="mt-6">
                    <template x-for="item in selectedItems" :key="item.id">
                        <input type="hidden" name="items[]" :value="item.id">
                    </template>

                    <button type="submit" :disabled="selectedQuantity < 1" :class="selectedQuantity > 0 ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20 hover:bg-blue-700 active:scale-95' : 'bg-slate-200 text-slate-500 dark:bg-slate-800 dark:text-slate-400'" class="flex w-full items-center justify-center rounded-2xl px-5 py-4 text-sm font-bold transition-all duration-300 disabled:cursor-not-allowed">
                        Lanjut Checkout
                    </button>
                </form>

                <p class="mt-4 text-center text-[11px] font-semibold leading-relaxed text-slate-400">
                    Checkout akan aktif setelah Modul 9 selesai distabilkan.
                </p>
            </aside>

            <div class="fixed inset-x-0 bottom-16 z-40 border-t border-slate-200 bg-white/95 px-4 py-3 shadow-[0_-10px_30px_rgba(15,23,42,0.08)] backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/95 md:hidden">
                <div class="mx-auto flex max-w-md items-center gap-3">
                    <label class="flex shrink-0 cursor-pointer items-center gap-2 text-xs font-black text-slate-700 dark:text-slate-200">
                        <input type="checkbox" :checked="allSelected" @change="toggleAll()" class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-600/20 dark:border-slate-700 dark:bg-slate-950">
                        <span>Semua</span>
                    </label>

                    <div class="min-w-0 flex-1 text-right">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400" x-text="selectedQuantity + ' item'"></p>
                        <p class="truncate text-sm font-black text-blue-600 dark:text-blue-400" x-text="formatRupiah(selectedSubtotal)"></p>
                    </div>

                    <form method="GET" action="{{ route('checkout.index') }}" class="shrink-0">
                        <template x-for="item in selectedItems" :key="item.id">
                            <input type="hidden" name="items[]" :value="item.id">
                        </template>

                        <button type="submit" :disabled="selectedQuantity < 1" :class="selectedQuantity > 0 ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20 active:scale-95' : 'bg-slate-200 text-slate-500 dark:bg-slate-800 dark:text-slate-400'" class="rounded-2xl px-4 py-3 text-xs font-black transition-all duration-300 disabled:cursor-not-allowed">
                            Checkout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
