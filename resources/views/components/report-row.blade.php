{{-- One report in a list: category, place, age and status. Links to the report. --}}
@props(['report', 'showHousehold' => false])

<a href="{{ route('report.show', $report) }}" {{ $attributes->class('flex items-center gap-3.5 px-4 py-3.5 transition-colors hover:bg-neutral-50 sm:px-5') }}>
    <span class="icon-box bg-neutral-100 text-neutral-600"><x-icon :name="$report->category_icon" /></span>
    <span class="min-w-0 flex-1">
        <span class="block truncate font-medium text-neutral-900">{{ $report->category_label }}</span>
        <span class="block truncate text-[13px] text-neutral-500">
            {{ __('Block :block', ['block' => $report->block_number]) }}@if ($report->location_detail), {{ $report->location_detail }}@endif
            · {{ $report->created_at->diffForHumans(short: true) }}
            @if ($showHousehold && $report->user) · {{ $report->user->household_label }}@endif
        </span>
    </span>
    <x-status-badge :status="$report->status" />
</a>
