@extends('layouts.admin')

@section('title', 'Detail Order')

@section('content')
<div class="space-y-6">
    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-bold text-green-700 dark:border-green-900/60 dark:bg-green-900/20 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-white">Detail Pesanan #{{ $order->invoice_number }}</h1>
            <p class="mt-2 text-sm font-medium text-slate-500 dark:text-slate-400">{{ $order->created_at->format('d M Y H:i') }}</p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-xs font-black text-slate-700 transition-all duration-300 hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
            Kembali
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
        <section class="space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-black text-slate-900 dark:text-white">Daftar Produk</h2>
                <div class="mt-5 overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-[11px] font-black uppercase tracking-widest text-slate-400 dark:bg-slate-950">
                            <tr>
                                <th class="px-4 py-3">Produk</th>
                                <th class="px-4 py-3">Harga</th>
                                <th class="px-4 py-3">Qty</th>
                                <th class="px-4 py-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="px-4 py-4 font-black text-slate-900 dark:text-white">{{ $item->product_name }}</td>
                                    <td class="px-4 py-4 font-semibold text-slate-500 dark:text-slate-400">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-4 font-semibold text-slate-500 dark:text-slate-400">{{ $item->quantity }}</td>
                                    <td class="px-4 py-4 font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <h2 class="text-lg font-black text-slate-900 dark:text-white">Info Pengiriman</h2>
                <div class="mt-4 grid gap-4 text-sm font-semibold text-slate-500 dark:text-slate-400 md:grid-cols-2">
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Customer</p>
                        <p class="mt-1 text-slate-900 dark:text-white">{{ $order->user->name ?? '-' }}</p>
                        <p class="mt-1">{{ $order->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Telepon</p>
                        <p class="mt-1 text-slate-900 dark:text-white">{{ $order->phone }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Alamat</p>
                        <p class="mt-1 text-slate-900 dark:text-white">{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>
        </section>

        <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 lg:sticky lg:top-24">
            <div class="flex items-center justify-between">
                <span class="text-sm font-black text-slate-900 dark:text-white">Status</span>
                <x-order-status-badge :status="$order->status" />
            </div>

            <div class="mt-6 rounded-2xl bg-slate-50 p-4 dark:bg-slate-950">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Tagihan</p>
                <p class="mt-2 text-2xl font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs font-bold text-slate-500">Payment: {{ $order->payment?->status ?? '-' }}</p>
            </div>

            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-6">
                @csrf
                @method('PUT')
                <label for="status" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Update Status</label>
                <select id="status" name="status" class="mt-2 block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-black text-slate-900 outline-none transition-all duration-300 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                    @foreach($statuses as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>

                <button type="submit" class="mt-4 flex w-full items-center justify-center rounded-2xl bg-blue-600 px-5 py-4 text-sm font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700 active:scale-95">
                    Simpan Status
                </button>
            </form>
        </aside>
    </div>
</div>
@endsection
