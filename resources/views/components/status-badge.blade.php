@props(['status'])

<span {{ $attributes->class(['badge', 'badge-'.$status->tone()]) }}>
    <span class="badge-dot"></span>
    {{ $status->label() }}
</span>
