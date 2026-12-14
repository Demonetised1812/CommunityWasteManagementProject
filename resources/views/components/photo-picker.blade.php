{{--
    Photo input with a "Take photo" button (camera) and an "Upload" button (gallery),
    plus previews. Behaviour lives in "Photo picker" in resources/js/app.js.
    Without JavaScript the Upload button still works as a normal file input.
    Set :consent="true" to ask residents to confirm photos contain no personal details.
--}}
@props(['consent' => false])

@php($max = config('wastewise.uploads.max_photos'))

<div data-photo-picker data-max="{{ $max }}" data-label-capture="{{ __('Capture') }}" data-label-cancel="{{ __('Cancel') }}" data-label-remove="{{ __('Remove photo') }}" data-label-photo="{{ __('Photo') }}" {{ $attributes }}>
    <div class="grid grid-cols-2 gap-2">
        <button type="button" data-photo-camera class="btn btn-primary h-14 rounded-2xl">
            <x-icon name="camera" class="size-5!" /> {{ __('Take photo') }}
        </button>
        <label class="btn btn-outline h-14 cursor-pointer rounded-2xl">
            <x-icon name="image" class="size-5!" /> {{ __('Upload') }}
            {{-- The only named input: it holds every photo that will be submitted. --}}
            <input type="file" name="photos[]" accept="image/*" multiple class="sr-only">
        </label>
        {{-- Opens the phone's camera directly. --}}
        <input type="file" accept="image/*" capture="environment" data-photo-capture class="hidden" aria-hidden="true" tabindex="-1">
    </div>

    <div data-photo-preview class="mt-3 grid grid-cols-3 gap-2 empty:hidden"></div>

    <p class="hint">{{ __('Up to :max photos. Only you and community staff can see them.', ['max' => $max]) }}</p>
    @error('photos')<p class="field-error">{{ $message }}</p>@enderror
    @error('photos.*')<p class="field-error">{{ $message }}</p>@enderror

    @if ($consent)
        <label data-photo-consent @if (! $errors->has('photo_consent')) hidden @endif class="mt-4 flex items-start gap-3 rounded-xl bg-amber-50 p-3.5 text-sm text-amber-950">
            <input type="checkbox" name="photo_consent" value="1" class="checkbox mt-0.5" @checked(old('photo_consent'))>
            <span>{{ __('My photos don\'t show anyone\'s face, car plate or other personal details.') }}</span>
        </label>
        @error('photo_consent')<p class="field-error">{{ $message }}</p>@enderror
    @endif
</div>
