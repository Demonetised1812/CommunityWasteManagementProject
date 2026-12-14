@php
    $role = $user->role;
    $currency = config('wastewise.currency');
    $greeting = match (true) {
        now()->hour < 12 => 'Good morning',
        now()->hour < 18 => 'Good afternoon',
        default => 'Good evening',
    };
@endphp

<x-app-layout title="Dashboard">
    <x-page-header :title="$greeting.', '.Str::before($user->name, ' ')" :eyebrow="$role->label().($user->household_label ? ' · '.$user->household_label : '')"
        :description="match (true) {
            $role === App\Enums\UserRole::Cleaner => 'Here is what needs attention around the neighbourhood today.',
            $role === App\Enums\UserRole::Verifier => 'Drop-offs waiting for you to confirm their weight.',
            $role === App\Enums\UserRole::Admin => 'An overview of reports, recycling and community impact.',
            default => 'Report a problem or log a recycling drop-off in a few taps.',
        }">
        <x-slot:actions>
            <x-demo-pill class="hidden lg:inline-flex" />
            @if (! $role->isStaff())
                <a href="{{ route('recycling.create') }}" class="btn btn-secondary"><x-icon name="recycle" /> Log recycling</a>
                <a href="{{ route('report.create') }}" class="btn btn-primary"><x-icon name="plus" /> New report</a>
            @endif
        </x-slot:actions>
    </x-page-header>

    {{-- Staff: work queues --}}
    @if ($role->isStaff())
        <div class="mb-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            @if ($role->canHandleReports())
                <x-stat-card label="Pending reports" :value="$reportCounts->get('pending', 0)" icon="clock" tone="amber" :href="route('report.index', ['status' => 'pending'])" caption="Waiting for pick-up" />
                <x-stat-card label="In progress" :value="$reportCounts->get('in_progress', 0)" icon="bin" tone="sky" :href="route('report.index', ['status' => 'in_progress'])" caption="Being handled" />
            @endif
            @if ($role->canVerifyRecycling())
                <x-stat-card label="To verify" :value="$verificationQueue->count()" icon="scale" tone="violet" :href="route('recycling.index', ['status' => 'pending'])" caption="Drop-offs awaiting weight" />
                <x-stat-card label="Verified today" :value="$verifiedToday" icon="check-circle" :href="route('recycling.index', ['status' => 'verified'])" caption="Confirmed by you & team" />
            @endif
            @if ($role === App\Enums\UserRole::Cleaner)
                <x-stat-card label="Resolved" :value="$reportCounts->get('resolved', 0)" icon="check-circle" :href="route('report.index', ['status' => 'resolved'])" caption="All time" />
                <x-stat-card label="Resolution rate" :value="$impact['resolution_rate'].'%'" icon="chart" tone="zinc" :href="route('impact')" caption="Community-wide" />
            @endif
            @if ($role === App\Enums\UserRole::Verifier)
                <x-stat-card label="Verified recycling" :value="number_format($impact['verified_kg'], 1)" unit="kg" icon="recycle" :href="route('impact')" caption="Community total" />
                <x-stat-card label="Proposed rewards" :value="$currency.' '.number_format($impact['proposed_rewards'], 2)" icon="wallet" tone="amber" caption="Sample rates" />
            @endif
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            @if ($role->canHandleReports())
                <section class="card overflow-hidden" aria-labelledby="queue-title">
                    <header class="card-header">
                        <h2 id="queue-title" class="card-title">Open reports · oldest first</h2>
                        <a href="{{ route('report.index') }}" class="link text-sm">Full queue</a>
                    </header>
                    <div class="divide-y divide-zinc-100">
                        @forelse ($reportQueue as $report)
                            <x-report-row :report="$report" />
                        @empty
                            <x-empty-state icon="check-circle" title="All clear" description="No open waste reports right now." />
                        @endforelse
                    </div>
                </section>
            @endif

            @if ($role->canVerifyRecycling())
                <section class="card overflow-hidden" aria-labelledby="verify-title">
                    <header class="card-header">
                        <h2 id="verify-title" class="card-title">Waiting for verification</h2>
                        <a href="{{ route('recycling.index', ['status' => 'pending']) }}" class="link text-sm">Verify now</a>
                    </header>
                    <div class="divide-y divide-zinc-100">
                        @forelse ($verificationQueue as $record)
                            <a href="{{ route('recycling.index', ['status' => 'pending']) }}#record-{{ $record->id }}" class="flex items-center gap-4 px-5 py-3.5 transition hover:bg-zinc-50">
                                <span class="icon-tile bg-violet-50 text-violet-600"><x-icon name="scale" /></span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-semibold text-zinc-900">{{ $record->material_label }}</span>
                                    <span class="block truncate text-xs text-zinc-500">{{ $record->user?->household_label }} · {{ $record->created_at->diffForHumans() }}</span>
                                </span>
                                <span class="text-sm font-semibold text-zinc-900 tabular-nums">{{ number_format($record->weight_kg, 1) }} kg</span>
                            </a>
                        @empty
                            <x-empty-state icon="check-circle" title="Nothing to verify" description="New drop-offs will appear here." />
                        @endforelse
                    </div>
                </section>
            @endif

            @if ($role === App\Enums\UserRole::Admin)
                <section class="card p-5 lg:col-span-2">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-4">
                            <span class="icon-tile size-11 bg-brand-50 text-brand-600"><x-icon name="chart" class="size-5" /></span>
                            <div>
                                <h2 class="font-semibold text-zinc-900">Community impact</h2>
                                <p class="mt-1 text-sm text-zinc-500">{{ number_format($impact['verified_kg'], 1) }} kg verified · {{ $impact['participating_households'] }} of {{ $impact['registered_households'] }} households · {{ $impact['reports_resolved'] }}/{{ $impact['reports_submitted'] }} reports resolved</p>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.guide-items.index') }}" class="btn btn-secondary"><x-icon name="list" /> Edit guide list</a>
                            <a href="{{ route('impact') }}" class="btn btn-primary">Impact board <x-icon name="arrow-right" /></a>
                        </div>
                    </div>
                </section>
            @endif
        </div>
    @else
        {{-- Resident view --}}
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            <x-stat-card label="Open reports" :value="$myStats['open_reports']" icon="report" tone="amber" :href="route('report.index')" :caption="$myStats['resolved_reports'].' resolved so far'" />
            <x-stat-card label="Verified recycling" :value="number_format($myStats['verified_kg'], 1)" unit="kg" icon="recycle" :href="route('recycling.index')" :caption="number_format($myStats['pending_kg'], 1).' kg awaiting verification'" />
            <x-stat-card label="Proposed reward" :value="$currency.' '.number_format($myStats['reward'], 2)" icon="wallet" tone="violet" :href="route('recycling.index')" caption="Based on sample rates" />
            <x-stat-card label="Drop-offs logged" :value="$myStats['dropoffs']" icon="scale" tone="sky" :href="route('recycling.index')" caption="Since you joined" />
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
            <section class="card overflow-hidden" aria-labelledby="my-reports">
                <header class="card-header">
                    <h2 id="my-reports" class="card-title">Your recent reports</h2>
                    <a href="{{ route('report.index') }}" class="link text-sm">View all</a>
                </header>
                <div class="divide-y divide-zinc-100">
                    @forelse ($myReports as $report)
                        <x-report-row :report="$report" />
                    @empty
                        <x-empty-state icon="report" title="No reports yet" description="Spotted illegal dumping or an overflowing bin? Let the cleaning crew know.">
                            <a href="{{ route('report.create') }}" class="btn btn-primary"><x-icon name="plus" /> New report</a>
                        </x-empty-state>
                    @endforelse
                </div>
            </section>

            <div class="flex flex-col gap-6">
                <a href="{{ route('recycling.guide') }}" class="card group relative overflow-hidden p-5 transition hover:shadow-pop">
                    <div class="absolute -top-10 -right-10 size-40 rounded-full bg-violet-100/60 blur-2xl"></div>
                    <span class="icon-tile relative bg-violet-50 text-violet-600"><x-icon name="sparkles" /></span>
                    <h2 class="relative mt-4 font-semibold text-zinc-900">Can I recycle this?</h2>
                    <p class="relative mt-1 text-sm text-zinc-500">Describe an item and we'll tell you which bin it goes in and how to prepare it.</p>
                    <span class="relative mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-violet-700">Ask the guide <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-0.5" /></span>
                </a>

                <section class="card overflow-hidden" aria-labelledby="my-recycling">
                    <header class="card-header">
                        <h2 id="my-recycling" class="card-title">Recent drop-offs</h2>
                        <a href="{{ route('recycling.index') }}" class="link text-sm">History</a>
                    </header>
                    <ul class="divide-y divide-zinc-100">
                        @forelse ($myRecycling as $record)
                            <li class="flex items-center justify-between gap-3 px-5 py-3">
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-medium text-zinc-900">{{ $record->material_label }}</span>
                                    <span class="block text-xs text-zinc-500">{{ $record->created_at->format('j M') }} · {{ number_format($record->effective_weight, 1) }} kg</span>
                                </span>
                                <x-status-badge :status="$record->status" />
                            </li>
                        @empty
                            <li><x-empty-state icon="recycle" title="No drop-offs yet" description="Log your first recycling drop-off to start earning." /></li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </div>

        <section class="mt-6 overflow-hidden rounded-2xl bg-brand-900 p-6 text-white sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm font-medium text-brand-200">{{ config('wastewise.community') }} this season</p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight">{{ number_format($impact['verified_kg'], 1) }} kg recycled by {{ $impact['participating_households'] }} households</p>
                    <p class="mt-1 text-sm text-brand-100/80">{{ $impact['reports_resolved'] }} of {{ $impact['reports_submitted'] }} waste reports resolved · {{ $impact['participation_rate'] }}% household participation</p>
                </div>
                <a href="{{ route('impact') }}" class="btn shrink-0 bg-white text-brand-900 hover:bg-brand-50">See the impact board <x-icon name="arrow-right" /></a>
            </div>
        </section>
    @endif
</x-app-layout>
