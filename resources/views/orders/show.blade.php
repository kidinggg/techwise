@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
@php
    $steps = ['pending', 'processing', 'shipped', 'completed'];
    $currentIndex = array_search($order->status, $steps, true);
    if ($order->status === 'cancelled') {
        $currentIndex = -1;
    }
@endphp

<div class="max-w-7xl mx-auto px-4 pt-8 pb-32 md:py-12">
    <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">Detail Pesanan</p>
            <h1 class="mt-2 text-3xl md:text-5xl font-black tracking-tight text-slate-900 dark:text-white">{{ $order->invoice_number }}</h1>
            <p class="mt-3 text-sm font-medium text-slate-500 dark:text-slate-400">{{ $order->created_at->format('d M Y H:i') }}</p>
        </div>

        <a href="{{ route('orders.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-xs font-black text-slate-700 shadow-sm transition-all duration-300 hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
            Kembali
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        <section class="space-y-6">
            <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Status Pesanan</h2>
                    <x-order-status-badge :status="$order->status" />
                </div>

                @if($order->status === 'cancelled')
                    <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700 dark:bg-red-900/20 dark:text-red-300">
                        Pesanan ini dibatalkan.
                    </div>
                @else
                    <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4">
                        @foreach($steps as $index => $step)
                            <div class="rounded-2xl border p-4 {{ $index <= $currentIndex ? 'border-blue-200 bg-blue-50 dark:border-blue-900/60 dark:bg-blue-900/20' : 'border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-950' }}">
                                <div class="mb-3 flex h-8 w-8 items-center justify-center rounded-full {{ $index <= $currentIndex ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">
                                    <span class="text-xs font-black">{{ $index + 1 }}</span>
                                </div>
                                <p class="text-xs font-black capitalize text-slate-900 dark:text-white">{{ $step }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6">
                <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Item Pesanan</h2>

                <div class="mt-5 space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between gap-4 rounded-2xl bg-slate-50 p-4 dark:bg-slate-950">
                            <div class="min-w-0">
                                <p class="line-clamp-2 text-sm font-black text-slate-900 dark:text-white">{{ $item->product_name }}</p>
                                <p class="mt-1 text-xs font-bold text-slate-400">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                            </div>
                            <p class="shrink-0 text-sm font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6">
                <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Alamat Pengiriman</h2>
                <p class="mt-4 text-sm font-semibold leading-relaxed text-slate-600 dark:text-slate-300">{{ $order->shipping_address }}</p>
                <p class="mt-3 text-sm font-bold text-slate-500 dark:text-slate-400">Telepon: {{ $order->phone }}</p>
            </div>
        </section>

        <aside class="h-fit rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6 lg:sticky lg:top-24">
            <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Ringkasan</h2>

            <div class="mt-5 space-y-4 text-sm font-bold">
                <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                    <span>Total</span>
                    <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                    <span>Payment</span>
                    <span>{{ $order->payment?->status ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between text-slate-500 dark:text-slate-400">
                    <span>Metode</span>
                    <span>{{ $order->payment?->payment_method ?? '-' }}</span>
                </div>
                @if($order->payment?->reference_number)
                    <div class="flex items-center justify-between gap-4 text-slate-500 dark:text-slate-400">
                        <span>Ref</span>
                        <span class="truncate">{{ $order->payment->reference_number }}</span>
                    </div>
                @endif
            </div>

            @if($order->status === 'pending')
                <a href="{{ route('checkout.payment', $order->invoice_number) }}" class="mt-6 flex w-full items-center justify-center rounded-2xl bg-blue-600 px-5 py-4 text-sm font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                    Lanjut Pembayaran
                </a>
            @endif
        </aside>
    </div>
</div>
@endsection
