@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-6xl mx-auto px-4 pt-8 pb-32 md:py-12">
    <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-[11px] font-black uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">Riwayat</p>
            <h1 class="mt-2 text-3xl md:text-5xl font-black tracking-tight text-slate-900 dark:text-white">Pesanan Saya</h1>
            <p class="mt-3 max-w-2xl text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                Pantau status transaksi dan detail pesanan TechWise Anda.
            </p>
        </div>

        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-xs font-black text-slate-700 shadow-sm transition-all duration-300 hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
            Belanja Lagi
        </a>
    </div>

    <div class="space-y-4">
        @forelse($orders as $order)
            <article class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm transition-all duration-300 hover:shadow-lg hover:shadow-blue-500/5 dark:border-slate-800 dark:bg-slate-900">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-base font-black text-slate-900 dark:text-white">{{ $order->invoice_number }}</h2>
                            <x-order-status-badge :status="$order->status" />
                        </div>
                        <p class="mt-2 text-xs font-bold text-slate-400">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>

                    <div class="flex items-center justify-between gap-4 md:justify-end">
                        <div class="text-left md:text-right">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total</p>
                            <p class="mt-1 text-lg font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('orders.show', $order->invoice_number) }}" class="inline-flex shrink-0 items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-xs font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                            Detail
                        </a>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-2 text-xs font-bold text-slate-500 dark:text-slate-400">
                    <span class="rounded-full bg-slate-50 px-3 py-1 dark:bg-slate-950">Payment: {{ $order->payment?->status ?? '-' }}</span>
                </div>
            </article>
        @empty
            <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-8 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-14">
                <h2 class="text-2xl font-black tracking-tight text-slate-900 dark:text-white">Belum ada pesanan</h2>
                <p class="mx-auto mt-3 max-w-md text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                    Pesanan Anda akan muncul di sini setelah checkout berhasil.
                </p>
                <a href="{{ route('products.index') }}" class="mt-8 inline-flex items-center justify-center rounded-2xl bg-blue-600 px-6 py-3 text-sm font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                    Jelajahi Produk
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
