<x-app-layout title="recycling">
    @php

        // Temporary material data (Database placeholders)
        $materials = [
            [
                'name' => 'Paper',
                'weight' => 5
            ],
            [
                'name' => 'Glass',
                'weight' => 1
            ],
            [
                'name' => 'Metal',
                'weight' => 2
            ]
        ];

        // Calculate total recycled weight
        $totalWeight = array_sum(array_column($materials, 'weight'));


        // Temporary recycling history (Database placeholders)
        $recyclingRecords = [
            [
                'date' => '2026-12-08',
                'material' => 'Paper',
                'weight' => 5,
                'status' => 'Verified'
            ],
            [
                'date' => '2026-12-06',
                'material' => 'Glass',
                'weight' => 1,
                'status' => 'Pending'
            ],
            [
                'date' => '2026-12-04',
                'material' => 'Metal',
                'weight' => 2,
                'status' => 'Verified'
            ]
        ];

    @endphp


    <div class="max-w-5xl mx-auto space-y-6">


        <!-- Total Recycled Materials -->
        <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-7">

            <div class="flex items-center justify-between mb-6">

                <h2 class="text-xl sm:text-2xl font-bold text-green-900">
                    Total Recycled Materials
                </h2>

                <span class="text-sm font-semibold text-green-700">
                    {{ number_format($totalWeight, 1) }} kg
                </span>

            </div>


            <!-- Material Breakdown -->
            <div class="space-y-6">

                @foreach($materials as $material)

                    @php

                        // Calculate percentage of total weight
                        $percentage = $totalWeight > 0
                            ? ($material['weight'] / $totalWeight) * 100
                            : 0;

                    @endphp


                    <div>

                        <!-- Material Name and Weight -->
                        <div class="flex justify-between items-center mb-2">

                            <span class="font-semibold text-gray-700">
                                {{ $material['name'] }}
                            </span>

                            <span class="text-sm font-medium text-gray-600">
                                {{ number_format($material['weight'], 1) }} kg
                                ({{ number_format($percentage, 1) }}%)
                            </span>

                        </div>


                        <!-- Percentage Bar -->
                        <div class="w-full bg-gray-200 rounded-full h-3">

                            <div
                                class="bg-green-600 h-3 rounded-full transition-all duration-500"
                                style="width: {{ $percentage }}%">
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>



        <!-- Recycle Button -->
        <a href="{{ route('recycling.create') }}"
           class="block w-full bg-green-700 hover:bg-green-800 text-white text-center font-semibold rounded-xl p-4 transition-colors">

            + Recycle

        </a>



        <!-- Recently Recycled Table -->
        <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-7">

            <h2 class="text-xl sm:text-2xl font-bold text-green-900 mb-5">
                Recently Recycled
            </h2>


            <div class="overflow-x-auto">

                <table class="w-full min-w-[500px] text-sm text-left">


                    <!-- Table Header -->
                    <thead class="bg-green-50 text-green-900">

                        <tr>

                            <th class="px-4 py-3 font-semibold">
                                Date
                            </th>

                            <th class="px-4 py-3 font-semibold">
                                Material
                            </th>

                            <th class="px-4 py-3 font-semibold">
                                Weight (kg)
                            </th>

                            <th class="px-4 py-3 font-semibold">
                                Status
                            </th>

                        </tr>

                    </thead>



                    <!-- Table Body -->
                    <tbody class="divide-y divide-gray-100">

                        @forelse($recyclingRecords as $record)

                            <tr class="hover:bg-green-50 transition-colors">

                                <!-- Date -->
                                <td class="px-4 py-4 text-gray-600 whitespace-nowrap">

                                    {{ \Illuminate\Support\Carbon::parse($record['date'])->format('d M Y') }}

                                </td>


                                <!-- Material -->
                                <td class="px-4 py-4 text-gray-700">

                                    {{ $record['material'] }}

                                </td>


                                <!-- Weight -->
                                <td class="px-4 py-4 text-gray-700">

                                    {{ number_format($record['weight'], 1) }}

                                </td>


                                <!-- Status -->
                                <td class="px-4 py-4 whitespace-nowrap">

                                    <span @class([

                                        'inline-flex rounded-full px-3 py-1 text-xs font-semibold',

                                        'bg-green-100 text-green-800' => $record['status'] === 'Verified',

                                        'bg-yellow-100 text-yellow-800' => $record['status'] === 'Pending',

                                        'bg-blue-100 text-blue-800' => $record['status'] === 'In Progress'

                                    ])>

                                        {{ $record['status'] }}

                                    </span>

                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td colspan="4" class="text-center py-8 text-gray-500">

                                    No recycling records found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


    </div>
</x-app-layout>