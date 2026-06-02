<!DOCTYPE html>
<html lang="id" class="dark:bg-slate-950 scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechWise Admin - @yield('title', 'Dashboard')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900 transition-colors duration-300 dark:bg-slate-950 dark:text-slate-100">
@php
    $adminLinks = [
        ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'dashboard'],
        ['label' => 'Orders', 'href' => route('admin.orders.index'), 'active' => request()->routeIs('admin.orders.*'), 'icon' => 'orders'],
        ['label' => 'Products', 'href' => route('admin.products.index'), 'active' => request()->routeIs('admin.products.*'), 'icon' => 'products'],
        ['label' => 'Customers', 'href' => '#', 'active' => false, 'icon' => 'customers', 'disabled' => true],
        ['label' => 'Reports', 'href' => '#', 'active' => false, 'icon' => 'reports', 'disabled' => true],
    ];
@endphp

<div x-data="{ sidebarOpen: false }" class="min-h-screen">
    <aside class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900 lg:block">
        <div class="flex h-16 items-center border-b border-slate-200 px-6 dark:border-slate-800">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex">
                <x-brand-logo icon-class="h-8 w-8" text-class="text-xl" />
            </a>
        </div>

        <nav class="space-y-1 px-4 py-5">
            @include('layouts.partials.admin-nav-links', ['links' => $adminLinks])
        </nav>
    </aside>

    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/40 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false" style="display: none;"></div>

    <aside x-show="sidebarOpen" x-transition class="fixed inset-y-0 left-0 z-50 w-64 border-r border-slate-200 bg-white shadow-2xl dark:border-slate-800 dark:bg-slate-900 lg:hidden" style="display: none;">
        <div class="flex h-16 items-center justify-between border-b border-slate-200 px-5 dark:border-slate-800">
            <x-brand-logo icon-class="h-8 w-8" text-class="text-xl" />
            <button type="button" @click="sidebarOpen = false" class="flex h-10 w-10 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-blue-600 dark:text-slate-300 dark:hover:bg-slate-800">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <nav class="space-y-1 px-4 py-5">
            @include('layouts.partials.admin-nav-links', ['links' => $adminLinks])
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
            <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                <button type="button" @click="sidebarOpen = true" class="flex h-10 w-10 items-center justify-center rounded-full text-slate-600 transition hover:bg-slate-100 hover:text-blue-600 dark:text-slate-300 dark:hover:bg-slate-800 lg:hidden">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div class="hidden min-w-0 flex-1 sm:block">
                    <div class="relative max-w-sm">
                        <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-4.35-4.35m1.35-5.65a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                        </svg>
                        <input type="search" placeholder="Cari invoice atau produk..." class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2.5 pl-11 pr-4 text-sm font-semibold text-slate-900 outline-none transition focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 dark:border-slate-800 dark:bg-slate-950 dark:text-white">
                    </div>
                </div>

                <div class="ml-auto flex items-center gap-3">
                    <button id="admin-theme-toggle" type="button" class="flex h-10 w-10 items-center justify-center rounded-full text-slate-600 transition-all duration-300 hover:bg-slate-100 hover:text-blue-600 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-blue-400" aria-label="Ganti tema">
                        <svg id="admin-theme-toggle-dark-icon" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 12.79A8.5 8.5 0 1111.21 3 6.5 6.5 0 0021 12.79Z"/>
                        </svg>
                        <svg id="admin-theme-toggle-light-icon" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4V2m0 20v-2m8-8h2M2 12h2m14.95-6.95 1.41-1.41M3.64 20.36l1.41-1.41m0-13.9L3.64 3.64m16.72 16.72-1.41-1.41"/>
                            <circle cx="12" cy="12" r="4" stroke-width="2.2"/>
                        </svg>
                    </button>

                    <a href="{{ route('home') }}" class="hidden rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-black text-slate-600 transition hover:border-blue-600 hover:text-blue-600 dark:border-slate-800 dark:bg-slate-950 dark:text-slate-300 sm:inline-flex">
                        Lihat Store
                    </a>
                    <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 dark:border-slate-800 dark:bg-slate-950">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 text-xs font-black text-white">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden leading-tight sm:block">
                            <p class="text-xs font-black text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>
</div>
<script>
    (function () {
        var themeToggle = document.getElementById('admin-theme-toggle');
        var moonIcon = document.getElementById('admin-theme-toggle-dark-icon');
        var sunIcon = document.getElementById('admin-theme-toggle-light-icon');

        if (!themeToggle || !moonIcon || !sunIcon) {
            return;
        }

        function isDarkMode() {
            return document.documentElement.classList.contains('dark');
        }

        function syncThemeIcon() {
            moonIcon.classList.toggle('hidden', isDarkMode());
            sunIcon.classList.toggle('hidden', !isDarkMode());
        }

        syncThemeIcon();

        themeToggle.addEventListener('click', function () {
            var nextTheme = isDarkMode() ? 'light' : 'dark';

            document.documentElement.classList.toggle('dark', nextTheme === 'dark');
            localStorage.setItem('color-theme', nextTheme);
            syncThemeIcon();
        });
    })();
</script>
</body>
</html>
