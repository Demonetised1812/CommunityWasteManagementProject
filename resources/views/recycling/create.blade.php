@php($currency = config('wastewise.currency'))

<x-app-layout title="Log drop-off">
    <x-page-header title="Log a recycling drop-off" description="Record what you brought to the collection point. A verifier will weigh it and confirm your reward." :back="route('recycling.index')" />

    <form method="POST" action="{{ route('recycling.store') }}" enctype="multipart/form-data" data-reward-estimate data-currency="{{ $currency }}" class="grid gap-6 lg:grid-cols-[1fr_20rem]">
        @csrf

        <div class="card divide-y divide-zinc-100">
            <fieldset class="card-body">
                <legend class="label">Material</legend>
                <div class="mt-1 grid gap-2 sm:grid-cols-2">
                    @foreach (config('wastewise.materials') as $value => $material)
                        <label class="choice justify-between">
                            <span class="flex items-center gap-2.5">
                                <input type="radio" name="material_type" value="{{ $value }}" data-rate="{{ $material['rate'] }}" @checked(old('material_type', 'paper') === $value) required>
                                {{ $material['label'] }}
                            </span>
                            <span class="text-xs font-normal text-zinc-400">{{ $currency }} {{ number_format($material['rate'], 2) }}/kg</span>
                        </label>
                    @endforeach
                </div>
                @error('material_type')<p class="field-error">{{ $message }}</p>@enderror
                <p class="hint">Not sure? <a href="{{ route('recycling.guide') }}" class="link">Ask “Can I recycle this?”</a></p>
            </fieldset>

            <div class="card-body">
                <x-field name="weight_kg" label="Approximate weight" hint="Your best estimate — the verifier records the exact weight.">
                    <div class="relative max-w-xs">
                        <input id="weight_kg" name="weight_kg" type="number" step="0.1" min="0.1" max="200" inputmode="decimal" value="{{ old('weight_kg') }}" required data-weight placeholder="0.0" class="input pr-12 text-lg font-semibold" @error('weight_kg') aria-invalid="true" @enderror>
                        <span class="pointer-events-none absolute top-1/2 right-3.5 -translate-y-1/2 text-sm text-zinc-400">kg</span>
                    </div>
                </x-field>
            </div>

            <div class="card-body" data-photo-picker>
                <div class="flex items-center justify-between">
                    <span class="label mb-0">Photo of your recyclables <span class="font-normal text-zinc-400">· optional</span></span>
                    <span class="text-xs text-zinc-500" data-photo-count>Up to {{ config('wastewise.uploads.max_photos') }} photos</span>
                </div>
                <label class="mt-2 flex cursor-pointer items-center gap-3 rounded-xl border-2 border-dashed border-zinc-200 bg-zinc-50/60 px-4 py-4 transition hover:border-brand-300">
                    <span class="icon-tile bg-white text-zinc-500 shadow-card"><x-icon name="camera" /></span>
                    <span class="text-sm text-zinc-600">Helps the verifier match your drop-off. Keep faces out of frame.</span>
                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" capture="environment" multiple class="sr-only" data-max="{{ config('wastewise.uploads.max_photos') }}">
                </label>
                <div class="mt-3 grid grid-cols-4 gap-2 empty:hidden" data-photo-preview></div>
                @error('photos.*')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <aside class="flex flex-col gap-4 lg:sticky lg:top-10 lg:self-start">
            <div class="card p-5">
                <p class="text-sm text-zinc-500">Estimated reward</p>
                <p class="mt-1 text-3xl font-semibold tracking-tight text-zinc-900 tabular-nums" data-reward-output>{{ $currency }} 0.00</p>
                <p class="mt-2 text-xs text-zinc-500">Final amount is based on the verified weight. Sample rates shown for the demo.</p>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-full">Log drop-off <x-icon name="arrow-right" /></button>
        </aside>
    </form>
</x-app-layout>
