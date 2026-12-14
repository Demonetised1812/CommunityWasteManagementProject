{{-- Initials in a circle. --}}
@props(['user', 'size' => 'size-9'])

<span {{ $attributes->class([$size, 'grid shrink-0 place-items-center rounded-full bg-lime-300 text-xs font-semibold text-forest-900']) }} aria-hidden="true">{{ $user->initials }}</span>
