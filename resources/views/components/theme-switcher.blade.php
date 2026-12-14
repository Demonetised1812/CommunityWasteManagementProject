{{-- System / Light / Dark switch. Behaviour: "Theme" in resources/js/app.js. --}}
<div data-theme-switcher role="radiogroup" aria-label="{{ __('Colour theme') }}" {{ $attributes->class('inline-flex rounded-full border border-neutral-200 bg-surface p-0.5') }}>
    @foreach (['system' => 'monitor', 'light' => 'sun', 'dark' => 'moon'] as $theme => $icon)
        <button type="button" role="radio" data-theme-option="{{ $theme }}" title="{{ __(ucfirst($theme).' theme') }}" aria-label="{{ __(ucfirst($theme).' theme') }}"
            class="grid size-7 place-items-center rounded-full text-neutral-500 hover:text-neutral-900 aria-checked:bg-neutral-100 aria-checked:text-neutral-900">
            <x-icon :name="$icon" class="size-4" />
        </button>
    @endforeach
</div>
