@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="max-w-4xl mx-auto px-4 pt-8 pb-32 md:py-12">
    <div class="mb-8">
        <p class="text-[11px] font-black uppercase tracking-[0.2em] text-blue-600 dark:text-blue-400">Pusat Info</p>
        <h1 class="mt-2 text-3xl md:text-5xl font-black tracking-tight text-slate-900 dark:text-white">Notifikasi</h1>
        <p class="mt-3 max-w-2xl text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
            Update transaksi dan informasi akun TechWise akan muncul di sini.
        </p>
    </div>

    <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-8 text-center shadow-sm dark:border-slate-800 dark:bg-slate-900 md:p-14">
        <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-3xl bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.17V11a6 6 0 1 0-12 0v3.17a2 2 0 0 1-.6 1.43L4 17h5"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9.5 17a2.5 2.5 0 0 0 5 0"/>
            </svg>
        </div>

        <h2 class="text-2xl font-black tracking-tight text-slate-900 dark:text-white">Belum ada notifikasi</h2>
        <p class="mx-auto mt-3 max-w-md text-sm font-medium leading-relaxed text-slate-500 dark:text-slate-400">
            Saat ada update penting, notifikasi akan tampil di halaman ini.
        </p>
    </div>
</div>
@endsection
