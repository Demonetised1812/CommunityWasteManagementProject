@php
    $demo = require resource_path('views/preview-data.php');
    $records = collect($demo['recycling']);
    $verified = $records->where('status', 'Verified');
    $pending = $records->where('status', 'Pending');
@endphp

<x-app-layout title="Recycling">
    <x-page-heading title="Recycling" description="Keep track of your material drop-offs and their verification status.">
        <x-slot:actions>
            <button type="button" class="button button-primary" data-dialog-open="new-recycling">
                <x-icon name="plus" /> Log recycling
            </button>
        </x-slot:actions>
    </x-page-heading>

    <section class="metrics" aria-label="Recycling totals">
        <x-metric label="Verified recycling" :value="number_format($verified->sum('weight'), 1)" unit="kg" caption="Confirmed drop-off weight" icon="check" />
        <x-metric label="Awaiting verification" :value="number_format($pending->sum('weight'), 1)" unit="kg" caption="Pending drop-off weight" icon="clock" tone="amber" />
        <x-metric label="Reward balance" :value="'RM '.number_format($demo['reward'], 2)" caption="Sample household balance" icon="wallet" tone="violet" />
    </section>

    <x-material-breakdown :records="$records" />

    <section class="surface" aria-labelledby="drop-off-history">
        <div class="panel-heading">
            <div>
                <h2 id="drop-off-history">Drop-off history</h2>
                <p>Materials logged by your household</p>
            </div>
        </div>
        <table class="records-table">
            <thead>
                <tr>
                    <th scope="col">Material</th>
                    <th scope="col" class="record-date">Drop-off date</th>
                    <th scope="col">Weight</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    @php($dropOffDate = \Illuminate\Support\Carbon::parse($record['date'])->format('d M Y'))
                    <tr>
                        <td>
                            <span class="record-name">{{ $record['material'] }}</span>
                            <span class="record-date-mobile">{{ $dropOffDate }}</span>
                        </td>
                        <td class="record-date">{{ $dropOffDate }}</td>
                        <td class="weight-cell">{{ number_format($record['weight'], 1) }} kg</td>
                        <td><x-status :label="$record['status']" /></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="table-empty">No drop-offs recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <x-workflow-preview type="recycling" />
</x-app-layout>
