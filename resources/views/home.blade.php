@php
    $demo = require resource_path('views/preview-data.php');
    $records = collect($demo['recycling']);
    $reports = collect($demo['reports']);
    $verifiedWeight = $records->where('status', 'Verified')->sum('weight');
    $reportCounts = $reports->countBy('status');
    $resolved = $reportCounts->get('Resolved', 0);
    $resolutionRate = $reports->isNotEmpty() ? round(100 * $resolved / $reports->count()) : 0;
@endphp

<x-app-layout title="Overview">
    <x-page-heading title="Community overview" description="Track your household’s recycling and follow reports around Desa Mentari.">
        <x-slot:actions>
            <button type="button" class="button button-secondary" data-dialog-open="new-recycling">
                <x-icon name="recycle" /> Log recycling
            </button>
            <button type="button" class="button button-primary" data-dialog-open="new-report">
                <x-icon name="plus" /> Report waste
            </button>
        </x-slot:actions>
    </x-page-heading>

    <section class="metrics" aria-label="Household snapshot">
        <x-metric label="Verified recycling" :value="number_format($verifiedWeight, 1)" unit="kg" caption="Confirmed drop-off weight" icon="recycle" />
        <x-metric label="Reward balance" :value="'RM '.number_format($demo['reward'], 2)" caption="Sample household balance" icon="wallet" tone="violet" />
        <x-metric label="Recycling drop-offs" :value="$records->count()" caption="Verified and pending entries" icon="layers" tone="amber" />
    </section>

    <div class="overview-grid">
        <x-material-breakdown :records="$records" />
        <section class="report-summary" aria-labelledby="report-summary-title">
            <div class="report-summary-heading">
                <div>
                    <h2 id="report-summary-title">Report status</h2>
                    <p>{{ $reports->count() }} waste reports</p>
                </div>
                <a class="summary-link" href="{{ route('report.index') }}" aria-label="View reports"><x-icon name="arrow" /></a>
            </div>
            <div class="report-summary-body">
                <div class="report-ring" style="--resolved: {{ $resolutionRate }}%" aria-label="{{ $resolved }} of {{ $reports->count() }} reports resolved" role="img">
                    <span aria-hidden="true">{{ $resolved }}<small>/{{ $reports->count() }}</small></span>
                </div>
                <dl class="report-legend">
                    <div><dt><span class="legend-dot legend-pending"></span>Pending</dt><dd>{{ $reportCounts->get('Pending', 0) }}</dd></div>
                    <div><dt><span class="legend-dot legend-progress"></span>In progress</dt><dd>{{ $reportCounts->get('In Progress', 0) }}</dd></div>
                    <div><dt><span class="legend-dot legend-resolved"></span>Resolved</dt><dd>{{ $resolved }}</dd></div>
                </dl>
            </div>
        </section>
    </div>

    <x-recent-reports :reports="$reports" :show-view-all="true" />
    <x-workflow-preview type="report" />
    <x-workflow-preview type="recycling" />
</x-app-layout>
