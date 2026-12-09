@props(['label', 'value', 'unit' => null, 'caption', 'icon', 'tone' => 'green'])

<div class="surface metric">
    <div class="metric-top">
        <h2>{{ $label }}</h2>
        <span class="metric-icon tone-{{ $tone }}"><x-icon :name="$icon" /></span>
    </div>
    <p class="metric-value">{{ $value }} @if ($unit)<span>{{ $unit }}</span>@endif</p>
    <p class="metric-caption">{{ $caption }}</p>
</div>
