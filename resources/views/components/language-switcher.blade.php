{{-- English / Bahasa Melayu switch. Saves the choice in a cookie (LocaleController). --}}
<form method="POST" action="{{ route('locale') }}" role="radiogroup" aria-label="{{ __('Language') }}" {{ $attributes->class('inline-flex rounded-full border border-neutral-200 bg-surface p-0.5') }}>
    @csrf
    @foreach (['en' => 'EN', 'ms' => 'BM'] as $code => $short)
        <button name="locale" value="{{ $code }}" role="radio" aria-checked="{{ app()->getLocale() === $code ? 'true' : 'false' }}"
            title="{{ config('wastewise.locales')[$code] }}" lang="{{ $code }}"
            class="h-7 rounded-full px-2 text-xs font-semibold text-neutral-500 hover:text-neutral-900 aria-checked:bg-neutral-100 aria-checked:text-neutral-900">
            <span aria-hidden="true">{{ $short }}</span><span class="sr-only">{{ config('wastewise.locales')[$code] }}</span>
        </button>
    @endforeach
</form>
