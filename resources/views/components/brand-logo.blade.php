@props([
    'iconClass' => 'h-8 w-8',
    'textClass' => 'text-lg',
    'showText' => true,
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 font-black tracking-tight text-slate-900 dark:text-white']) }}>
    <img
        src="{{ asset('images/techwise-logo.png') }}"
        alt="TechWise"
        class="{{ $iconClass }} shrink-0 object-contain"
    >

    @if($showText)
        <span class="{{ $textClass }} leading-none normal-case">
            <span class="text-slate-900 dark:text-white">Tech</span><span class="text-blue-600 dark:text-blue-500">Wise</span>
        </span>
    @endif
</span>
