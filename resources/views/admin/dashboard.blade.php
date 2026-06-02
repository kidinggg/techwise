@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
@php
    $cards = [
        ['label' => 'Total Pesanan', 'value' => $stats['total_orders'], 'tone' => 'text-slate-900 dark:text-white'],
        ['label' => 'Pesanan Baru', 'value' => $stats['pending_orders'], 'tone' => 'text-amber-600 dark:text-amber-300'],
        ['label' => 'Pendapatan Selesai', 'value' => 'Rp ' . number_format($stats['total_revenue'], 0, ',', '.'), 'tone' => 'text-blue-600 dark:text-blue-400'],
        ['label' => 'Total Pelanggan', 'value' => $stats['total_customers'], 'tone' => 'text-slate-900 dark:text-white'],
    ];
    $miniStats = [
        'Processing' => $stats['processing_orders'],
        'Shipped' => $stats['shipped_orders'],
        'Completed' => $stats['completed_orders'],
        'Produk' => $stats['total_products'],
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-white">Admin Dashboard</h1>
            <p class="mt-2 max-w-2xl text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                Ringkasan statistik dan pesanan terbaru.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-blue-600 px-5 py-3 text-xs font-black text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:bg-blue-700">
                Kelola Order
            </a>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-xs font-black text-slate-700 transition-all duration-300 hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
                Produk
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        @foreach($cards as $card)
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $card['label'] }}</p>
                <p class="mt-2 text-2xl font-black {{ $card['tone'] }}">{{ $card['value'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
        @foreach($miniStats as $label => $value)
            <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold dark:border-slate-800 dark:bg-slate-900">
                <span class="text-slate-500 dark:text-slate-400">{{ $label }}</span>
                <span class="float-right text-slate-900 dark:text-white">{{ $value }}</span>
            </div>
        @endforeach
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-5">
        <div class="mb-5 flex items-center justify-between gap-4">
            <h2 class="text-lg font-black tracking-tight text-slate-900 dark:text-white">Order Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-black text-blue-600 transition hover:text-blue-700 dark:text-blue-400">Lihat Semua</a>
        </div>

        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 md:block">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-black uppercase tracking-widest text-slate-400 dark:bg-slate-950">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-4 font-semibold text-slate-500 dark:text-slate-400">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-4 font-black text-slate-900 dark:text-white">{{ $order->invoice_number }}</td>
                            <td class="px-4 py-4 font-semibold text-slate-500 dark:text-slate-400">{{ $order->user->name ?? 'Customer' }}</td>
                            <td class="px-4 py-4 font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-4"><x-order-status-badge :status="$order->status" /></td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-black text-blue-600 dark:text-blue-400">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-sm font-bold text-slate-400">Belum ada order.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="space-y-3 md:hidden">
            @forelse($recentOrders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="block rounded-2xl border border-slate-100 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-black text-slate-900 dark:text-white">{{ $order->invoice_number }}</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ $order->user->name ?? 'Customer' }}</p>
                        </div>
                        <x-order-status-badge :status="$order->status" />
                    </div>
                    <p class="mt-3 text-sm font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                </a>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-200 p-8 text-center text-sm font-bold text-slate-400 dark:border-slate-800">Belum ada order.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
