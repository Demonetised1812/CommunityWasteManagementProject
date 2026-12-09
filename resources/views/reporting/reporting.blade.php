@php
    $demo = require resource_path('views/preview-data.php');
    $reports = collect($reports ?? $demo['reports']);
    $resolved = $reports->filter(fn ($report) => strtolower(data_get($report, 'status', '')) === 'resolved')->count();
@endphp

<x-app-layout title="Reports">
    <x-page-heading title="Waste reports" description="Follow reports from shared bins and disposal areas.">
        <x-slot:actions>
            <button type="button" class="button button-primary" data-dialog-open="new-report">
                <x-icon name="plus" /> Report waste
            </button>
        </x-slot:actions>
    </x-page-heading>

    <section class="metrics" aria-label="Report totals">
        <x-metric label="Reports filed" :value="$reports->count()" caption="All sample reports" icon="reports" />
        <x-metric label="Open reports" :value="$reports->count() - $resolved" caption="Pending or in progress" icon="clock" tone="amber" />
        <x-metric label="Resolved" :value="$resolved" caption="Marked as resolved" icon="check" tone="violet" />
    </section>

    <x-recent-reports :reports="$reports" :filterable="true" />
    <x-workflow-preview type="report" />
</x-app-layout>
