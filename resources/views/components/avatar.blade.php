@props(['user', 'size' => 'size-9'])

<span {{ $attributes->class([$size, 'grid shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-400 to-brand-700 text-xs font-semibold text-white ring-2 ring-white']) }} aria-hidden="true">
    {{ $user->initials }}
</span>
