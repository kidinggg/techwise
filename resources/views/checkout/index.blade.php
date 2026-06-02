@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-7xl mx-auto px-4 pt-8 pb-32 md:py-12">
    <div class="mb-8">
        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">Checkout</p>
        <h1 class="mt-2 text-3xl md:text-5xl font-black tracking-tight text-slate-900 dark:text-white">Konfirmasi Pesanan</h1>
        <p class="mt-3 max-w-2xl text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
            Lengkapi alamat pengiriman dan pilih simulasi metode pembayaran.
        </p>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700 dark:border-red-900/60 dark:bg-red-900/20 dark:text-red-300">
            Mohon periksa kembali data checkout.
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">
        @csrf

        @foreach($selectedItemIds as $itemId)
            <input type="hidden" name="item_ids[]" value="{{ $itemId }}">
        @endforeach

        <section class="space-y-6">
            <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6">
                <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Data Pengiriman</h2>

                <div class="mt-6 grid gap-5">
                    <div>
                        <label for="phone" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Nomor Telepon</label>
                        <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 outline-none transition-all duration-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 dark:border-slate-800 dark:bg-slate-950 dark:text-white" placeholder="08xxxxxxxxxx">
                        <x-input-error :messages="$errors->get('phone')" class="mt-2 text-[11px] text-red-500" />
                    </div>

                    <div>
                        <label for="address" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Alamat Pengiriman</label>
                        <textarea id="address" name="address" rows="5" required class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 outline-none transition-all duration-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 dark:border-slate-800 dark:bg-slate-950 dark:text-white" placeholder="Nama jalan, nomor rumah, kecamatan, kota, kode pos">{{ old('address', $user->address) }}</textarea>
                        <x-input-error :messages="$errors->get('address')" class="mt-2 text-[11px] text-red-500" />
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6">
                <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Metode Pembayaran</h2>

                <div class="mt-5 grid gap-3">
                    @foreach([
                        'bank_transfer' => ['Transfer Bank', 'Simulasi pembayaran via virtual account.'],
                        'e_wallet' => ['E-Wallet', 'Simulasi pembayaran dompet digital.'],
                        'cod' => ['Bayar di Tempat', 'Simulasi COD untuk tugas praktikum.'],
                    ] as $value => [$label, $description])
                        <label class="flex cursor-pointer gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-300 hover:border-blue-600 dark:border-slate-800 dark:bg-slate-950">
                            <input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'bank_transfer') === $value) class="mt-1 h-4 w-4 border-slate-300 text-blue-600 focus:ring-blue-600/20 dark:border-slate-700 dark:bg-slate-950">
                            <span>
                                <span class="block text-sm font-black text-slate-900 dark:text-white">{{ $label }}</span>
                                <span class="mt-1 block text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $description }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        </section>

        <aside class="h-fit rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6 lg:sticky lg:top-24">
            <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Ringkasan Pesanan</h2>

            <div class="mt-5 space-y-4">
                @foreach($cartItems as $item)
                    @php
                        $unitPrice = (float) $item->product->price + (float) ($item->variant?->price_adjustment ?? 0);
                    @endphp
                    <div class="flex gap-3">
                        <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="h-16 w-16 rounded-2xl object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="line-clamp-2 text-xs font-black text-slate-900 dark:text-white">{{ $item->product->name }}</p>
                            <p class="mt-1 text-[11px] font-bold text-slate-400">{{ $item->quantity }} x Rp {{ number_format($unitPrice, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="my-6 border-t border-slate-100 dark:border-slate-800"></div>

            <div class="flex items-end justify-between">
                <span class="text-sm font-black text-slate-900 dark:text-white">Total Tagihan</span>
                <span class="text-2xl font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>

            <button type="submit" class="mt-6 flex w-full items-center justify-center rounded-2xl bg-blue-600 px-5 py-4 text-sm font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                Buat Pesanan
            </button>
        </aside>
    </form>
</div>
@endsection
