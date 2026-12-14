{{-- Report list. Residents see their own reports, staff see the whole queue. --}}
<x-app-layout :title="$isStaffView ? __('Report queue') : __('My reports')">
    <x-page-header
        :title="$isStaffView ? __('Report queue') : __('My reports')"
        :description="$isStaffView ? __('Every report in the community, newest first.') : __('Follow each report until it has been cleared.')">
        @unless ($isStaffView)
            <x-slot:actions>
                <a href="{{ route('report.create') }}" class="btn btn-primary"><x-icon name="camera" /> {{ __('Report rubbish') }}</a>
            </x-slot:actions>
        @endunless
    </x-page-header>

    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <nav class="filters" aria-label="{{ __('Filter by status') }}">
            <a href="{{ route('report.index', array_filter(['q' => $search])) }}" class="filter" aria-current="{{ $status ? 'false' : 'true' }}">
                {{ __('All') }} <span class="filter-count">{{ $counts->sum() }}</span>
            </a>
            @foreach (App\Enums\ReportStatus::cases() as $option)
                <a href="{{ route('report.index', array_filter(['status' => $option->value, 'q' => $search])) }}" class="filter" aria-current="{{ $status === $option ? 'true' : 'false' }}">
                    {{ $option->label() }} <span class="filter-count">{{ $counts[$option->value] ?? 0 }}</span>
                </a>
            @endforeach
        </nav>

        <form method="GET" class="relative sm:w-64">
            @if ($status)<input type="hidden" name="status" value="{{ $status->value }}">@endif
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-neutral-400" />
            <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('Search reports') }}" aria-label="{{ __('Search reports') }}" class="input h-10 pl-10 sm:h-10">
        </form>
    </div>

    <div class="card divide-y divide-neutral-100 overflow-hidden">
        @forelse ($reports as $report)
            <x-report-row :report="$report" :show-household="$isStaffView" />
        @empty
            <x-empty-state icon="report" :title="$search || $status ? __('No matching reports') : __('No reports yet')" :description="$isStaffView ? __('New reports from residents will appear here.') : __('When you report rubbish, you can follow its progress here.')">
                @unless ($isStaffView || $search || $status)
                    <a href="{{ route('report.create') }}" class="btn btn-primary"><x-icon name="camera" /> {{ __('Report rubbish') }}</a>
                @endunless
            </x-empty-state>
        @endforelse
    </div>

    <div class="mt-6">{{ $reports->links() }}</div>
</x-app-layout>
