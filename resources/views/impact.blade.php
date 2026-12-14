@php($currency = config('wastewise.currency'))

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#16643f">
    <title>Impact board · {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><rect width='24' height='24' rx='6' fill='%231a7d4c'/><path d='M11 18a6 6 0 0 1-1-11.9c4.9-.9 6.2-1.4 7.9-3.5.9 1.7 1.7 3.6 1.7 6.9 0 4.7-4.1 8.5-8.6 8.5Z' fill='white'/></svg>">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="border-b border-zinc-200/70 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-3.5">
            <x-brand />
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="btn btn-secondary">
                {{ auth()->check() ? 'Back to dashboard' : 'Sign in' }}
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-10 lg:py-14">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="badge badge-emerald"><span class="badge-dot"></span> {{ config('wastewise.community') }}</span>
                    @if (config('wastewise.demo_mode'))
                        <span class="badge badge-amber"><span class="badge-dot"></span> Demo / pilot data</span>
                    @endif
                </div>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-zinc-900 sm:text-4xl">Community impact</h1>
                <p class="mt-2 flex items-center gap-2 text-zinc-500">
                    <x-icon name="calendar" class="size-4" />
                    @if ($impact['from'])
                        {{ $impact['from']->format('j M Y') }} – {{ $impact['to']->format('j M Y') }}
                    @else
                        No activity recorded yet
                    @endif
                </p>
            </div>

            <form method="GET" action="{{ route('impact') }}" class="flex flex-wrap items-end gap-2">
                <label class="text-xs font-medium text-zinc-500">From
                    <input type="date" name="from" value="{{ request('from') }}" class="input mt-1 py-2">
                </label>
                <label class="text-xs font-medium text-zinc-500">To
                    <input type="date" name="to" value="{{ request('to') }}" class="input mt-1 py-2">
                </label>
                <button class="btn btn-dark">Apply</button>
                @if (request()->hasAny(['from', 'to']))
                    <a href="{{ route('impact') }}" class="btn btn-ghost">Reset</a>
                @endif
            </form>
        </div>

        @error('to')<p class="field-error mt-3">{{ $message }}</p>@enderror

        {{-- Headline figures --}}
        <div class="mt-8 grid gap-4 md:grid-cols-3">
            <section class="relative overflow-hidden rounded-2xl bg-brand-900 p-6 text-white">
                <div class="absolute -right-6 -bottom-6 opacity-10"><x-icon name="recycle" class="size-40" /></div>
                <p class="text-sm font-medium text-brand-200">Verified recycling</p>
                <p class="mt-3 text-5xl font-semibold tracking-tight tabular-nums">{{ number_format($impact['verified_kg'], 1) }}<span class="ml-1.5 text-xl text-brand-200">kg</span></p>
                <p class="mt-3 text-sm text-brand-100/80">{{ $impact['verified_dropoffs'] }} verified {{ Str::plural('drop-off', $impact['verified_dropoffs']) }} · {{ number_format($impact['pending_kg'], 1) }} kg awaiting verification</p>
            </section>

            <section class="card p-6">
                <p class="text-sm font-medium text-zinc-500">Households taking part</p>
                <p class="mt-3 text-5xl font-semibold tracking-tight text-zinc-900 tabular-nums">{{ $impact['participating_households'] }}<span class="ml-1.5 text-xl text-zinc-400">/ {{ $impact['registered_households'] }}</span></p>
                <div class="progress mt-4"><span style="width: {{ $impact['participation_rate'] }}%"></span></div>
                <p class="mt-2 text-sm text-zinc-500">{{ $impact['participation_rate'] }}% of registered households have at least one verified drop-off</p>
            </section>

            <section class="card p-6">
                <p class="text-sm font-medium text-zinc-500">Waste reports resolved</p>
                <p class="mt-3 text-5xl font-semibold tracking-tight text-zinc-900 tabular-nums">{{ $impact['reports_resolved'] }}<span class="ml-1.5 text-xl text-zinc-400">/ {{ $impact['reports_submitted'] }}</span></p>
                <div class="progress mt-4"><span class="!bg-sky-500" style="width: {{ $impact['resolution_rate'] }}%"></span></div>
                <p class="mt-2 text-sm text-zinc-500">
                    {{ $impact['reports_open'] }} still open
                    @if ($impact['average_resolution_hours'] !== null) · resolved in {{ number_format($impact['average_resolution_hours'], 0) }} hrs on average @endif
                </p>
            </section>
        </div>

        <div class="mt-4 grid gap-4 lg:grid-cols-[1.5fr_1fr]">
            <section class="card p-6" aria-labelledby="materials-title">
                <h2 id="materials-title" class="card-title">Verified weight by material</h2>
                @if ($impact['materials']->isEmpty())
                    <p class="mt-6 text-sm text-zinc-500">No verified recycling in this period.</p>
                @else
                    <dl class="mt-5 space-y-4">
                        @foreach ($impact['materials'] as $row)
                            <div class="grid grid-cols-[8.5rem_1fr_4.5rem] items-center gap-3 text-sm">
                                <dt class="truncate font-medium text-zinc-700">{{ $row['label'] }}</dt>
                                <div class="h-3 overflow-hidden rounded-full bg-zinc-100" aria-hidden="true">
                                    <span class="block h-full rounded-full bg-gradient-to-r from-brand-400 to-brand-600" style="width: {{ $row['share'] }}%"></span>
                                </div>
                                <dd class="text-right text-zinc-600 tabular-nums">{{ number_format($row['kg'], 1) }} kg</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </section>

            <section class="card flex flex-col p-6">
                <h2 class="card-title">Proposed household rewards</h2>
                <p class="mt-3 text-4xl font-semibold tracking-tight text-zinc-900 tabular-nums">{{ $currency }} {{ number_format($impact['proposed_rewards'], 2) }}</p>
                <p class="mt-2 text-sm text-zinc-500">Calculated from verified weight only, using sample per-kg rates until the arrangement with the recycling partner is agreed.</p>
                <div class="mt-auto pt-6">
                    <div class="flex gap-2.5 rounded-xl bg-zinc-50 p-3.5 text-xs text-zinc-600">
                        <x-icon name="shield" class="size-4 text-zinc-400" />
                        Totals only. No names, addresses or photos are shown. Each household is counted once, however many residents or drop-offs it has.
                    </div>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
