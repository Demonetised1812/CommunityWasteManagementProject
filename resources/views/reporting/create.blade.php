<x-app-layout title="New report">
    <x-page-header title="Report a waste problem" description="Tell the cleaning crew what's wrong and where. You'll be able to follow the status from start to finish." :back="route('report.index')" />

    <form method="POST" action="{{ route('report.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_20rem]">
        @csrf

        <div class="card divide-y divide-zinc-100">
            <fieldset class="card-body">
                <legend class="label">What's the problem?</legend>
                <div class="mt-1 grid grid-cols-2 gap-2 sm:grid-cols-3">
                    @foreach (config('wastewise.report_categories') as $value => $label)
                        <label class="choice">
                            <input type="radio" name="category" value="{{ $value }}" @checked(old('category', 'overflowing_bin') === $value) required>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                @error('category')<p class="field-error">{{ $message }}</p>@enderror
            </fieldset>

            <div class="card-body grid gap-5 sm:grid-cols-[10rem_1fr]">
                <x-field name="block_number" label="Block">
                    <select id="block_number" name="block_number" required class="input" @error('block_number') aria-invalid="true" @enderror>
                        @foreach (config('wastewise.blocks') as $block)
                            <option value="{{ $block }}" @selected(old('block_number', $defaultBlock) == $block)>Block {{ $block }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="location_detail" label="Where exactly?" optional hint="A landmark helps the crew find it quickly.">
                    <input id="location_detail" name="location_detail" type="text" value="{{ old('location_detail') }}" maxlength="120" placeholder="e.g. Bin centre beside the playground" class="input" @error('location_detail') aria-invalid="true" @enderror>
                </x-field>
            </div>

            <div class="card-body">
                <x-field name="description" label="Describe it" hint="What do you see, and how long has it been there?">
                    <textarea id="description" name="description" rows="4" minlength="10" maxlength="1000" required placeholder="The communal bins are overflowing and rubbish is spilling onto the walkway…" class="input resize-y" @error('description') aria-invalid="true" @enderror>{{ old('description') }}</textarea>
                </x-field>
            </div>

            <div class="card-body" data-photo-picker>
                <div class="flex items-center justify-between">
                    <span class="label mb-0">Photos <span class="font-normal text-zinc-400">· optional</span></span>
                    <span class="text-xs text-zinc-500" data-photo-count>Up to {{ config('wastewise.uploads.max_photos') }} photos</span>
                </div>
                <label class="mt-2 flex cursor-pointer flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-zinc-200 bg-zinc-50/60 px-4 py-8 text-center transition hover:border-brand-300 hover:bg-brand-50/40">
                    <span class="icon-tile size-11 bg-white text-zinc-500 shadow-card"><x-icon name="camera" class="size-5" /></span>
                    <span class="text-sm font-medium text-zinc-800">Take or choose photos</span>
                    <span class="text-xs text-zinc-500">JPG, PNG or WebP · max 5 MB each</span>
                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" capture="environment" multiple class="sr-only" data-max="{{ config('wastewise.uploads.max_photos') }}">
                </label>
                <div class="mt-3 grid grid-cols-4 gap-2 empty:hidden" data-photo-preview></div>
                @error('photos')<p class="field-error">{{ $message }}</p>@enderror
                @error('photos.*')<p class="field-error">{{ $message }}</p>@enderror

                <label class="mt-4 flex items-start gap-2.5 rounded-xl bg-amber-50 p-3 text-sm text-amber-900" data-photo-consent @if (! $errors->has('photo_consent')) hidden @endif>
                    <input type="checkbox" name="photo_consent" value="1" class="checkbox mt-0.5" @checked(old('photo_consent'))>
                    <span>My photos don't show anyone's face, car plates or other personal information.</span>
                </label>
                @error('photo_consent')<p class="field-error">{{ $message }}</p>@enderror
            </div>
        </div>

        <aside class="flex flex-col gap-4 lg:sticky lg:top-10 lg:self-start">
            <div class="card p-5">
                <h2 class="card-title">What happens next</h2>
                <ol class="mt-4 space-y-4 text-sm">
                    @foreach ([['1', 'You get a reference number', 'and a page to follow progress.'], ['2', 'The cleaning crew picks it up', 'and marks it “In progress”.'], ['3', 'It\'s resolved', 'with a note from the crew.']] as [$n, $title, $text])
                        <li class="flex gap-3">
                            <span class="grid size-6 shrink-0 place-items-center rounded-full bg-brand-50 text-xs font-semibold text-brand-700">{{ $n }}</span>
                            <span><span class="font-medium text-zinc-900">{{ $title }}</span> <span class="text-zinc-500">{{ $text }}</span></span>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="flex gap-2.5 rounded-xl border border-zinc-200 bg-white p-4 text-xs text-zinc-600">
                <x-icon name="eye-off" class="size-4 text-zinc-400" />
                Photos are private: only you and community staff can see them.
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-full">Submit report <x-icon name="arrow-right" /></button>
        </aside>
    </form>
</x-app-layout>
