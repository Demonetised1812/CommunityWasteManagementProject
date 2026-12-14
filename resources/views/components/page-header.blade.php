@props(['title', 'description' => null, 'back' => null, 'eyebrow' => null])

<header {{ $attributes->class('mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between lg:mb-8') }}>
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="mb-3 inline-flex items-center gap-1.5 text-sm font-medium text-zinc-500 transition hover:text-zinc-900">
                <x-icon name="arrow-left" class="size-4" /> Back
            </a>
        @endif
        @if ($eyebrow)
            <p class="mb-1.5 text-xs font-semibold tracking-wider text-brand-700 uppercase">{{ $eyebrow }}</p>
        @endif
        <h1 class="text-2xl font-semibold tracking-tight text-zinc-900 sm:text-[1.75rem]">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1.5 max-w-2xl text-sm text-zinc-500 sm:text-[0.95rem]">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</header>
