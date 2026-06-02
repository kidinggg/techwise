@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="max-w-5xl mx-auto px-4 pt-8 pb-32 md:py-12">
    <div class="mb-8">
        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">Pembayaran</p>
        <h1 class="mt-2 text-3xl md:text-5xl font-black tracking-tight text-slate-900 dark:text-white">Simulasi Pembayaran</h1>
        <p class="mt-3 max-w-2xl text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
            Invoice {{ $order->invoice_number }} sudah dibuat. Klik bayar untuk menyelesaikan simulasi.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-bold text-green-700 dark:border-green-900/60 dark:bg-green-900/20 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
        <section class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6">
            <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Item Pesanan</h2>

            <div class="mt-5 space-y-4">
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
        </section>

        <aside class="h-fit rounded-3xl border border-slate-100 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-6 lg:sticky lg:top-24">
            <p class="text-[11px] font-black uppercase tracking-widest text-slate-400">Total Pembayaran</p>
            <p class="mt-2 text-3xl font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
            <p class="mt-3 text-xs font-semibold leading-relaxed text-slate-500 dark:text-slate-400">
                Status saat ini: <span class="font-black text-slate-900 dark:text-white">{{ ucfirst($order->status) }}</span>
            </p>

            @if($order->status === 'pending')
                <form method="POST" action="{{ route('checkout.pay', $order->invoice_number) }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="payment_method" value="{{ $order->payment?->payment_method ?? 'simulation' }}">
                    <div>
                        <label for="reference_number" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Nomor Referensi</label>
                        <input id="reference_number" name="reference_number" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-900 outline-none transition-all duration-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 dark:border-slate-800 dark:bg-slate-950 dark:text-white" placeholder="Opsional">
                    </div>

                    <button type="submit" class="flex w-full items-center justify-center rounded-2xl bg-blue-600 px-5 py-4 text-sm font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                        Bayar Simulasi
                    </button>
                </form>
            @else
                <a href="{{ route('checkout.success', ['invoice' => $order->invoice_number]) }}" class="mt-6 flex w-full items-center justify-center rounded-2xl bg-blue-600 px-5 py-4 text-sm font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                    Lihat Status
                </a>
            @endif
        </aside>
    </div>
</div>
@endsection
