{{-- Shown when a list has nothing in it. The slot holds an optional call to action. --}}
@props(['icon' => 'info', 'title', 'description' => null])

<div {{ $attributes->class('flex flex-col items-center px-6 py-12 text-center') }}>
    <span class="icon-box mb-4 bg-neutral-100 text-neutral-500"><x-icon :name="$icon" /></span>
    <p class="font-medium text-neutral-900">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-neutral-500">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
