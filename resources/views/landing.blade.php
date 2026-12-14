{{-- Public landing page. Figures come from ImpactSummary, so they are always live. --}}
<x-public-layout>
    {{-- Hero --}}
    <section class="mx-auto grid max-w-6xl items-center gap-12 px-4 pt-12 pb-16 sm:px-6 lg:grid-cols-[1.1fr_1fr] lg:pt-20 lg:pb-24">
        <div>
            <p class="inline-flex items-center gap-2 rounded-full border border-neutral-200 px-3 py-1 text-sm text-neutral-600">
                <x-icon name="pin" class="size-4 text-brand" /> {{ config('wastewise.community') }}
            </p>
            <h1 class="mt-6 text-[42px] leading-[1.08] font-semibold tracking-tight text-neutral-900 sm:text-[56px]">
                See rubbish?<br>
                <span class="rounded-xl bg-lime-400 px-2 box-decoration-clone">{{ __('Snap it.') }}</span> {{ __('We\'ll clear it.') }}
            </h1>
            <p class="mt-6 max-w-lg text-lg text-neutral-600">
                {{ __('Report dumping and overflowing bins in under a minute, follow the clean-up as it happens, and earn rewards for every kilo you recycle.') }}
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('register') }}" class="btn btn-primary btn-block sm:w-auto sm:px-7">{{ __('Register your household') }} <x-icon name="arrow-right" /></a>
                <a href="{{ route('login') }}" class="btn btn-outline btn-block sm:w-auto sm:px-7">{{ __('I already have an account') }}</a>
            </div>
        </div>

        {{-- A small, real-looking preview of a report being resolved --}}
        <div class="relative mx-auto w-full max-w-sm pb-10" aria-hidden="true">
            <div class="rounded-[28px] bg-forest-900 p-3">
                <div class="rounded-[20px] bg-surface p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-neutral-500">WR-0042</span>
                        <span class="badge badge-done">{{ __('Resolved') }}</span>
                    </div>
                    <p class="mt-3 text-lg font-semibold text-neutral-900">{{ __('Overflowing bin') }}</p>
                    <p class="text-sm text-neutral-500">{{ __('Block 3 · beside the playground') }}</p>

                    <ol class="mt-5 space-y-4 border-l border-neutral-200 pl-5 text-sm">
                        <li class="relative">
                            <span class="absolute top-1 -left-[25px] size-2.5 rounded-full bg-neutral-300"></span>
                            <p class="font-medium text-neutral-900">{{ __('Reported by resident') }}</p>
                            <p class="text-neutral-500">{{ __('8:12 am · 2 photos') }}</p>
                        </li>
                        <li class="relative">
                            <span class="absolute top-1 -left-[25px] size-2.5 rounded-full bg-sky-500"></span>
                            <p class="font-medium text-neutral-900">{{ __('Crew on the way') }}</p>
                            <p class="text-neutral-500">{{ __('9:40 am · Aman') }}</p>
                        </li>
                        <li class="relative">
                            <span class="absolute top-1 -left-[25px] size-2.5 rounded-full bg-lime-500"></span>
                            <p class="font-medium text-neutral-900">{{ __('Cleared and bin replaced') }}</p>
                            <p class="text-neutral-500">{{ __('11:05 am') }}</p>
                        </li>
                    </ol>
                </div>
            </div>
            <div class="absolute bottom-0 -left-3 rounded-2xl border border-neutral-200 bg-surface px-4 py-3 sm:-left-10">
                <p class="text-xs text-neutral-500">{{ __('Recycling reward') }}</p>
                <p class="text-lg font-semibold text-brand">+ {{ config('wastewise.currency') }} 1.80</p>
            </div>
        </div>
    </section>

    {{-- Live figures --}}
    <section class="border-y border-neutral-200 bg-canvas">
        <dl class="mx-auto grid max-w-6xl grid-cols-2 gap-px px-4 sm:px-6 lg:grid-cols-4">
            @foreach ([
                [__('Recycled and verified'), number_format($impact['verified_kg'], 1).' kg'],
                [__('Households taking part'), __(':count of :total', ['count' => $impact['participating_households'], 'total' => $impact['registered_households']])],
                [__('Reports resolved'), __(':count of :total', ['count' => $impact['reports_resolved'], 'total' => $impact['reports_submitted']])],
                [__('Average time to clear'), $impact['average_resolution_hours'] !== null ? __(':hours h', ['hours' => $impact['average_resolution_hours']]) : __('n/a')],
            ] as [$label, $value])
                <div class="py-8 lg:px-6 lg:first:pl-0">
                    <dt class="text-sm text-neutral-500">{{ $label }}</dt>
                    <dd class="mt-1 text-2xl font-semibold tracking-tight text-neutral-900 tabular-nums sm:text-3xl">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- How it works --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
        <h2 class="max-w-xl text-3xl font-semibold tracking-tight text-neutral-900 sm:text-4xl">{{ __('Three things, done properly.') }}</h2>
        <div class="mt-10 grid gap-4 md:grid-cols-3">
            @foreach ([
                ['camera', 'Report in a minute', 'Take a photo, pick what it is and which block. Your report goes straight to the cleaning crew, and you can watch its progress.'],
                ['scale', 'Recycle and get rewarded', 'Log your drop-off. Management weighs it at the collection point, and your reward is worked out from the verified weight.'],
                ['search', 'Not sure? Ask the guide', 'Type what you are holding, like "pizza box" or "old phone", and the guide tells you which bin it goes in and how to prepare it.'],
            ] as [$icon, $title, $body])
                <div class="card p-6">
                    <span class="icon-box bg-lime-200 text-brand"><x-icon :name="$icon" /></span>
                    <h3 class="mt-5 text-lg font-semibold text-neutral-900">{{ __($title) }}</h3>
                    <p class="mt-2 text-neutral-600">{{ __($body) }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Call to action --}}
    <section class="px-4 pb-16 sm:px-6 lg:pb-24">
        <div class="mx-auto flex max-w-6xl flex-col items-start gap-6 rounded-3xl bg-forest-900 p-8 sm:p-12 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-3xl font-semibold tracking-tight text-white">{{ __('A cleaner :community starts with one photo.', ['community' => config('wastewise.community')]) }}</h2>
                <p class="mt-2 text-forest-200">{{ __('Free for every household. Your details stay private; public figures are always anonymous.') }}</p>
            </div>
            <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
                <a href="{{ route('register') }}" class="btn btn-lime btn-block sm:w-auto sm:px-7">{{ __('Get started') }}</a>
                <a href="{{ route('impact') }}" class="btn btn-block border border-white/20 text-white hover:bg-surface/10 sm:w-auto sm:px-7">{{ __('See community impact') }}</a>
            </div>
        </div>
    </section>
</x-public-layout>
