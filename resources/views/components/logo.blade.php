{{--
    The Mentari Waste mark: a rising sun over a recycling arrow.
    Usage: <x-logo /> for mark + name, <x-logo :wordmark="false" /> for the mark only.
--}}
@props(['wordmark' => true, 'href' => null, 'size' => 'size-8'])

<a href="{{ $href ?? (auth()->check() ? route('dashboard') : route('home')) }}" {{ $attributes->class('inline-flex items-center gap-2.5') }} aria-label="{{ config('app.name') }} home">
    <svg class="{{ $size }} shrink-0" viewBox="0 0 64 64" aria-hidden="true">
        <rect width="64" height="64" rx="16" fill="#B9DD6F" />
        <g fill="none" stroke="#13341F" stroke-linecap="round">
            <path stroke-width="4" d="M32 9v5.5M20.5 13.5l3.6 4M43.5 13.5l-3.6 4M12.5 24.5l5 1.6M51.5 24.5l-5 1.6" />
            <path stroke-width="5.6" d="M15.5 33a16.5 16.5 0 0 0 29.6 10" />
        </g>
        <path fill="#13341F" d="M21.5 31a10.5 10.5 0 0 1 21 0zM39.6 38.4l10.6-4.6-.4 11.8z" />
    </svg>
    @if ($wordmark)
        <span class="text-[17px] font-bold tracking-tight whitespace-nowrap text-brand">{{ config('app.name') }}</span>
    @endif
</a>
