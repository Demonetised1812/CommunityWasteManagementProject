{{--
    Recycling. Residents see their reward and history.
    Verifiers see every drop-off and can confirm or reject the pending ones.
--}}
@php($currency = config('wastewise.currency'))

<x-app-layout :title="$isVerifier ? 'Verify recycling' : 'Recycling'">
    <x-page-header
        :title="$isVerifier ? 'Verify recycling' : 'Recycling'"
        :description="$isVerifier ? 'Weigh each drop-off and confirm it. Rewards are calculated from the weight you enter.' : 'Your verified recycling and the reward it has earned.'">
        @unless ($isVerifier)
            <x-slot:actions>
                <a href="{{ route('recycling.create') }}" class="btn btn-primary"><x-icon name="plus" /> Log drop-off</a>
            </x-slot:actions>
        @endunless
    </x-page-header>

    @unless ($isVerifier)
        <div class="mb-8 grid gap-3 sm:grid-cols-[1.3fr_1fr_1fr]">
            <div class="rounded-2xl bg-forest-900 p-5 text-white">
                <p class="text-sm text-forest-200">Proposed reward</p>
                <p class="mt-2 text-[32px] leading-none font-semibold tracking-tight tabular-nums">{{ $currency }} {{ number_format($totals['reward'], 2) }}</p>
                <p class="mt-2 text-[13px] text-forest-200">Paid out by community management</p>
            </div>
            <x-stat label="Verified" :value="number_format($totals['verified_kg'], 1)" unit="kg" />
            <x-stat label="Awaiting check" :value="number_format($totals['pending_kg'], 1)" unit="kg" />
        </div>

        @if ($breakdown->isNotEmpty())
            <section class="card mb-8 p-5">
                <h2 class="card-title mb-4">By material</h2>
                <div class="space-y-3">
                    @foreach ($breakdown as $row)
                        <div>
                            <div class="mb-1 flex justify-between text-sm"><span class="text-neutral-700">{{ $row['label'] }}</span><span class="font-medium tabular-nums">{{ number_format($row['kg'], 1) }} kg</span></div>
                            <div class="bar"><span style="width: {{ $row['share'] }}%"></span></div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endunless

    <div class="mb-4 flex items-center justify-between gap-3">
        <h2 class="section-title">{{ $isVerifier ? 'Drop-offs' : 'History' }}</h2>
        <nav class="filters mx-0 px-0" aria-label="Filter by status">
            <a href="{{ route('recycling.index') }}" class="filter" aria-current="{{ $status ? 'false' : 'true' }}">All</a>
            @foreach (App\Enums\RecyclingStatus::cases() as $option)
                <a href="{{ route('recycling.index', ['status' => $option->value]) }}" class="filter" aria-current="{{ $status === $option ? 'true' : 'false' }}">
                    {{ $option->label() }}@if ($option === App\Enums\RecyclingStatus::Pending && $isVerifier) <span class="filter-count">{{ $pendingCount }}</span>@endif
                </a>
            @endforeach
        </nav>
    </div>

    <div class="card divide-y divide-neutral-100 overflow-hidden">
        @forelse ($records as $record)
            <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:px-5">
                <div class="flex min-w-0 flex-1 items-center gap-3.5">
                    @if ($record->photos->isNotEmpty())
                        <a href="{{ route('photos.recycling', $record->photos->first()) }}" target="_blank" class="size-11 shrink-0 overflow-hidden rounded-xl bg-neutral-100">
                            <img src="{{ route('photos.recycling', $record->photos->first()) }}" alt="Drop-off photo" loading="lazy" class="size-full object-cover">
                        </a>
                    @else
                        <span class="icon-box size-11 bg-lime-100 text-forest-900"><x-icon name="recycle" /></span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="font-medium text-neutral-900">{{ $record->material_label }} · {{ number_format($record->effective_weight, 1) }} kg</p>
                        <p class="truncate text-[13px] text-neutral-500">
                            @if ($isVerifier){{ $record->user->household_label }} · @endif{{ $record->created_at->format('j M') }}
                            @if ($record->verified_weight_kg && (float) $record->verified_weight_kg !== (float) $record->weight_kg) · logged {{ number_format($record->weight_kg, 1) }} kg @endif
                            @if ($record->verifier_note) · “{{ $record->verifier_note }}” @endif
                        </p>
                    </div>
                    <div class="text-right">
                        <x-status-badge :status="$record->status" />
                        @if ($record->status === App\Enums\RecyclingStatus::Verified)
                            <p class="mt-1 text-sm font-medium text-forest-900 tabular-nums">+ {{ $currency }} {{ number_format($record->money_earned, 2) }}</p>
                        @endif
                    </div>
                </div>

                {{-- Verifier actions --}}
                @can('verify', $record)
                    <form method="POST" action="{{ route('recycling.verify', $record) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="verifier_note">
                        <div class="relative w-28">
                            <input name="verified_weight_kg" type="number" step="0.1" min="0.1" max="200" inputmode="decimal" value="{{ $record->weight_kg }}" aria-label="Measured weight in kg" class="input h-10 pr-9 tabular-nums sm:h-10">
                            <span class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-sm text-neutral-400">kg</span>
                        </div>
                        <button name="decision" value="verify" class="btn btn-primary btn-sm h-10 flex-1 sm:flex-none"><x-icon name="check" /> Verify</button>
                        <button name="decision" value="reject" data-reject formnovalidate class="btn btn-danger btn-sm h-10" aria-label="Reject"><x-icon name="x" /></button>
                    </form>
                @endcan

                @can('delete', $record)
                    <form method="POST" action="{{ route('recycling.destroy', $record) }}" data-confirm="Remove this drop-off?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-ghost btn-sm text-neutral-500"><x-icon name="trash" /> Remove</button>
                    </form>
                @endcan
            </div>
        @empty
            <x-empty-state icon="recycle" :title="$isVerifier ? 'Nothing here' : 'No drop-offs yet'" :description="$isVerifier ? 'New drop-offs from residents appear here.' : 'Log your first drop-off to start earning a reward.'">
                @unless ($isVerifier)
                    <a href="{{ route('recycling.create') }}" class="btn btn-primary"><x-icon name="plus" /> Log drop-off</a>
                @endunless
            </x-empty-state>
        @endforelse
    </div>

    @error('verified_weight_kg')<p class="field-error">{{ $message }}</p>@enderror
    @error('verifier_note')<p class="field-error">{{ $message }}</p>@enderror

    <div class="mt-6">{{ $records->links() }}</div>
</x-app-layout>
