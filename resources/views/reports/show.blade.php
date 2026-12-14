{{--
    One report: photos, details and its timeline.
    Cleaners and management also get the "Update status" panel, which sits
    first on phones so the crew can act without scrolling.
--}}
@php($canUpdate = auth()->user()->can('updateStatus', $report))

<x-app-layout :title="$report->reference">
    <x-page-header :title="$report->category_label" :back="route('report.index')">
        <x-slot:actions>
            <x-status-badge :status="$report->status" class="px-3 py-1 text-sm" />
        </x-slot:actions>
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-[1fr_20rem] lg:items-start">
        <div class="space-y-6">
            @if ($report->photos->isNotEmpty())
                <div class="-mx-4 flex snap-x snap-mandatory gap-2 overflow-x-auto px-4 sm:mx-0 sm:grid sm:grid-cols-3 sm:px-0">
                    @foreach ($report->photos as $photo)
                        <a href="{{ route('photos.report', $photo) }}" target="_blank" class="aspect-[4/3] w-4/5 shrink-0 snap-start overflow-hidden rounded-2xl bg-neutral-100 sm:w-auto">
                            <img src="{{ route('photos.report', $photo) }}" alt="{{ __('Photo :number of the reported waste', ['number' => $loop->iteration]) }}" loading="lazy" class="size-full object-cover">
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="card">
                <p class="p-5 text-neutral-800">{{ $report->description }}</p>
                <dl class="grid grid-cols-2 border-t border-neutral-100 text-sm sm:grid-cols-4">
                    @foreach ([
                        [__('Reference'), $report->reference],
                        [__('Location'), __('Block :block', ['block' => $report->block_number]).($report->location_detail ? ', '.$report->location_detail : '')],
                        [__('Reported'), $report->created_at->translatedFormat('j M, g:i a')],
                        [__('Handled by'), $report->assignee?->name ?? __('Not yet assigned')],
                    ] as [$label, $value])
                        <div class="border-neutral-100 p-4 odd:border-r nth-[n+3]:border-t sm:border-r sm:nth-[n+3]:border-t-0 sm:last:border-r-0">
                            <dt class="text-neutral-500">{{ $label }}</dt>
                            <dd class="mt-0.5 font-medium text-neutral-900">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <section>
                <h2 class="section-title mb-3">{{ __('Timeline') }}</h2>
                <ol class="card space-y-5 p-5">
                    @foreach ($report->statusUpdates->sortBy('id') as $update)
                        <li class="flex gap-3.5">
                            <span @class([
                                'mt-0.5 grid size-7 shrink-0 place-items-center rounded-full',
                                'bg-amber-100 text-amber-800' => $update->status === App\Enums\ReportStatus::Pending,
                                'bg-sky-100 text-sky-800' => $update->status === App\Enums\ReportStatus::InProgress,
                                'bg-lime-200 text-brand' => $update->status === App\Enums\ReportStatus::Resolved,
                            ])>
                                <x-icon :name="match ($update->status) { App\Enums\ReportStatus::Resolved => 'check', App\Enums\ReportStatus::InProgress => 'truck', default => 'report' }" class="size-3.5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-neutral-900">{{ $update->status->label() }}</p>
                                @if ($update->note)<p class="mt-0.5 text-neutral-700">{{ __($update->note) }}</p>@endif
                                <p class="mt-0.5 text-[13px] text-neutral-500">
                                    {{ $update->user?->role->isStaff() ? $update->user->name.' · ' : '' }}{{ $update->created_at->translatedFormat('j M, g:i a') }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>

        <aside @class(['space-y-4', 'order-first lg:order-none' => $canUpdate])>
            @if ($canUpdate)
                <form method="POST" action="{{ route('report.status', $report) }}" class="card space-y-4 p-5">
                    @csrf
                    @method('PATCH')
                    <h2 class="card-title">{{ __('Update status') }}</h2>
                    <div class="grid gap-2">
                        @foreach (App\Enums\ReportStatus::cases() as $option)
                            <label class="choice">
                                <input type="radio" name="status" value="{{ $option->value }}" @checked(old('status', $report->status->value) === $option->value)>
                                <x-status-badge :status="$option" />
                                <span class="text-neutral-600">{{ match ($option) { App\Enums\ReportStatus::Pending => __('Not started'), App\Enums\ReportStatus::InProgress => __('Crew is on it'), App\Enums\ReportStatus::Resolved => __('Cleared') } }}</span>
                            </label>
                        @endforeach
                    </div>
                    <x-field name="note" :label="__('Note for the resident')" optional>
                        <textarea id="note" name="note" rows="2" maxlength="500" placeholder="{{ __('e.g. Cleared and area swept') }}" class="input">{{ old('note') }}</textarea>
                    </x-field>
                    <button class="btn btn-primary btn-block">{{ __('Save update') }}</button>
                </form>
            @endif

            <div class="card p-5 text-sm">
                <h2 class="card-title">{{ __('Reported by') }}</h2>
                <p class="mt-1 text-neutral-600">
                    {{ $report->user_id === auth()->id() ? __('You') : $report->user->name }} · {{ $report->user->household_label }}
                </p>
            </div>

            @can('delete', $report)
                <form method="POST" action="{{ route('report.destroy', $report) }}" data-confirm="{{ __('Withdraw this report? The crew will no longer see it.') }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-block"><x-icon name="trash" /> {{ __('Withdraw report') }}</button>
                </form>
            @endcan
        </aside>
    </div>
</x-app-layout>
