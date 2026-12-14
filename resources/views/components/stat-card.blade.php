@props(['label', 'value', 'unit' => null, 'icon' => null, 'tone' => 'brand', 'caption' => null, 'href' => null])

@php
    $tiles = [
        'brand' => 'bg-brand-50 text-brand-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'sky' => 'bg-sky-50 text-sky-600',
        'violet' => 'bg-violet-50 text-violet-600',
        'zinc' => 'bg-zinc-100 text-zinc-600',
    ];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['card group flex flex-col gap-4 p-5', 'transition hover:border-zinc-300 hover:shadow-pop' => $href]) }}>
    <div class="flex items-center justify-between gap-3">
        <span class="text-sm font-medium text-zinc-500">{{ $label }}</span>
        @if ($icon)
            <span class="icon-tile {{ $tiles[$tone] ?? $tiles['brand'] }}"><x-icon :name="$icon" /></span>
        @endif
    </div>
    <div>
        <div class="flex items-baseline gap-1.5">
            <span class="text-[1.75rem] leading-none font-semibold tracking-tight text-zinc-900 tabular-nums">{{ $value }}</span>
            @if ($unit)
                <span class="text-sm font-medium text-zinc-400">{{ $unit }}</span>
            @endif
        </div>
        @if ($caption)
            <p class="mt-2 text-xs text-zinc-500">{{ $caption }}</p>
        @endif
    </div>
</{{ $tag }}>
