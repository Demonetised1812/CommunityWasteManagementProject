<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#16643f">
    <meta name="description" content="Report waste problems, follow them to resolution and earn rewards for verified recycling in {{ config('wastewise.community') }}.">
    <title>{{ config('app.name') }} · {{ config('wastewise.community') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'><rect width='24' height='24' rx='6' fill='%231a7d4c'/><path d='M11 18a6 6 0 0 1-1-11.9c4.9-.9 6.2-1.4 7.9-3.5.9 1.7 1.7 3.6 1.7 6.9 0 4.7-4.1 8.5-8.6 8.5Z' fill='white'/></svg>">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <header class="sticky top-0 z-30 border-b border-zinc-100 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-3.5">
            <x-brand />
            <nav class="flex items-center gap-2">
                <a href="{{ route('impact') }}" class="btn btn-ghost hidden sm:inline-flex">Impact</a>
                <a href="{{ route('login') }}" class="btn btn-ghost">Sign in</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
            </nav>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="relative overflow-hidden">
            <div class="absolute inset-0 -z-10 bg-[radial-gradient(60rem_30rem_at_70%_-10%,var(--color-brand-100),transparent)]"></div>
            <div class="mx-auto grid max-w-6xl items-center gap-12 px-5 pt-14 pb-16 lg:grid-cols-[1.1fr_1fr] lg:pt-24 lg:pb-24">
                <div>
                    <span class="badge badge-emerald mb-5"><span class="badge-dot"></span> Built for {{ config('wastewise.community') }}</span>
                    <h1 class="text-4xl leading-[1.05] font-semibold tracking-tight text-balance text-zinc-900 sm:text-5xl lg:text-6xl">
                        Keep the neighbourhood clean, <span class="text-brand-600">together.</span>
                    </h1>
                    <p class="mt-5 max-w-xl text-lg text-pretty text-zinc-600">
                        Report illegal dumping and overflowing bins in seconds, follow every report until it's resolved, and turn your household's verified recycling into rewards.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('report.create') }}" class="btn btn-primary btn-lg"><x-icon name="report" /> Report waste</a>
                        <a href="{{ route('recycling.index') }}" class="btn btn-secondary btn-lg"><x-icon name="recycle" /> Log recycling</a>
                    </div>
                    <p class="mt-4 text-sm text-zinc-500">You'll be asked to sign in first. <a href="{{ route('login') }}" class="link">Try a demo account →</a></p>
                </div>

                {{-- Live impact preview --}}
                <div class="relative">
                    <div class="card overflow-hidden shadow-pop">
                        <div class="flex items-center justify-between border-b border-zinc-100 px-5 py-4">
                            <div>
                                <p class="text-sm font-semibold text-zinc-900">Community impact</p>
                                <p class="text-xs text-zinc-500">
                                    @if ($impact['from']) {{ $impact['from']->format('j M') }} – {{ $impact['to']->format('j M Y') }} @else No activity yet @endif
                                </p>
                            </div>
                            <x-demo-pill />
                        </div>
                        <dl class="grid grid-cols-2 divide-x divide-y divide-zinc-100">
                            <div class="p-5">
                                <dt class="text-xs font-medium text-zinc-500">Verified recycling</dt>
                                <dd class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 tabular-nums">{{ number_format($impact['verified_kg'], 1) }}<span class="ml-1 text-base text-zinc-400">kg</span></dd>
                            </div>
                            <div class="p-5">
                                <dt class="text-xs font-medium text-zinc-500">Households taking part</dt>
                                <dd class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 tabular-nums">{{ $impact['participating_households'] }}<span class="ml-1 text-base text-zinc-400">/ {{ $impact['registered_households'] }}</span></dd>
                            </div>
                            <div class="p-5">
                                <dt class="text-xs font-medium text-zinc-500">Reports resolved</dt>
                                <dd class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 tabular-nums">{{ $impact['reports_resolved'] }}<span class="ml-1 text-base text-zinc-400">/ {{ $impact['reports_submitted'] }}</span></dd>
                            </div>
                            <div class="p-5">
                                <dt class="text-xs font-medium text-zinc-500">Avg. time to resolve</dt>
                                <dd class="mt-2 text-3xl font-semibold tracking-tight text-zinc-900 tabular-nums">{{ $impact['average_resolution_hours'] !== null ? number_format($impact['average_resolution_hours'], 0) : '—' }}<span class="ml-1 text-base text-zinc-400">hrs</span></dd>
                            </div>
                        </dl>
                        <a href="{{ route('impact') }}" class="flex items-center justify-between border-t border-zinc-100 bg-zinc-50/60 px-5 py-3 text-sm font-medium text-zinc-700 transition hover:bg-zinc-50">
                            Open the impact board <x-icon name="arrow-right" class="size-4" />
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- How it works --}}
        <section class="border-t border-zinc-100 bg-canvas">
            <div class="mx-auto max-w-6xl px-5 py-16 lg:py-20">
                <h2 class="text-2xl font-semibold tracking-tight text-zinc-900 sm:text-3xl">How it works</h2>
                <p class="mt-2 max-w-2xl text-zinc-600">Three roles, one shared record. Residents report and recycle, cleaners resolve, verifiers confirm the weights.</p>

                <div class="mt-10 grid gap-4 md:grid-cols-3">
                    @foreach ([
                        ['report', 'Report a problem', 'Pick the block, describe the issue and add a photo. You get a reference number and a live status timeline.'],
                        ['bin', 'Cleaners resolve it', 'The cleaning crew sees a prioritised queue, moves reports to “In progress” and closes them with a note.'],
                        ['scale', 'Recycle & get rewarded', 'Log your drop-off, a verifier confirms the weight, and your proposed reward is calculated automatically.'],
                    ] as [$icon, $title, $text])
                        <div class="card p-6">
                            <span class="icon-tile size-11 bg-brand-50 text-brand-600"><x-icon :name="$icon" class="size-5" /></span>
                            <h3 class="mt-5 font-semibold text-zinc-900">{{ $title }}</h3>
                            <p class="mt-2 text-sm text-zinc-600">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div class="card flex items-start gap-4 p-6">
                        <span class="icon-tile size-11 bg-violet-50 text-violet-600"><x-icon name="sparkles" class="size-5" /></span>
                        <div>
                            <h3 class="font-semibold text-zinc-900">“Can I recycle this?”</h3>
                            <p class="mt-1.5 text-sm text-zinc-600">Type “empty drink can” and get the right bin and preparation steps from the agreed accepted-materials list — with a browsable fallback when AI is offline.</p>
                        </div>
                    </div>
                    <div class="card flex items-start gap-4 p-6">
                        <span class="icon-tile size-11 bg-sky-50 text-sky-600"><x-icon name="shield" class="size-5" /></span>
                        <div>
                            <h3 class="font-semibold text-zinc-900">Private by design</h3>
                            <p class="mt-1.5 text-sm text-zinc-600">Photos are stored privately and only visible to the reporter and staff. Public figures never include names, addresses or photos.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-zinc-100">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-5 py-8 text-sm text-zinc-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} {{ config('app.name') }} · {{ config('wastewise.community') }}</p>
            <p>WasteWise Management Hackathon 2026</p>
        </div>
    </footer>
</body>
</html>
