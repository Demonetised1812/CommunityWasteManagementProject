@php
    $links = [
        ['route' => 'home', 'active' => 'home', 'icon' => 'overview', 'label' => 'Overview'],
        ['route' => 'recycling.index', 'active' => 'recycling.*', 'icon' => 'recycle', 'label' => 'Recycling'],
        ['route' => 'report.index', 'active' => 'report.*', 'icon' => 'reports', 'label' => 'Reports'],
    ];
@endphp

<nav {{ $attributes->class(['primary-nav']) }} aria-label="Main navigation">
    @foreach ($links as $link)
        <a href="{{ route($link['route']) }}" @if (request()->routeIs($link['active'])) aria-current="page" @endif>
            <x-icon :name="$link['icon']" />
            <span>{{ $link['label'] }}</span>
        </a>
    @endforeach
</nav>
