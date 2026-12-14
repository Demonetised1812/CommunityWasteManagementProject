<x-app-layout title="Can I recycle this?">
    <x-page-header title="Can I recycle this?" eyebrow="Recycling guide"
        :description="'Describe an item and we\'ll match it to the '.config('wastewise.community').' accepted-materials list.'">
        <x-slot:actions>
            @can('manage', App\Models\GuideItem::class)
                <a href="{{ route('admin.guide-items.index') }}" class="btn btn-secondary"><x-icon name="pencil" /> Edit list</a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <section class="card relative overflow-hidden p-5 sm:p-6">
        <div class="absolute -top-24 -right-24 size-72 rounded-full bg-violet-100/50 blur-3xl"></div>
        <form method="GET" action="{{ route('recycling.guide') }}" class="relative">
            <label for="q" class="label">What are you throwing away?</label>
            <div class="flex flex-col gap-2 sm:flex-row">
                <div class="relative flex-1">
                    <x-icon name="sparkles" class="pointer-events-none absolute top-1/2 left-3.5 size-5 -translate-y-1/2 text-violet-500" />
                    <input id="q" name="q" type="text" value="{{ $query }}" maxlength="120" required placeholder="e.g. empty drink can" autocomplete="off" class="input py-3 pl-11 text-base" autofocus>
                </div>
                <button class="btn btn-dark btn-lg">Check item</button>
            </div>
            <p class="mt-2 flex items-center gap-1.5 text-xs text-zinc-500">
                <x-icon name="lock" class="size-3.5" /> Only your item description is used to find a match — never your account, household or photos.
            </p>
            @unless ($query)
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach (['empty drink can', 'pizza box', 'old phone charger', 'plastic bag', 'jam jar'] as $example)
                        <a href="{{ route('recycling.guide', ['q' => $example]) }}" class="rounded-full border border-zinc-200 bg-white px-3 py-1 text-xs font-medium text-zinc-600 transition hover:border-violet-300 hover:text-violet-700">{{ $example }}</a>
                    @endforeach
                </div>
            @endunless
        </form>

        @if ($result)
            <div class="relative mt-6 border-t border-zinc-100 pt-6" aria-live="polite">
                @if ($result->isMatched())
                    @php($item = $result->item)
                    <div @class(['rounded-2xl p-5 ring-1', 'bg-brand-50/60 ring-brand-200' => $item->accepted, 'bg-rose-50/60 ring-rose-200' => ! $item->accepted])>
                        <div class="flex items-start gap-4">
                            <span @class(['icon-tile size-12', 'bg-brand-600 text-white' => $item->accepted, 'bg-rose-600 text-white' => ! $item->accepted])>
                                <x-icon :name="$item->accepted ? 'check' : 'x'" class="size-6" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p @class(['text-xs font-semibold tracking-wider uppercase', 'text-brand-700' => $item->accepted, 'text-rose-700' => ! $item->accepted])>
                                    {{ $item->accepted ? 'Yes, we collect this' : 'Not accepted here' }}
                                </p>
                                <h2 class="mt-1 text-xl font-semibold tracking-tight text-zinc-900">{{ $item->name }}</h2>
                                <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <div class="rounded-xl bg-white p-4 ring-1 ring-zinc-200/70">
                                        <dt class="flex items-center gap-1.5 text-xs font-medium text-zinc-500"><x-icon name="bin" class="size-3.5" /> Where it goes</dt>
                                        <dd class="mt-1 font-semibold text-zinc-900">{{ $item->bin }}</dd>
                                    </div>
                                    <div class="rounded-xl bg-white p-4 ring-1 ring-zinc-200/70">
                                        <dt class="flex items-center gap-1.5 text-xs font-medium text-zinc-500"><x-icon name="check-circle" class="size-3.5" /> How to prepare it</dt>
                                        <dd class="mt-1 text-sm text-zinc-800">{{ $item->preparation }}</dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>
                @elseif ($result->isAmbiguous())
                    <div class="rounded-2xl bg-amber-50/70 p-5 ring-1 ring-amber-200">
                        <p class="text-xs font-semibold tracking-wider text-amber-700 uppercase">A few possible matches</p>
                        <h2 class="mt-1 font-semibold text-zinc-900">Which of these is closest to “{{ $result->query }}”?</h2>
                        <div class="mt-4 grid gap-2 sm:grid-cols-3">
                            @foreach ($result->candidates as $candidate)
                                <a href="{{ route('recycling.guide', ['q' => $candidate->name]) }}" class="rounded-xl bg-white p-3.5 ring-1 ring-zinc-200 transition hover:ring-amber-300">
                                    <span class="block text-sm font-semibold text-zinc-900">{{ $candidate->name }}</span>
                                    <span class="mt-0.5 block text-xs text-zinc-500">{{ $candidate->accepted ? $candidate->bin : 'Not accepted' }}</span>
                                </a>
                            @endforeach
                        </div>
                        <p class="mt-3 text-xs text-amber-800">Still unsure? Check with the recycling contact at the collection point before dropping it off.</p>
                    </div>
                @else
                    <div class="rounded-2xl bg-zinc-50 p-5 ring-1 ring-zinc-200">
                        <p class="text-xs font-semibold tracking-wider text-zinc-500 uppercase">No clear match</p>
                        <h2 class="mt-1 font-semibold text-zinc-900">We couldn't find “{{ $result->query }}” on our list.</h2>
                        <p class="mt-1.5 text-sm text-zinc-600">Please check with the recycling contact before putting it in a recycling bin — or browse the full list below.</p>
                    </div>
                @endif

                <p class="mt-3 flex items-center gap-1.5 text-xs text-zinc-400">
                    @if ($result->usedAi)
                        <x-icon name="sparkles" class="size-3.5" /> Matched with AI against the saved list. Instructions come from the list, not the AI.
                    @elseif ($result->aiUnavailable)
                        <x-icon name="alert" class="size-3.5 text-amber-500" /> The AI service is unavailable right now, so we used keyword matching.
                    @else
                        <x-icon name="search" class="size-3.5" /> Matched by keywords against the saved list.
                    @endif
                </p>
            </div>
        @endif
    </section>

    <section class="mt-8" aria-labelledby="browse-title">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 id="browse-title" class="text-lg font-semibold tracking-tight text-zinc-900">Browse the full list</h2>
                <p class="text-sm text-zinc-500">Always available, even when the AI is offline.</p>
            </div>
            @if (config('wastewise.demo_mode'))
                <span class="badge badge-amber"><span class="badge-dot"></span> Sample list · pending partner agreement</span>
            @endif
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($items as $material => $group)
                <details class="card group overflow-hidden" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 [&::-webkit-details-marker]:hidden">
                        <span class="font-semibold text-zinc-900">{{ $material }} <span class="ml-1 text-sm font-normal text-zinc-400">{{ $group->count() }}</span></span>
                        <x-icon name="chevron-right" class="size-4 text-zinc-400 transition group-open:rotate-90" />
                    </summary>
                    <ul class="divide-y divide-zinc-100 border-t border-zinc-100">
                        @foreach ($group as $item)
                            <li class="flex gap-3 px-5 py-3">
                                <x-icon :name="$item->accepted ? 'check-circle' : 'x-circle'" @class(['mt-0.5 size-4', 'text-brand-600' => $item->accepted, 'text-rose-500' => ! $item->accepted]) />
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-zinc-900">{{ $item->name }} <span class="font-normal text-zinc-400">· {{ $item->bin }}</span></p>
                                    <p class="mt-0.5 text-xs text-zinc-500">{{ $item->preparation }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endforeach
        </div>
    </section>
</x-app-layout>
