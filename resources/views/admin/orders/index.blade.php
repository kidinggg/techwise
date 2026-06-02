@extends('layouts.admin')

@section('title', 'Admin Orders')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 dark:text-white">Manajemen Pesanan</h1>
            <p class="mt-2 max-w-2xl text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
                Kelola semua transaksi yang masuk.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-3 text-xs font-black text-slate-700 transition-all duration-300 hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300">
            Dashboard
        </a>
    </div>

    <div class="flex gap-2 overflow-x-auto pb-1">
        <a href="{{ route('admin.orders.index') }}" class="shrink-0 rounded-full px-4 py-2 text-xs font-black transition-all duration-300 {{ blank($status) ? 'bg-blue-600 text-white' : 'bg-white text-slate-500 border border-slate-200 dark:bg-slate-900 dark:border-slate-800 dark:text-slate-400' }}">Semua</a>
        @foreach($statuses as $item)
            <a href="{{ route('admin.orders.index', ['status' => $item]) }}" class="shrink-0 rounded-full px-4 py-2 text-xs font-black capitalize transition-all duration-300 {{ $status === $item ? 'bg-blue-600 text-white' : 'bg-white text-slate-500 border border-slate-200 dark:bg-slate-900 dark:border-slate-800 dark:text-slate-400' }}">{{ $item }}</a>
        @endforeach
    </div>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-5">
        <div class="hidden overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 md:block">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-[11px] font-black uppercase tracking-widest text-slate-400 dark:bg-slate-950">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-4 font-semibold text-slate-500 dark:text-slate-400">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-4 font-black text-slate-900 dark:text-white">{{ $order->invoice_number }}</td>
                            <td class="px-4 py-4 font-semibold text-slate-500 dark:text-slate-400">{{ $order->user->name ?? 'Customer' }}</td>
                            <td class="px-4 py-4 font-black text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-4"><x-order-status-badge :status="$order->status" /></td>
                            <td class="px-4 py-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-black text-white">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm font-bold text-slate-400">Belum ada order.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="space-y-3 md:hidden">
            @forelse($orders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="block rounded-2xl border border-slate-100 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-black text-slate-900 dark:text-white">{{ $order->invoice_number }}</p>
                            <p class="mt-1 text-xs font-semibold text-slate-500">{{ $order->user->name ?? 'Customer' }}</p>
                        </div>
                        <x-order-status-badge :status="$order->status" />
                    </div>
                    <div class="mt-3 flex items-center justify-between text-xs font-bold text-slate-500">
                        <span>Payment: {{ $order->payment?->status ?? '-' }}</span>
                        <span class="text-blue-600 dark:text-blue-400">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </a>
            @empty
                <p class="rounded-2xl border border-dashed border-slate-200 p-8 text-center text-sm font-bold text-slate-400 dark:border-slate-800">Belum ada order.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </section>
</div>
@endsection
