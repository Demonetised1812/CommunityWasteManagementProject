@props(['label'])

@php
    $key = str_replace('_', ' ', strtolower($label));
    $tone = match ($key) {
        'resolved', 'verified' => 'green',
        'in progress' => 'blue',
        'pending' => 'amber',
        default => 'neutral',
    };
@endphp

<span class="status tone-{{ $tone }}"><span></span>{{ ucfirst($key) }}</span>
