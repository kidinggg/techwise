@php
    $cartQuantity = 0;
    $canShowCart = ! request()->routeIs('admin.*');

    if (Auth::check() && $canShowCart && \Illuminate\Support\Facades\Schema::hasColumn('carts', 'user_id') && \Illuminate\Support\Facades\Schema::hasColumn('cart_items', 'quantity')) {
        $cartQuantity = Auth::user()->cart?->items()->sum('quantity') ?? 0;
    }
@endphp

<nav class="fixed top-0 w-full z-50 bg-white/90 dark:bg-slate-950/90 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg dark:text-white shrink-0">
            <x-brand-logo icon-class="w-8 h-8" text-class="text-xl sm:text-lg" />
        </a>

        <div class="hidden md:flex gap-7 text-[13px] font-semibold text-slate-500 dark:text-slate-400">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-blue-600 dark:text-blue-500 font-bold' : 'hover:text-blue-600 transition' }}">Beranda</a>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'text-blue-600 dark:text-blue-500 font-bold' : 'hover:text-blue-600 transition' }}">Produk</a>
            <a href="#" class="hover:text-blue-600 transition">Kategori</a>
            <a href="#" class="hover:text-blue-600 transition">Service</a>
            <a href="#" class="hover:text-blue-600 transition">Tentang</a>
            <a href="#" class="hover:text-blue-600 transition">Kontak</a>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <button id="theme-toggle" type="button" class="flex h-10 w-10 items-center justify-center rounded-full text-slate-600 transition-all duration-300 hover:bg-slate-100 hover:text-blue-600 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-blue-400" aria-label="Ganti tema">
                <svg id="theme-toggle-dark-icon" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 12.79A8.5 8.5 0 1111.21 3 6.5 6.5 0 0021 12.79Z"/>
                </svg>
                <svg id="theme-toggle-light-icon" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4V2m0 20v-2m8-8h2M2 12h2m14.95-6.95 1.41-1.41M3.64 20.36l1.41-1.41m0-13.9L3.64 3.64m16.72 16.72-1.41-1.41"/>
                    <circle cx="12" cy="12" r="4" stroke-width="2.2"/>
                </svg>
            </button>

            <a href="{{ route('notifications.index') }}" class="relative flex h-10 w-10 items-center justify-center rounded-full text-slate-600 transition-all duration-300 hover:bg-slate-100 hover:text-blue-600 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-blue-400" aria-label="Notifikasi">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.17V11a6 6 0 1 0-12 0v3.17a2 2 0 0 1-.6 1.43L4 17h5"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9.5 17a2.5 2.5 0 0 0 5 0"/>
                </svg>
            </a>

            @if($canShowCart)
                <a href="{{ Auth::check() ? route('cart.index') : route('login') }}" class="relative flex h-10 w-10 items-center justify-center rounded-full text-slate-600 transition-all duration-300 hover:bg-slate-100 hover:text-blue-600 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-blue-400" aria-label="Keranjang">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3.5 4h2l1.6 10.5a2 2 0 0 0 2 1.7h7.8a2 2 0 0 0 2-1.6L20 8H7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 20h.01M17 20h.01"/>
                    </svg>
                    @auth
                        @if($cartQuantity > 0)
                            <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-600 px-1.5 text-[10px] font-black leading-none text-white shadow-lg shadow-blue-600/20">
                                {{ $cartQuantity > 99 ? '99+' : $cartQuantity }}
                            </span>
                        @endif
                    @endauth
                </a>
            @endif
            
            @auth
                <div class="relative ml-2" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open" class="flex items-center gap-2 text-sm font-bold text-slate-700 dark:text-slate-200 focus:outline-none hover:opacity-80 transition">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-[11px]">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <span class="hidden sm:block text-xs">{{ explode(' ', Auth::user()->name)[0] }}</span>
                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" x-transition style="display: none;" class="absolute right-0 mt-3 w-48 bg-white dark:bg-slate-900 rounded-xl shadow-xl border border-slate-100 dark:border-slate-800 py-2 z-50">
                        <div class="px-4 py-2 border-b border-slate-100 dark:border-slate-800 mb-2">
                            <p class="text-[10px] uppercase tracking-widest text-slate-500 font-bold mb-1">Masuk sebagai</p>
                            <p class="text-xs font-bold text-slate-800 dark:text-slate-200 truncate">{{ Auth::user()->name }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-blue-600 transition">Profil Saya</a>
                        <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-blue-600 transition">Pesanan Saya</a>
                        @if(in_array(Auth::user()->role, ['superadmin', 'admin']))
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-xs font-semibold text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-blue-600 transition">Admin Panel</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 dark:border-slate-800 mt-1 pt-1">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2.5 text-xs font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/10 transition">Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-[11px] font-bold px-5 py-2.5 bg-blue-600 text-white rounded-lg shadow-lg shadow-blue-600/20 active:scale-95 transition">Masuk</a>
            @endauth
        </div>
    </div>
</nav>

<script>
    (function () {
        var themeToggle = document.getElementById('theme-toggle');
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (!themeToggle || !themeToggleDarkIcon || !themeToggleLightIcon) {
            return;
        }

        function isDarkMode() {
            return document.documentElement.classList.contains('dark');
        }

        function syncThemeIcon() {
            themeToggleDarkIcon.classList.toggle('hidden', isDarkMode());
            themeToggleLightIcon.classList.toggle('hidden', !isDarkMode());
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
