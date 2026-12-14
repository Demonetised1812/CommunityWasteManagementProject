@props(['href' => null, 'inverted' => false])

<a href="{{ $href ?? (auth()->check() ? route('dashboard') : route('home')) }}" {{ $attributes->class('flex items-center gap-2.5') }}>
    <span @class([
        'grid size-9 place-items-center rounded-xl shadow-card',
        'bg-brand-600 text-white' => ! $inverted,
        'bg-white text-brand-700' => $inverted,
    ])>
        <x-icon name="logo" class="size-5" />
    </span>
    <span class="flex flex-col leading-tight">
        <strong @class(['text-[0.95rem] font-semibold tracking-tight', 'text-zinc-900' => ! $inverted, 'text-white' => $inverted])>{{ config('app.name') }}</strong>
        <span @class(['text-xs', 'text-zinc-500' => ! $inverted, 'text-brand-100' => $inverted])>{{ config('wastewise.community') }}</span>
    </span>
</a>
