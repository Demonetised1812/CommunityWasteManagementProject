@props(['records'])

@php
    $materials = $records->groupBy('material')
        ->map(fn ($entries) => $entries->sum('weight'))
        ->sortDesc();
    $totalWeight = $materials->sum();
    $tones = ['green', 'lime', 'violet'];
@endphp

<section class="surface material-panel" aria-labelledby="material-panel-title">
    <div class="panel-heading">
        <div>
            <h2 id="material-panel-title">Recycling by material</h2>
            <p>Verified and pending drop-offs</p>
        </div>
        <span class="panel-total">{{ number_format($totalWeight, 1) }} <small>kg</small></span>
    </div>
    @if ($totalWeight > 0)
        <div class="material-bar" aria-hidden="true">
            @foreach ($materials as $weight)
                <span class="material-{{ $tones[$loop->index % count($tones)] }}" style="flex-grow: {{ $weight }}"></span>
            @endforeach
        </div>
        <dl class="material-legend">
            @foreach ($materials as $name => $weight)
                <div>
                    <dt><span class="legend-dot material-{{ $tones[$loop->index % count($tones)] }}"></span>{{ $name }}</dt>
                    <dd>{{ number_format($weight, 1) }} kg <span>{{ number_format(100 * $weight / $totalWeight, 1) }}%</span></dd>
                </div>
            @endforeach
        </dl>
    @else
        <p class="table-empty">No materials recorded yet.</p>
    @endif
</section>
