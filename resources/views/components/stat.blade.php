{{-- A single figure with a label, e.g. "Verified recycling · 10.4 kg". --}}
@props(['label', 'value', 'unit' => null, 'note' => null, 'href' => null])

@php($tag = $href ? 'a' : 'div')

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['card block p-5', 'transition-colors hover:border-neutral-300' => $href]) }}>
    <p class="text-sm text-neutral-500">{{ $label }}</p>
    <p class="mt-2 text-[28px] leading-none font-semibold tracking-tight text-neutral-900 tabular-nums">
        {{ $value }}@if ($unit)<span class="ml-1 text-base font-medium text-neutral-400">{{ $unit }}</span>@endif
    </p>
    @if ($note)
        <p class="mt-2 text-[13px] text-neutral-500">{{ $note }}</p>
    @endif
</{{ $tag }}>
