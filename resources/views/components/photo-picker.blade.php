{{--
    Camera-first photo input with previews (see "Photo picker" in resources/js/app.js).
    Set :consent="true" to ask residents to confirm photos contain no personal details.
--}}
@props(['label' => 'Add photos', 'consent' => false])

@php($max = config('wastewise.uploads.max_photos'))

<div data-photo-picker data-max="{{ $max }}" {{ $attributes->class('group/picker') }}>
    <div class="grid grid-cols-3 gap-2">
        {{-- Full-width button until a photo is added, then a square tile next to the previews --}}
        <label class="col-span-3 flex h-32 cursor-pointer group-has-[[data-photo-preview]>*]/picker:col-span-1 group-has-[[data-photo-preview]>*]/picker:aspect-square group-has-[[data-photo-preview]>*]/picker:h-auto flex-col items-center justify-center gap-1.5 rounded-xl border border-dashed border-neutral-300 bg-neutral-50 text-center text-sm font-medium text-neutral-700 transition-colors hover:border-forest-900 hover:bg-lime-50">
            <x-icon name="camera" class="size-6 text-forest-900" />
            {{ $label }}
            <input type="file" name="photos[]" accept="image/*" multiple class="sr-only">
        </label>
        <div data-photo-preview class="contents"></div>
    </div>
    <p class="hint">Up to {{ $max }} photos. They're only visible to you and community staff.</p>
    @error('photos')<p class="field-error">{{ $message }}</p>@enderror
    @error('photos.*')<p class="field-error">{{ $message }}</p>@enderror

    @if ($consent)
        <label data-photo-consent @if (! $errors->has('photo_consent')) hidden @endif class="mt-4 flex items-start gap-3 rounded-xl bg-amber-50 p-3.5 text-sm text-amber-950">
            <input type="checkbox" name="photo_consent" value="1" class="checkbox mt-0.5" @checked(old('photo_consent'))>
            <span>My photos don't show anyone's face, car plate or other personal details.</span>
        </label>
        @error('photo_consent')<p class="field-error">{{ $message }}</p>@enderror
    @endif
</div>
