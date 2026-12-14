{{--
    "Which bin does this go in?" Residents describe an item in their own words;
    RecyclingGuideMatcher finds it in the guide list (with AI when configured).
--}}
<x-app-layout :title="__('Recycling guide')">
    <x-page-header :title="__('Which bin?')" :description="__('Describe what you\'re holding and we\'ll tell you where it goes.')" />

    <form method="GET" action="{{ route('recycling.guide') }}" class="relative max-w-2xl">
        <x-icon name="search" class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-neutral-400" />
        <input type="search" name="q" value="{{ $query }}" placeholder="{{ __('e.g. greasy pizza box') }}" maxlength="120" aria-label="{{ __('Describe the item') }}" autofocus class="input h-14 rounded-2xl pr-24 pl-12 text-base sm:h-14">
        <button class="btn btn-primary btn-sm absolute top-1/2 right-2 h-10 -translate-y-1/2">{{ __('Check') }}</button>
    </form>

    @if (! $query)
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach (['Drink can', 'Pizza box', 'Old phone', 'Cooking oil', 'Plastic bag'] as $example)
                <a href="{{ route('recycling.guide', ['q' => __($example)]) }}" class="filter">{{ __($example) }}</a>
            @endforeach
        </div>
    @endif

    {{-- Result --}}
    @if ($result)
        <div class="mt-6 max-w-2xl">
            @if ($result->isMatched())
                @php($item = $result->item)
                <div @class(['rounded-3xl p-6', 'bg-lime-200' => $item->accepted, 'bg-red-50' => ! $item->accepted])>
                    <p @class(['text-sm font-medium', 'text-brand' => $item->accepted, 'text-red-800' => ! $item->accepted])>
                        {{ $item->accepted ? __('Yes, recycle it') : __('Not recyclable here') }}
                    </p>
                    <h2 class="mt-1 text-2xl font-semibold tracking-tight text-neutral-900">{{ __($item->name) }}</h2>
                    <dl class="mt-4 grid gap-3 sm:grid-cols-2">
                        <div class="rounded-2xl bg-surface/70 p-4">
                            <dt class="text-[13px] text-neutral-500">{{ __('Where it goes') }}</dt>
                            <dd class="mt-0.5 font-medium text-neutral-900">{{ __($item->bin) }}</dd>
                        </div>
                        <div class="rounded-2xl bg-surface/70 p-4">
                            <dt class="text-[13px] text-neutral-500">{{ __('Material') }}</dt>
                            <dd class="mt-0.5 font-medium text-neutral-900">{{ $item->material_label }}</dd>
                        </div>
                    </dl>
                    @if ($item->preparation)
                        <p class="mt-4 text-neutral-800"><span class="font-medium">{{ __('Before you drop it off:') }}</span> {{ __($item->preparation) }}</p>
                    @endif
                </div>
            @elseif ($result->isAmbiguous())
                <div class="card p-5">
                    <p class="font-medium text-neutral-900">{{ __('Did you mean one of these?') }}</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($result->candidates as $candidate)
                            <a href="{{ route('recycling.guide', ['q' => $candidate->name]) }}" class="filter">{{ __($candidate->name) }}</a>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="card p-5">
                    <p class="font-medium text-neutral-900">{{ __('No clear match for ":query"', ['query' => $query]) }}</p>
                    <p class="mt-1 text-sm text-neutral-500">{{ __('Try a simpler word or browse the list below. If you\'re still unsure, check with the recycling contact at the collection point.') }}</p>
                </div>
            @endif
            <p class="mt-2 text-xs text-neutral-400">
                @if ($result->aiUnavailable)
                    {{ __('The AI service is unavailable right now, so this was matched by keyword.') }}
                @else
                    {{ $result->usedAi ? __('Matched with AI against the community guide.') : __('Matched by keyword against the community guide.') }}
                @endif
            </p>
        </div>
    @endif

    {{-- Browsable list --}}
    <section class="mt-10">
        <h2 class="section-title mb-3">{{ __('Browse the full list') }}</h2>
        <div class="space-y-2">
            @foreach ($items as $material => $group)
                <details class="card group overflow-hidden" @if ($loop->first && ! $query) open @endif>
                    <summary class="flex items-center justify-between px-5 py-4">
                        <span class="font-medium text-neutral-900">{{ $material }} <span class="ml-1 text-sm font-normal text-neutral-400">{{ $group->count() }}</span></span>
                        <x-icon name="chevron-down" class="size-4 text-neutral-400 transition-transform group-open:rotate-180" />
                    </summary>
                    <ul class="divide-y divide-neutral-100 border-t border-neutral-100">
                        @foreach ($group as $item)
                            <li class="flex items-start gap-3 px-5 py-3.5">
                                <span @class(['mt-0.5 grid size-5 shrink-0 place-items-center rounded-full', 'bg-lime-300 text-brand' => $item->accepted, 'bg-red-100 text-red-700' => ! $item->accepted])>
                                    <x-icon :name="$item->accepted ? 'check' : 'x'" class="size-3" />
                                </span>
                                <div class="min-w-0">
                                    <p class="font-medium text-neutral-900">{{ __($item->name) }}</p>
                                    <p class="text-[13px] text-neutral-500">{{ __($item->bin) }}@if ($item->preparation) · {{ __($item->preparation) }}@endif</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        </div>
    </section>
</x-app-layout>
