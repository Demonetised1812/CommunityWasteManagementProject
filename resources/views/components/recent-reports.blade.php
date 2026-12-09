@props([
    'reports' => null,
    'showViewAll' => false,
    'filterable' => false,
])

@php
    $reports ??= (require resource_path('views/preview-data.php'))['reports'];
@endphp

<section class="surface report-list" aria-labelledby="reports-list-title" @if ($filterable) data-filter-list @endif>
    <div class="panel-heading">
        <div>
            <h2 id="reports-list-title">{{ $filterable ? 'Report history' : 'Recent reports' }}</h2>
            <p>Updates on shared waste areas</p>
        </div>
        @if ($showViewAll)
            <a class="button button-secondary button-small" href="{{ route('report.index') }}">
                View reports <x-icon name="arrow" />
            </a>
        @endif
    </div>

    @if ($filterable)
        <div class="filter-bar" role="group" aria-label="Filter by report status">
            <button type="button" data-filter-value="all" aria-pressed="true">All reports</button>
            <button type="button" data-filter-value="pending" aria-pressed="false">Pending</button>
            <button type="button" data-filter-value="in progress" aria-pressed="false">In progress</button>
            <button type="button" data-filter-value="resolved" aria-pressed="false">Resolved</button>
        </div>
    @endif

    <table class="records-table">
        <thead>
            <tr>
                <th scope="col">Report</th>
                <th scope="col" class="record-date">Date reported</th>
                <th scope="col">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $report)
                @php
                    $status = str_replace('_', ' ', strtolower(data_get($report, 'status', 'pending')));
                    $createdAt = data_get($report, 'created_at');
                    $reportDate = $createdAt ? \Illuminate\Support\Carbon::parse($createdAt)->format('d M Y') : 'Date unavailable';
                @endphp
                <tr data-filter-row="{{ $status }}">
                    <td>
                        <span class="record-name">{{ data_get($report, 'description', 'No description') }}</span>
                        <span class="record-date-mobile">{{ $reportDate }}</span>
                    </td>
                    <td class="record-date">{{ $reportDate }}</td>
                    <td><x-status :label="$status" /></td>
                </tr>
            @empty
                <tr><td colspan="3" class="table-empty">No reports submitted yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($filterable)
        <p class="table-empty" data-filter-empty hidden>No reports match this status.</p>
        <p class="sr-only" data-filter-summary aria-live="polite"></p>
    @endif
</section>
