@props([
    'reports' => null,
    'showViewAll' => false
])

@php
    // Temporary placeholder data
    $reports ??= [
        [
            'created_at' => '2026-12-08',
            'description' => 'Illegal dumping near Block A',
            'status' => 'Pending'
        ],
        [
            'created_at' => '2026-12-06',
            'description' => 'Overflowing rubbish bin',
            'status' => 'Resolved'
        ],
        [
            'created_at' => '2026-12-04',
            'description' => 'Uncollected waste',
            'status' => 'In Progress'
        ]
    ];
@endphp


<div class="bg-white rounded-2xl shadow-sm p-4 sm:p-6">

    <!-- Table Heading -->
    <div class="flex items-center justify-between mb-5">

        <h2 class="text-lg sm:text-xl font-bold text-green-900">
            Recent Reports
        </h2>

        @if($showViewAll)
            <a href="{{ route('report.index') }}"
               class="text-sm text-green-700 font-semibold hover:underline">

                View All

            </a>
        @endif

    </div>


    <!-- Responsive Table -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[480px] text-sm text-left">

            <!-- Table Header -->
            <thead class="bg-green-50 text-green-900">

                <tr>

                    <th class="px-4 py-3 font-semibold">
                        Date
                    </th>

                    <th class="px-4 py-3 font-semibold">
                        Report Information
                    </th>

                    <th class="px-4 py-3 font-semibold">
                        Status
                    </th>

                </tr>

            </thead>


            <!-- Table Body -->
            <tbody class="divide-y divide-gray-100">

                @forelse($reports as $report)

                    @php
                        $status = strtolower(data_get($report, 'status', 'pending'));
                    @endphp

                    <tr class="hover:bg-green-50 transition-colors">

                        <!-- Date -->
                        <td class="px-4 py-4 text-gray-600 whitespace-nowrap">

                            {{ data_get($report, 'created_at')
                                ? \Illuminate\Support\Carbon::parse(data_get($report, 'created_at'))->format('d M Y')
                                : '-' }}

                        </td>


                        <!-- Report Information -->
                        <td class="px-4 py-4 text-gray-700">

                            {{ data_get($report, 'description', 'No description') }}

                        </td>


                        <!-- Status -->
                        <td class="px-4 py-4 whitespace-nowrap">

                            <span @class([
                                'inline-flex rounded-full px-3 py-1 text-xs font-semibold',

                                'bg-yellow-100 text-yellow-800' => $status === 'pending',

                                'bg-blue-100 text-blue-800' => in_array($status, ['in progress', 'in_progress']),

                                'bg-green-100 text-green-800' => $status === 'resolved',

                                'bg-gray-100 text-gray-700' => !in_array($status, ['pending', 'in progress', 'in_progress', 'resolved'])
                            ])>

                                {{ ucfirst(str_replace('_', ' ', $status)) }}

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center py-8 text-gray-500">
                            No reports submitted yet.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>