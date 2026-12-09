@props(['name'])

<svg {{ $attributes->class(['icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('sun')
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v3m0 14v3M2 12h3m14 0h3M4.9 4.9 7 7m10 10 2.1 2.1m0-14.2L17 7M7 17l-2.1 2.1"/>
            @break
        @case('overview')
            <rect x="3" y="3" width="7" height="7" rx="1.4"/><rect x="14" y="3" width="7" height="7" rx="1.4"/>
            <rect x="3" y="14" width="7" height="7" rx="1.4"/><rect x="14" y="14" width="7" height="7" rx="1.4"/>
            @break
        @case('recycle')
            <path d="m7.5 7.5 2.8-4.2a2 2 0 0 1 3.4.1L17 9m-4.5-.2L17 9l1.6-4M19 12l2 3.3a2 2 0 0 1-1.7 3H14m3-3.2-3 3.2 3 3.2M10 18.3H4.7A2 2 0 0 1 3 15.2l3.3-5.1m-4 1.2 4-1.2 1.1 4.1"/>
            @break
        @case('reports')
            <rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 8h6m-6 4h6m-6 4h4"/>
            @break
        @case('wallet')
            <path d="M20 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0 0 4h13a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6m17 6h-5a2 2 0 0 0 0 4h5"/>
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
            @break
        @case('check')
            <circle cx="12" cy="12" r="9"/><path d="m8.5 12 2.2 2.2 4.8-4.8"/>
            @break
        @case('layers')
            <path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5"/>
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('arrow')
            <path d="M4 12h15m-6-6 6 6-6 6"/>
            @break
        @case('back')
            <path d="M20 12H5m6-6-6 6 6 6"/>
            @break
        @case('chevron')
            <path d="m9 18 6-6-6-6"/>
            @break
        @case('user')
            <circle cx="12" cy="8" r="3.3"/><path d="M5 20v-1a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v1"/>
            @break
        @case('pin')
            <path d="M19 10c0 4.7-7 10-7 10s-7-5.3-7-10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.2"/>
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18"/>
            @break
    @endswitch
</svg>
