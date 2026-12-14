@if (config('wastewise.demo_mode'))
    <span {{ $attributes->class('kbd-pill') }} title="Figures are labelled demo data and sample reward rates">
        <span class="relative flex size-1.5"><span class="absolute inline-flex size-full animate-ping rounded-full bg-amber-400 opacity-70"></span><span class="relative inline-flex size-1.5 rounded-full bg-amber-500"></span></span>
        Demo data
    </span>
@endif
