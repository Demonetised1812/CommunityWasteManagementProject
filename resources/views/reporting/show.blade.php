<x-app-layout :title="$report->reference">
    <x-page-header :title="$report->category_label" :eyebrow="$report->reference" :back="route('report.index')"
        :description="'Block '.$report->block_number.($report->location_detail ? ' · '.$report->location_detail : '')">
        <x-slot:actions>
            <x-status-badge :status="$report->status" class="px-3 py-1 text-sm" />
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
        <div class="flex flex-col gap-6">
            <section class="card">
                <div class="card-body">
                    <h2 class="text-xs font-semibold tracking-wider text-zinc-400 uppercase">Description</h2>
                    <p class="mt-2 text-[0.95rem] leading-relaxed whitespace-pre-line text-zinc-800">{{ $report->description }}</p>
                </div>
                @if ($report->photos->isNotEmpty())
                    <div class="border-t border-zinc-100 p-5">
                        <h2 class="text-xs font-semibold tracking-wider text-zinc-400 uppercase">Photos</h2>
                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($report->photos as $photo)
                                <a href="{{ route('photos.report', $photo) }}" target="_blank" class="block aspect-[4/3] overflow-hidden rounded-xl border border-zinc-200 bg-zinc-100">
                                    <img src="{{ route('photos.report', $photo) }}" alt="Photo {{ $loop->iteration }} of the reported waste" loading="lazy" class="size-full object-cover transition hover:scale-[1.02]">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
                <dl class="grid grid-cols-2 gap-px border-t border-zinc-100 bg-zinc-100 sm:grid-cols-3 [&>div:last-child]:col-span-2 sm:[&>div:last-child]:col-span-1">
                    <div class="bg-white p-4"><dt class="text-xs text-zinc-500">Filed</dt><dd class="mt-1 text-sm font-medium text-zinc-900">{{ $report->created_at->format('j M Y, g:i a') }}</dd></div>
                    <div class="bg-white p-4"><dt class="text-xs text-zinc-500">Handled by</dt><dd class="mt-1 text-sm font-medium text-zinc-900">{{ $report->assignee?->name ?? 'Not assigned yet' }}</dd></div>
                    <div class="bg-white p-4"><dt class="text-xs text-zinc-500">Resolved</dt><dd class="mt-1 text-sm font-medium text-zinc-900">{{ $report->resolved_at?->format('j M Y, g:i a') ?? '—' }}</dd></div>
                </dl>
            </section>

            <section class="card" aria-labelledby="timeline-title">
                <header class="card-header"><h2 id="timeline-title" class="card-title">Status timeline</h2></header>
                <ol class="card-body">
                    @foreach ($report->statusUpdates as $update)
                        <li class="relative flex gap-4 pb-6 last:pb-0">
                            @unless ($loop->last)
                                <span class="absolute top-8 bottom-0 left-4 w-px bg-zinc-200" aria-hidden="true"></span>
                            @endunless
                            <span @class([
                                'relative grid size-8 shrink-0 place-items-center rounded-full ring-4 ring-white',
                                'bg-amber-100 text-amber-700' => $update->status === App\Enums\ReportStatus::Pending,
                                'bg-sky-100 text-sky-700' => $update->status === App\Enums\ReportStatus::InProgress,
                                'bg-brand-100 text-brand-700' => $update->status === App\Enums\ReportStatus::Resolved,
                            ])>
                                <x-icon :name="match ($update->status) { App\Enums\ReportStatus::Pending => 'report', App\Enums\ReportStatus::InProgress => 'bin', App\Enums\ReportStatus::Resolved => 'check' }" class="size-4" />
                            </span>
                            <div class="min-w-0 flex-1 pt-1">
                                <p class="text-sm">
                                    <span class="font-semibold text-zinc-900">{{ $update->status->label() }}</span>
                                    <span class="text-zinc-500">· {{ $update->user?->name ?? 'Resident' }}{{ $update->user?->isStaff() ? ' ('.$update->user->role->label().')' : '' }}</span>
                                </p>
                                @if ($update->note)
                                    <p class="mt-1 text-sm text-zinc-600">{{ $update->note }}</p>
                                @endif
                                <p class="mt-1 text-xs text-zinc-400" title="{{ $update->created_at->format('j M Y, g:i a') }}">{{ $update->created_at->diffForHumans() }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <aside @class(["flex flex-col gap-4 lg:sticky lg:top-10 lg:self-start", "order-first lg:order-none" => auth()->user()->can("updateStatus", $report)])>
            @can('updateStatus', $report)
                <form method="POST" action="{{ route('report.status', $report) }}" class="card">
                    @csrf
                    @method('PATCH')
                    <header class="card-header"><h2 class="card-title">Update status</h2></header>
                    <div class="card-body space-y-4">
                        <fieldset class="grid gap-2">
                            <legend class="sr-only">New status</legend>
                            @foreach (App\Enums\ReportStatus::cases() as $case)
                                <label class="choice">
                                    <input type="radio" name="status" value="{{ $case->value }}" @checked(old('status', $report->status === App\Enums\ReportStatus::Pending ? 'in_progress' : ($report->status === App\Enums\ReportStatus::InProgress ? 'resolved' : $report->status->value)) === $case->value)>
                                    <span class="badge-dot size-2 {{ ['amber' => 'text-amber-500', 'sky' => 'text-sky-500', 'emerald' => 'text-brand-500'][$case->tone()] }}"></span>
                                    {{ $case->label() }}
                                    @if ($report->status === $case)<span class="ml-auto text-xs font-normal text-zinc-400">current</span>@endif
                                </label>
                            @endforeach
                        </fieldset>
                        <x-field name="note" label="Note for the resident" optional>
                            <textarea id="note" name="note" rows="3" maxlength="500" placeholder="e.g. Crew dispatched, ETA 30 minutes" class="input resize-y">{{ old('note') }}</textarea>
                        </x-field>
                        <button class="btn btn-primary w-full">Save update</button>
                    </div>
                </form>
                <div class="card p-5 text-sm">
                    <h2 class="text-xs font-semibold tracking-wider text-zinc-400 uppercase">Reported by</h2>
                    <p class="mt-2 font-medium text-zinc-900">{{ $report->user?->name }}</p>
                    <p class="text-zinc-500">{{ $report->user?->household_label }}</p>
                </div>
            @else
                <div class="card p-5">
                    <h2 class="card-title">Where it stands</h2>
                    <p class="mt-2 text-sm text-zinc-600">
                        @switch($report->status)
                            @case(App\Enums\ReportStatus::Pending) Your report is in the queue. The cleaning crew will pick it up soon. @break
                            @case(App\Enums\ReportStatus::InProgress) The crew is working on it. You'll see a note here when it's done. @break
                            @case(App\Enums\ReportStatus::Resolved) Resolved — thank you for helping keep {{ config('wastewise.community') }} clean! @break
                        @endswitch
                    </p>
                    @php($step = ['pending' => 1, 'in_progress' => 2, 'resolved' => 3][$report->status->value])
                    <div class="mt-4 flex gap-1.5" aria-hidden="true">
                        @foreach (range(1, 3) as $i)
                            <span @class(['h-1.5 flex-1 rounded-full', 'bg-brand-500' => $i <= $step, 'bg-zinc-200' => $i > $step])></span>
                        @endforeach
                    </div>
                </div>
                @can('delete', $report)
                    <form method="POST" action="{{ route('report.destroy', $report) }}" data-confirm="Withdraw this report? This cannot be undone.">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger w-full"><x-icon name="trash" /> Withdraw report</button>
                    </form>
                @endcan
            @endcan
        </aside>
    </div>
</x-app-layout>
