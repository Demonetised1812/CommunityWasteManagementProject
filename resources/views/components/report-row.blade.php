@props(['report', 'showHousehold' => false])

<a href="{{ route('report.show', $report) }}" {{ $attributes->class('group flex items-center gap-4 px-5 py-3.5 transition hover:bg-zinc-50') }}>
    <span @class([
        'icon-tile',
        'bg-amber-50 text-amber-600' => $report->status === App\Enums\ReportStatus::Pending,
        'bg-sky-50 text-sky-600' => $report->status === App\Enums\ReportStatus::InProgress,
        'bg-brand-50 text-brand-600' => $report->status === App\Enums\ReportStatus::Resolved,
    ])><x-icon name="report" /></span>
    <span class="min-w-0 flex-1">
        <span class="flex items-center gap-2">
            <span class="truncate text-sm font-semibold text-zinc-900">{{ $report->category_label }}</span>
            <span class="hidden font-mono text-xs text-zinc-400 sm:inline">{{ $report->reference }}</span>
        </span>
        <span class="mt-0.5 block truncate text-xs text-zinc-500">
            Block {{ $report->block_number }}@if ($report->location_detail) · {{ $report->location_detail }}@endif
            · {{ $report->created_at->diffForHumans() }}
        </span>
    </span>
    <x-status-badge :status="$report->status" />
    <x-icon name="chevron-right" class="hidden size-4 text-zinc-300 transition group-hover:translate-x-0.5 group-hover:text-zinc-500 sm:block" />
</a>
