@foreach($links as $link)
    <a href="{{ $link['href'] }}" class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-bold transition-all duration-300 {{ $link['active'] ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-600 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-blue-400' }} {{ ($link['disabled'] ?? false) ? 'cursor-not-allowed opacity-50' : '' }}">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ $link['active'] ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500 group-hover:text-blue-600 dark:bg-slate-950 dark:text-slate-400' }}">
            @if($link['icon'] === 'dashboard')
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 13h7V4H4v9Zm9 7h7V4h-7v16ZM4 20h7v-5H4v5Z"/></svg>
            @elseif($link['icon'] === 'orders')
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 7h10M7 12h10M7 17h6M5 3h14a1 1 0 0 1 1 1v16l-3-2-3 2-3-2-3 2-3-2-3 2V4a1 1 0 0 1 1-1Z"/></svg>
            @elseif($link['icon'] === 'products')
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 7.5 12 3l8 4.5-8 4.5-8-4.5Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 12.5 12 17l8-4.5M4 17.5 12 22l8-4.5"/></svg>
            @elseif($link['icon'] === 'customers')
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 11a4 4 0 1 0-8 0M4 21a8 8 0 0 1 16 0M18 8a3 3 0 0 1 2.83 4"/></svg>
            @else
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 19V5m5 14V9m5 10V3m5 16v-7"/></svg>
            @endif
        </span>
        <span>{{ $link['label'] }}</span>
    </a>
@endforeach
