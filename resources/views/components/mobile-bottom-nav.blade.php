@php
    $hiddenOnRoute = request()->routeIs('admin.*');
    $cartQuantity = 0;

    if (Auth::check() && ! $hiddenOnRoute && \Illuminate\Support\Facades\Schema::hasColumn('carts', 'user_id') && \Illuminate\Support\Facades\Schema::hasColumn('cart_items', 'quantity')) {
        $cartQuantity = Auth::user()->cart?->items()->sum('quantity') ?? 0;
    }

    $items = [
        [
            'label' => 'Home',
            'href' => route('home'),
            'active' => request()->routeIs('home'),
            'icon' => 'home',
        ],
        [
            'label' => 'Produk',
            'href' => route('products.index'),
            'active' => request()->routeIs('products.*'),
            'icon' => 'products',
        ],
        [
            'label' => 'Keranjang',
            'href' => Auth::check() ? route('cart.index') : route('login'),
            'active' => request()->routeIs('cart.*'),
            'icon' => 'cart',
            'badge' => $cartQuantity,
        ],
        [
            'label' => 'Akun',
            'href' => Auth::check() ? route('profile.edit') : route('login'),
            'active' => request()->routeIs('profile.*'),
            'icon' => 'account',
        ],
    ];
@endphp

@unless($hiddenOnRoute)
    <nav class="fixed inset-x-0 bottom-0 z-50 w-full border-t border-slate-200 bg-white/95 shadow-[0_-10px_30px_rgba(15,23,42,0.08)] backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/95 md:hidden" style="padding-bottom: env(safe-area-inset-bottom);">
        <div class="mx-auto grid h-16 w-full max-w-md grid-cols-4">
            @foreach($items as $item)
                <a href="{{ $item['href'] }}" class="group relative flex flex-col items-center justify-center gap-1 px-2 text-[11px] font-bold transition-all duration-300 {{ $item['active'] ? 'text-blue-600 dark:text-blue-500' : 'text-slate-500 hover:text-blue-600 dark:text-slate-400 dark:hover:text-blue-400' }}">
                    <span class="relative flex h-6 w-6 items-center justify-center">
                        @if($item['icon'] === 'home')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m3 10.5 9-7 9 7V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5Z"/>
                            </svg>
                        @elseif($item['icon'] === 'products')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 7.5 12 3l8 4.5-8 4.5-8-4.5Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 12.5 12 17l8-4.5M4 17.5 12 22l8-4.5"/>
                            </svg>
                        @elseif($item['icon'] === 'cart')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3.5 4h2l1.6 10.5a2 2 0 0 0 2 1.7h7.8a2 2 0 0 0 2-1.6L20 8H7"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 20h.01M17 20h.01"/>
                            </svg>
                        @else
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4.5 21a7.5 7.5 0 0 1 15 0"/>
                            </svg>
                        @endif

                        @if(($item['badge'] ?? 0) > 0)
                            <span class="absolute -right-2 -top-2 flex h-5 min-w-5 items-center justify-center rounded-full bg-blue-600 px-1 text-[10px] font-black leading-none text-white shadow-lg shadow-blue-600/20">
                                {{ $item['badge'] > 99 ? '99+' : $item['badge'] }}
                            </span>
                        @endif
                    </span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>
@endunless
