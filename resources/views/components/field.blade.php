@props(['name', 'label', 'hint' => null, 'optional' => false])

@php($errorKey = str_replace(['[', ']'], ['.', ''], $name))

<div {{ $attributes }}>
    <label for="{{ $name }}" class="label">
        {{ $label }}
        @if ($optional)
            <span class="font-normal text-zinc-400">· optional</span>
        @endif
    </label>
    {{ $slot }}
    @error($errorKey)
        <p class="field-error" id="{{ $name }}-error">{{ $message }}</p>
    @else
        @if ($hint)
            <p class="hint">{{ $hint }}</p>
        @endif
    @enderror
</div>
