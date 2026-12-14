@php($currency = config('wastewise.currency'))

<x-app-layout :title="$isVerifier ? 'Verification' : 'Recycling'">
    <x-page-header
        :title="$isVerifier ? 'Recycling verification' : 'Recycling'"
        :description="$isVerifier ? 'Weigh each drop-off at the collection point, confirm or correct the weight, and the proposed reward is calculated for you.' : 'Log drop-offs, see what has been verified, and track your proposed reward.'">
        <x-slot:actions>
            <a href="{{ route('recycling.guide') }}" class="btn btn-secondary"><x-icon name="sparkles" /> Can I recycle this?</a>
            @unless ($isVerifier)
                <a href="{{ route('recycling.create') }}" class="btn btn-primary"><x-icon name="plus" /> Log drop-off</a>
            @endunless
        </x-slot:actions>
    </x-page-header>

    @unless ($isVerifier)
        <div class="mb-6 grid gap-4 lg:grid-cols-[1.2fr_1fr]">
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand-700 to-brand-900 p-6 text-white shadow-pop">
                <div class="absolute -right-12 -bottom-16 size-56 rounded-full bg-white/5"></div>
                <div class="absolute top-6 right-6 opacity-20"><x-icon name="recycle" class="size-16" /></div>
                <p class="text-sm font-medium text-brand-100">Your proposed reward</p>
                <p class="mt-2 text-4xl font-semibold tracking-tight tabular-nums">{{ $currency }} {{ number_format($totals['reward'], 2) }}</p>
                <p class="mt-1 text-sm text-brand-100/80">From {{ number_format($totals['verified_kg'], 1) }} kg of verified recycling</p>

                @php($all = $totals['verified_kg'] + $totals['pending_kg'])
                <div class="mt-6">
                    <div class="h-2 overflow-hidden rounded-full bg-white/15">
                        <span class="block h-full rounded-full bg-white" style="width: {{ $all > 0 ? $totals['verified_kg'] / $all * 100 : 0 }}%"></span>
                    </div>
                    <div class="mt-2 flex justify-between text-xs text-brand-100/90">
                        <span>{{ number_format($totals['verified_kg'], 1) }} kg verified</span>
                        <span>{{ number_format($totals['pending_kg'], 1) }} kg awaiting verification</span>
                    </div>
                </div>
                <p class="mt-5 flex items-center gap-1.5 text-xs text-brand-100/70"><x-icon name="info" class="size-3.5" /> Sample rates until the partner agreement is finalised.</p>
            </section>

            <section class="card p-5" aria-labelledby="breakdown-title">
                <h2 id="breakdown-title" class="card-title">Verified by material</h2>
                @if ($breakdown->isEmpty())
                    <p class="mt-6 text-sm text-zinc-500">Your verified materials will show up here.</p>
                @else
                    <dl class="mt-4 space-y-3.5">
                        @foreach ($breakdown as $row)
                            <div>
                                <div class="flex justify-between text-sm">
                                    <dt class="font-medium text-zinc-700">{{ $row['label'] }}</dt>
                                    <dd class="text-zinc-500 tabular-nums">{{ number_format($row['kg'], 1) }} kg</dd>
                                </div>
                                <div class="progress mt-1.5"><span style="width: {{ $row['share'] }}%"></span></div>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </section>
        </div>
    @endunless

    <div class="mb-4 flex items-center justify-between gap-3">
        <nav class="segmented scrollbar-none max-w-full" aria-label="Filter by status">
            <a href="{{ route('recycling.index') }}" class="segment" @if (! $status) aria-current="true" @endif>All</a>
            @foreach (App\Enums\RecyclingStatus::cases() as $case)
                <a href="{{ route('recycling.index', ['status' => $case->value]) }}" class="segment" @if ($status === $case) aria-current="true" @endif>
                    {{ $case === App\Enums\RecyclingStatus::Pending ? 'Pending' : $case->label() }}
                    @if ($case === App\Enums\RecyclingStatus::Pending)<span class="segment-count">{{ $pendingCount }}</span>@endif
                </a>
            @endforeach
        </nav>
    </div>

    <section class="card overflow-hidden" aria-label="Drop-offs">
        @forelse ($records as $record)
            <article id="record-{{ $record->id }}" class="flex flex-col gap-4 border-b border-zinc-100 p-4 last:border-b-0 sm:p-5 lg:flex-row lg:items-center">
                <div class="flex min-w-0 flex-1 items-center gap-4">
                    <span @class([
                        'icon-tile size-11',
                        'bg-amber-50 text-amber-600' => $record->status === App\Enums\RecyclingStatus::Pending,
                        'bg-brand-50 text-brand-600' => $record->status === App\Enums\RecyclingStatus::Verified,
                        'bg-rose-50 text-rose-600' => $record->status === App\Enums\RecyclingStatus::Rejected,
                    ])><x-icon name="recycle" class="size-5" /></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-semibold text-zinc-900">{{ $record->material_label }}</h3>
                            <x-status-badge :status="$record->status" />
                        </div>
                        <p class="mt-0.5 text-xs text-zinc-500">
                            @if ($isVerifier) {{ $record->user?->name }} · {{ $record->user?->household_label }} · @endif
                            {{ $record->created_at->format('j M Y, g:i a') }}
                            @if ($record->photos->isNotEmpty())
                                · @foreach ($record->photos as $photo)<a href="{{ route('photos.recycling', $photo) }}" target="_blank" class="link">photo {{ $loop->iteration }}</a>@if (! $loop->last), @endif @endforeach
                            @endif
                        </p>
                        @if ($record->verifier_note)
                            <p class="mt-1.5 text-xs text-zinc-600"><span class="font-medium">Verifier:</span> {{ $record->verifier_note }}</p>
                        @endif
                    </div>
                </div>

                <dl class="flex shrink-0 gap-6 text-sm lg:w-64 lg:justify-end">
                    <div>
                        <dt class="text-xs text-zinc-500">Logged</dt>
                        <dd class="font-medium text-zinc-900 tabular-nums">{{ number_format($record->weight_kg, 2) }} kg</dd>
                    </div>
                    @if ($record->status === App\Enums\RecyclingStatus::Verified)
                        <div>
                            <dt class="text-xs text-zinc-500">Verified</dt>
                            <dd class="font-medium text-zinc-900 tabular-nums">{{ number_format($record->verified_weight_kg, 2) }} kg</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500">Reward</dt>
                            <dd class="font-semibold text-brand-700 tabular-nums">{{ $currency }} {{ number_format($record->money_earned, 2) }}</dd>
                        </div>
                    @endif
                </dl>

                @can('verify', $record)
                    <form method="POST" action="{{ route('recycling.verify', $record) }}" data-reward-estimate data-currency="{{ $currency }}"
                        class="flex flex-col gap-2 rounded-xl border border-zinc-200 bg-zinc-50/70 p-3 sm:flex-row sm:items-end lg:w-[25rem]">
                        @csrf
                        @method('PATCH')
                        <span hidden data-rate="{{ config('wastewise.materials.'.$record->material_type.'.rate') }}"></span>
                        <label class="flex-1">
                            <span class="mb-1 block text-xs font-medium text-zinc-600">Measured weight (kg)</span>
                            <input type="number" name="verified_weight_kg" step="0.01" min="0.1" max="200" value="{{ old('verified_weight_kg', $record->weight_kg) }}" required data-weight class="input py-2">
                        </label>
                        <div class="flex items-center gap-2">
                            <span class="hidden text-xs whitespace-nowrap text-zinc-500 sm:block">≈ <strong class="text-zinc-800" data-reward-output></strong></span>
                            <button name="decision" value="verify" class="btn btn-primary"><x-icon name="check" /> Verify</button>
                            <button name="decision" value="reject" formnovalidate class="btn btn-danger" onclick="const n = prompt('Why is this drop-off being rejected? The resident will see this note.'); if (!n) { event.preventDefault(); return; } this.form.querySelector('[name=verifier_note]').value = n;" aria-label="Reject"><x-icon name="x" /></button>
                        </div>
                        <input type="hidden" name="verifier_note" value="">
                    </form>
                @elsecan('delete', $record)
                    <form method="POST" action="{{ route('recycling.destroy', $record) }}" data-confirm="Remove this drop-off?">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-ghost btn-sm text-zinc-500"><x-icon name="trash" /> Remove</button>
                    </form>
                @endcan
            </article>
        @empty
            <x-empty-state icon="recycle" :title="$status ? 'Nothing here' : ($isVerifier ? 'No drop-offs yet' : 'No drop-offs yet')"
                :description="$isVerifier ? 'Drop-offs logged by residents will appear here for verification.' : 'Bring sorted recyclables to the collection point and log them here.'">
                @unless ($isVerifier)
                    <a href="{{ route('recycling.create') }}" class="btn btn-primary"><x-icon name="plus" /> Log drop-off</a>
                @endunless
            </x-empty-state>
        @endforelse
    </section>

    @if ($records->hasPages())
        <div class="mt-4">{{ $records->links() }}</div>
    @endif

    @error('verified_weight_kg')<p class="field-error mt-3">{{ $message }}</p>@enderror
    @error('verifier_note')<p class="field-error mt-3">{{ $message }}</p>@enderror
</x-app-layout>
