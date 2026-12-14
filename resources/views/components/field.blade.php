{{--
    Label + input + validation error (or hint) for one form field.
    Usage: <x-field name="email" label="Email"><input id="email" name="email" class="input"></x-field>
--}}
@props(['name', 'label', 'hint' => null, 'optional' => false])

<div {{ $attributes }}>
    <label for="{{ $name }}" class="label">
        {{ $label }}
        @if ($optional)
            <span class="font-normal text-neutral-400">{{ __('(optional)') }}</span>
        @endif
    </label>
    {{ $slot }}
    @error($name)
        <p class="field-error">{{ $message }}</p>
    @else
        @if ($hint)
            <p class="hint">{{ $hint }}</p>
        @endif
    @enderror
</div>
