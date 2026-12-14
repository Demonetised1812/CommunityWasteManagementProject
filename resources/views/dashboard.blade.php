{{--
    Home screen. Residents get one big "Report rubbish" action and their own
    progress. Cleaners and management get their work queues first.
--}}
@php
    $isResident = ! $user->role->isStaff();
    $firstName = str($user->name)->before(' ');
    $currency = config('wastewise.currency');
@endphp

<x-app-layout title="Home">
    <h1 class="text-2xl font-semibold tracking-tight text-neutral-900 sm:text-[28px]">
        {{ now()->hour < 12 ? 'Good morning' : (now()->hour < 18 ? 'Good afternoon' : 'Good evening') }}, {{ $firstName }}
    </h1>
    <p class="mt-1 text-neutral-500">{{ $isResident ? $user->household_label.' · '.config('wastewise.community') : $user->role->label().' · '.config('wastewise.community') }}</p>

    @if ($isResident)
        {{-- Main action --}}
        <a href="{{ route('report.create') }}" class="mt-6 flex items-center gap-4 rounded-3xl bg-forest-900 p-5 text-white transition-colors hover:bg-forest-800 sm:p-6">
            <span class="grid size-14 shrink-0 place-items-center rounded-2xl bg-lime-400 text-forest-950"><x-icon name="camera" class="size-7" /></span>
            <span class="flex-1">
                <span class="block text-lg font-semibold">Report rubbish</span>
                <span class="block text-sm text-forest-200">Photo, place, done. Takes about a minute.</span>
            </span>
            <x-icon name="chevron-right" class="size-5 text-forest-300" />
        </a>

        <div class="mt-3 grid grid-cols-2 gap-3">
            <a href="{{ route('recycling.create') }}" class="card flex flex-col gap-3 p-4 transition-colors hover:border-neutral-300">
                <span class="icon-box bg-lime-200 text-brand"><x-icon name="recycle" /></span>
                <span><span class="block font-medium text-neutral-900">Log recycling</span><span class="block text-[13px] text-neutral-500">Earn a reward</span></span>
            </a>
            <a href="{{ route('recycling.guide') }}" class="card flex flex-col gap-3 p-4 transition-colors hover:border-neutral-300">
                <span class="icon-box bg-neutral-100 text-neutral-700"><x-icon name="search" /></span>
                <span><span class="block font-medium text-neutral-900">Which bin?</span><span class="block text-[13px] text-neutral-500">Ask the guide</span></span>
            </a>
        </div>

        {{-- Personal progress --}}
        <div class="mt-8 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <x-stat label="Your reward" :value="$currency.' '.number_format($myStats['reward'], 2)" :href="route('recycling.index')" />
            <x-stat label="Recycled" :value="number_format($myStats['verified_kg'], 1)" unit="kg" :note="$myStats['pending_kg'] > 0 ? number_format($myStats['pending_kg'], 1).' kg awaiting check' : null" />
            <x-stat label="Open reports" :value="$myStats['open_reports']" :href="route('report.index')" />
            <x-stat label="Cleared" :value="$myStats['resolved_reports']" note="reports resolved" />
        </div>

        <section class="mt-8">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="section-title">Your reports</h2>
                @if ($myReports->isNotEmpty())<a href="{{ route('report.index') }}" class="text-sm font-medium text-brand">See all</a>@endif
            </div>
            <div class="card divide-y divide-neutral-100 overflow-hidden">
                @forelse ($myReports as $report)
                    <x-report-row :report="$report" />
                @empty
                    <x-empty-state icon="report" title="No reports yet" description="Spotted dumping or an overflowing bin? Report it and follow the clean-up here." />
                @endforelse
            </div>
        </section>
    @endif

    {{-- Cleaner / management: open reports, oldest first --}}
    @isset($reportQueue)
        <div class="mt-6 grid grid-cols-3 gap-3">
            @foreach (App\Enums\ReportStatus::cases() as $status)
                <x-stat :label="$status->label()" :value="$reportCounts[$status->value] ?? 0" :href="route('report.index', ['status' => $status->value])" />
            @endforeach
        </div>

        <section class="mt-8">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="section-title">Needs attention</h2>
                <a href="{{ route('report.index') }}" class="text-sm font-medium text-brand">Open queue</a>
            </div>
            <div class="card divide-y divide-neutral-100 overflow-hidden">
                @forelse ($reportQueue as $report)
                    <x-report-row :report="$report" show-household />
                @empty
                    <x-empty-state icon="check" title="All clear" description="Every report has been resolved." />
                @endforelse
            </div>
        </section>
    @endisset

    {{-- Management: drop-offs waiting to be weighed --}}
    @isset($verificationQueue)
        <section class="mt-8">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="section-title">Waiting for verification</h2>
                <a href="{{ route('recycling.index', ['status' => 'pending']) }}" class="text-sm font-medium text-brand">Verify now</a>
            </div>
            <div class="card divide-y divide-neutral-100 overflow-hidden">
                @forelse ($verificationQueue as $record)
                    <a href="{{ route('recycling.index', ['status' => 'pending']) }}" class="flex items-center gap-3.5 px-4 py-3.5 hover:bg-neutral-50 sm:px-5">
                        <span class="icon-box bg-lime-100 text-brand"><x-icon name="scale" /></span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-medium text-neutral-900">{{ $record->material_label }} · {{ number_format($record->weight_kg, 1) }} kg</span>
                            <span class="block text-[13px] text-neutral-500">{{ $record->user->household_label }} · {{ $record->created_at->diffForHumans(short: true) }}</span>
                        </span>
                        <x-icon name="chevron-right" class="size-4 text-neutral-400" />
                    </a>
                @empty
                    <x-empty-state icon="check" title="Nothing to verify" :description="$verifiedToday.' verified today.'" />
                @endforelse
            </div>
        </section>
    @endisset

    {{-- Community snapshot, for everyone --}}
    <section class="mt-8">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="section-title">Community so far</h2>
            <a href="{{ route('impact') }}" class="text-sm font-medium text-brand">Impact board</a>
        </div>
        <div class="card grid grid-cols-2 divide-neutral-100 sm:grid-cols-4 sm:divide-x">
            @foreach ([
                ['Recycled', number_format($impact['verified_kg'], 1).' kg'],
                ['Households', $impact['participation_rate'].'%'],
                ['Resolved', $impact['resolution_rate'].'%'],
                ['Avg. clear time', $impact['average_resolution_hours'] !== null ? $impact['average_resolution_hours'].' h' : 'n/a'],
            ] as [$label, $value])
                <div class="p-4 sm:p-5">
                    <p class="text-[13px] text-neutral-500">{{ $label }}</p>
                    <p class="mt-1 text-xl font-semibold text-neutral-900 tabular-nums">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Management, demo mode only: wipe everything created during the demo --}}
    @if (config('wastewise.demo_mode') && $user->role === App\Enums\UserRole::Admin)
        <section class="card mt-8 flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="card-title">Reset demo</h2>
                <p class="mt-1 text-sm text-neutral-500">Deletes every report, drop-off and new account, and restores the three demo accounts. Everyone is signed out.</p>
            </div>
            <form method="POST" action="{{ route('admin.demo.reset') }}" data-confirm="Reset the demo? Every report, drop-off and account created so far will be deleted. This can't be undone.">
                @csrf
                <button class="btn btn-danger w-full sm:w-auto"><x-icon name="refresh" /> Reset demo</button>
            </form>
        </section>
    @endif
</x-app-layout>
