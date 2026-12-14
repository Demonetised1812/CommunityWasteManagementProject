@props(['icon' => 'info', 'title', 'description' => null])

<div {{ $attributes->class('flex flex-col items-center px-6 py-12 text-center') }}>
    <span class="icon-tile mb-4 size-12 bg-zinc-100 text-zinc-400"><x-icon :name="$icon" class="size-6" /></span>
    <p class="text-sm font-semibold text-zinc-900">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-zinc-500">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
