{{--
    Page title with optional description, back link and action buttons.
    Actions sit top-right on larger screens and full width under the title on phones.
    Usage: <x-page-header title="Reports" description="..." :back="route('...')"><x-slot:actions>...</x-slot:actions></x-page-header>
--}}
@props(['title', 'description' => null, 'back' => null])

<header {{ $attributes->class('mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between') }}>
    <div class="min-w-0">
        @if ($back)
            <a href="{{ $back }}" class="mb-3 inline-flex items-center gap-1.5 text-sm text-neutral-500 hover:text-neutral-900">
                <x-icon name="arrow-left" class="size-4" /> {{ __('Back') }}
            </a>
        @endif
        <h1 class="text-2xl font-semibold tracking-tight text-neutral-900 sm:text-[28px]">{{ $title }}</h1>
        @if ($description)
            <p class="mt-1 max-w-2xl text-neutral-500">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex gap-2 *:flex-1 sm:*:flex-none">{{ $actions }}</div>
    @endisset
</header>
