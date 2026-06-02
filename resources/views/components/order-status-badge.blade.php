@props(['status'])

@php
    $classes = [
        'pending' => 'bg-amber-50 text-amber-700 dark:bg-amber-900/20 dark:text-amber-300',
        'processing' => 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300',
        'shipped' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300',
        'completed' => 'bg-green-50 text-green-700 dark:bg-green-900/20 dark:text-green-300',
        'cancelled' => 'bg-red-50 text-red-700 dark:bg-red-900/20 dark:text-red-300',
    ];
@endphp

<span class="inline-flex rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-widest {{ $classes[$status] ?? 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">
    {{ $status }}
</span>
