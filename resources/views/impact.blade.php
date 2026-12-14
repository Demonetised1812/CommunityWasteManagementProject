{{--
    Public impact board. Everything here is anonymous: totals and rates only,
    never names or house numbers.
--}}
@php($currency = config('wastewise.currency'))

<x-public-layout :title="__('Community impact')">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:py-16">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-neutral-900 sm:text-4xl">{{ __('Community impact') }}</h1>
                @if (config('wastewise.demo_mode'))
                    <p class="mt-3 inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-900">{{ __('Demo / pilot data') }}</p>
                @endif
                <p class="mt-2 text-neutral-500">
                    {{ config('wastewise.community') }} ·
                    @if ($impact['from'])
                        {{ __(':from to :to', ['from' => $impact['from']->translatedFormat('j M Y'), 'to' => $impact['to']->translatedFormat('j M Y')]) }}
                    @else
                        {{ __('No activity yet') }}
                    @endif
                </p>
            </div>

            <form method="GET" class="flex flex-wrap items-end gap-2">
                <label class="text-sm">
                    <span class="mb-1 block text-neutral-500">{{ __('From') }}</span>
                    <input type="date" name="from" value="{{ request('from') }}" class="input h-10 sm:h-10">
                </label>
                <label class="text-sm">
                    <span class="mb-1 block text-neutral-500">{{ __('To') }}</span>
                    <input type="date" name="to" value="{{ request('to') }}" class="input h-10 sm:h-10">
                </label>
                <button class="btn btn-outline">{{ __('Apply') }}</button>
                @if (request('from') || request('to'))
                    <a href="{{ route('impact') }}" class="btn btn-ghost">{{ __('Reset') }}</a>
                @endif
            </form>
        </div>
        @error('to')<p class="field-error">{{ $message }}</p>@enderror

        <div class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-2xl bg-forest-900 p-5 text-white">
                <p class="text-sm text-forest-200">{{ __('Recycled and verified') }}</p>
                <p class="mt-2 text-[32px] leading-none font-semibold tracking-tight tabular-nums">{{ number_format($impact['verified_kg'], 1) }}<span class="ml-1 text-base text-forest-300">kg</span></p>
                <p class="mt-2 text-[13px] text-forest-200">{{ __(':count drop-offs', ['count' => $impact['verified_dropoffs']]) }} · {{ __(':kg kg awaiting check', ['kg' => number_format($impact['pending_kg'], 1)]) }}</p>
            </div>
            <x-stat :label="__('Households taking part')" :value="$impact['participation_rate'].'%'" :note="__(':count of :total registered households', ['count' => $impact['participating_households'], 'total' => $impact['registered_households']])" />
            <x-stat :label="__('Reports resolved')" :value="$impact['resolution_rate'].'%'" :note="__(':count of :total · :open still open', ['count' => $impact['reports_resolved'], 'total' => $impact['reports_submitted'], 'open' => $impact['reports_open']])" />
            <x-stat :label="__('Average time to clear')" :value="$impact['average_resolution_hours'] ?? __('n/a')" :unit="$impact['average_resolution_hours'] !== null ? __('hours') : null" :note="__('From report to resolved')" />
        </div>

        <div class="mt-3 grid gap-3 lg:grid-cols-[1.6fr_1fr]">
            <section class="card p-5 sm:p-6">
                <h2 class="card-title">{{ __('Verified recycling by material') }}</h2>
                @if ($impact['materials']->isEmpty())
                    <x-empty-state icon="recycle" :title="__('No verified recycling yet')" />
                @else
                    <div class="mt-5 space-y-4">
                        @foreach ($impact['materials'] as $row)
                            <div>
                                <div class="mb-1.5 flex justify-between text-sm">
                                    <span class="text-neutral-700">{{ __($row['label']) }}</span>
                                    <span class="font-medium tabular-nums">{{ number_format($row['kg'], 1) }} kg <span class="font-normal text-neutral-400">· {{ $row['share'] }}%</span></span>
                                </div>
                                <div class="bar"><span style="width: {{ $row['share'] }}%"></span></div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="card flex flex-col p-5 sm:p-6">
                <h2 class="card-title">{{ __('Rewards proposed') }}</h2>
                <p class="mt-3 text-[32px] leading-none font-semibold tracking-tight text-neutral-900 tabular-nums">{{ $currency }} {{ number_format($impact['proposed_rewards'], 2) }}</p>
                <p class="mt-3 text-sm text-neutral-500">{{ __('Calculated from verified weights only, at the sample rates agreed with the recycling partner. Paid out by community management.') }}</p>
                <p class="mt-auto flex items-center gap-2 pt-6 text-[13px] text-neutral-500"><x-icon name="lock" class="size-4" /> {{ __('Anonymous figures. No names or addresses are shown.') }}</p>
            </section>
        </div>
    </div>
</x-public-layout>
