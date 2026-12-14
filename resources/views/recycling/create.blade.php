{{--
    Log a recycling drop-off. The reward shown is an estimate; the real one is
    calculated from the weight management measures.
--}}
@php($currency = config('wastewise.currency'))

<x-app-layout :title="__('Log recycling')" focus>
    <x-page-header :title="__('Log recycling')" :description="__('Bring it to the collection point. Management weighs it and confirms your reward.')" :back="route('recycling.index')" />

    <form method="POST" action="{{ route('recycling.store') }}" enctype="multipart/form-data" data-reward-estimate data-currency="{{ $currency }}" class="max-w-2xl space-y-8">
        @csrf

        <section>
            <h2 class="label" id="material-label">{{ __('1. What are you recycling?') }}</h2>
            <div class="grid gap-2 sm:grid-cols-2" role="radiogroup" aria-labelledby="material-label">
                @foreach (config('wastewise.materials') as $value => $material)
                    <label class="choice justify-between">
                        <input type="radio" name="material_type" value="{{ $value }}" data-rate="{{ $material['rate'] }}" required @checked(old('material_type', 'plastic') === $value)>
                        <span>{{ __($material['label']) }}</span>
                        <span class="text-[13px] font-normal text-neutral-500">{{ $currency }} {{ number_format($material['rate'], 2) }}/kg</span>
                    </label>
                @endforeach
            </div>
            @error('material_type')<p class="field-error">{{ $message }}</p>@enderror
        </section>

        <section>
            <label for="weight_kg" class="label">{{ __('2. About how heavy is it?') }}</label>
            <div data-stepper class="flex items-center gap-2">
                <button type="button" data-step="-0.5" class="btn btn-outline size-12 shrink-0 px-0" aria-label="{{ __('Less') }}"><x-icon name="minus" /></button>
                <div class="relative flex-1">
                    <input id="weight_kg" name="weight_kg" type="number" step="0.1" min="0.1" max="200" inputmode="decimal" required data-weight value="{{ old('weight_kg', '1.0') }}" class="input h-12 text-center text-lg font-semibold tabular-nums" @error('weight_kg') aria-invalid="true" @enderror>
                    <span class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2 text-neutral-400">kg</span>
                </div>
                <button type="button" data-step="0.5" class="btn btn-outline size-12 shrink-0 px-0" aria-label="{{ __('More') }}"><x-icon name="plus" /></button>
            </div>
            @error('weight_kg')<p class="field-error">{{ $message }}</p>@else<p class="hint">{{ __('A rough guess is fine. It gets weighed properly at the collection point.') }}</p>@enderror
        </section>

        <section>
            <h2 class="label">{{ __('3. Add a photo') }} <span class="font-normal text-neutral-400">{{ __('(optional)') }}</span></h2>
            <x-photo-picker />
        </section>

        <div class="flex items-center justify-between rounded-2xl bg-lime-100 p-4">
            <span class="text-sm text-brand">{{ __('Estimated reward') }}</span>
            <span class="text-xl font-semibold text-brand tabular-nums" data-reward-output>{{ $currency }} 0.00</span>
        </div>

        <div class="pb-safe fixed inset-x-0 bottom-0 z-20 border-t border-neutral-200 bg-surface p-3 lg:static lg:border-0 lg:bg-transparent lg:p-0">
            <button type="submit" class="btn btn-primary btn-block lg:w-auto lg:px-8">{{ __('Log drop-off') }}</button>
        </div>
    </form>
</x-app-layout>
