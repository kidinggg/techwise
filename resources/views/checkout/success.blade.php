@extends('layouts.app')

@section('title', 'Checkout Berhasil')

@section('content')
<div class="max-w-3xl mx-auto px-4 pt-10 pb-32 md:py-16">
    <div class="rounded-3xl border border-slate-100 bg-white p-8 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-12">
        <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-3xl bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12.75 11.25 15 15.5 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
        </div>

        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">Berhasil</p>
        <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900 dark:text-white">Pembayaran Diproses</h1>

        @if($order)
            <p class="mx-auto mt-3 max-w-md text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                Pesanan {{ $order->invoice_number }} sudah masuk status <span class="font-black text-slate-900 dark:text-white">{{ ucfirst($order->status) }}</span>.
            </p>
            <div class="mt-8 rounded-2xl bg-slate-50 p-5 text-left dark:bg-slate-950">
                <div class="flex items-center justify-between text-sm font-bold text-slate-500 dark:text-slate-400">
                    <span>Total</span>
                    <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        @else
            <p class="mx-auto mt-3 max-w-md text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                Pesanan berhasil diproses.
            </p>
        @endif

        <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
            <a href="{{ route('orders.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                Lihat Pesanan Saya
            </a>
            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-black text-slate-700 transition-all duration-300 hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                Belanja Lagi
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-black text-slate-700 transition-all duration-300 hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                Kembali ke Home
            </a>
        </div>
    </div>
</div>
@endsection
