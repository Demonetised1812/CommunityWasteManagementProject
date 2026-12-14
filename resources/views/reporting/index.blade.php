<x-app-layout :title="$isStaffView ? 'Report queue' : 'Waste reports'">
    <x-page-header
        :title="$isStaffView ? 'Report queue' : 'Waste reports'"
        :description="$isStaffView ? 'Every report filed in '.config('wastewise.community').'. Open one to update its status.' : 'Everything you have reported, and where it stands.'">
        <x-slot:actions>
            @unless ($isStaffView)
                <a href="{{ route('report.create') }}" class="btn btn-primary"><x-icon name="plus" /> New report</a>
            @endunless
        </x-slot:actions>
    </x-page-header>

    @php($total = $counts->sum())

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <nav class="segmented scrollbar-none max-w-full" aria-label="Filter by status">
            <a href="{{ route('report.index', array_filter(['q' => $search])) }}" class="segment" @if (! $status) aria-current="true" @endif>All <span class="segment-count">{{ $total }}</span></a>
            @foreach (App\Enums\ReportStatus::cases() as $case)
                <a href="{{ route('report.index', array_filter(['status' => $case->value, 'q' => $search])) }}" class="segment" @if ($status === $case) aria-current="true" @endif>
                    {{ $case->label() }} <span class="segment-count">{{ $counts->get($case->value, 0) }}</span>
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('report.index') }}" role="search" class="relative sm:w-72">
            @if ($status)
                <input type="hidden" name="status" value="{{ $status->value }}">
            @endif
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-zinc-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="Search description or location" maxlength="120" class="input pl-9" aria-label="Search reports">
        </form>
    </div>

    <section class="card overflow-hidden">
        @if ($reports->isEmpty())
            <x-empty-state icon="report" :title="$search || $status ? 'No reports match your filters' : 'No reports yet'"
                :description="$search || $status ? 'Try a different status or search term.' : ($isStaffView ? 'New reports from residents will appear here.' : 'When you report a waste problem it will show up here with its live status.')">
                @if ($search || $status)
                    <a href="{{ route('report.index') }}" class="btn btn-secondary">Clear filters</a>
                @elseif (! $isStaffView)
                    <a href="{{ route('report.create') }}" class="btn btn-primary"><x-icon name="plus" /> New report</a>
                @endif
            </x-empty-state>
        @else
            {{-- Desktop table --}}
            <table class="table hidden md:table">
                <thead>
                    <tr>
                        <th scope="col">Report</th>
                        <th scope="col">Location</th>
                        @if ($isStaffView)<th scope="col">Household</th>@endif
                        <th scope="col">Filed</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reports as $report)
                        <tr class="row-link" onclick="window.location='{{ route('report.show', $report) }}'">
                            <td>
                                <a href="{{ route('report.show', $report) }}" class="font-semibold text-zinc-900 hover:underline">{{ $report->category_label }}</a>
                                <p class="mt-0.5 max-w-xs truncate text-xs text-zinc-500">
                                    <span class="font-mono">{{ $report->reference }}</span> · {{ $report->description }}
                                </p>
                            </td>
                            <td class="text-sm">
                                Block {{ $report->block_number }}
                                @if ($report->location_detail)<span class="block max-w-[14rem] truncate text-xs text-zinc-500">{{ $report->location_detail }}</span>@endif
                            </td>
                            @if ($isStaffView)<td class="text-sm text-zinc-600">{{ $report->user?->household_label ?? '—' }}</td>@endif
                            <td class="text-sm whitespace-nowrap text-zinc-600" title="{{ $report->created_at->format('j M Y, g:i a') }}">
                                {{ $report->created_at->format('j M Y') }}
                                @if ($report->photos->isNotEmpty())
                                    <span class="ml-1 inline-flex items-center gap-0.5 text-xs text-zinc-400"><x-icon name="camera" class="size-3.5" />{{ $report->photos->count() }}</span>
                                @endif
                            </td>
                            <td><x-status-badge :status="$report->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Mobile list --}}
            <div class="divide-y divide-zinc-100 md:hidden">
                @foreach ($reports as $report)
                    <x-report-row :report="$report" />
                @endforeach
            </div>
        @endif
    </section>

    @if ($reports->hasPages())
        <div class="mt-4">{{ $reports->links() }}</div>
    @endif
</x-app-layout>
