<x-app-layout title="reporting">
    <div class="space-y-6">

        <!-- Report Statistics -->
        <div class="grid grid-cols-2 gap-4">

            <div class="bg-white rounded-2xl shadow-sm p-5">
                <h3 class="text-gray-500 text-sm">
                    Active Reports Filed
                </h3>

                <p class="text-3xl font-bold text-green-900 mt-2">
                    5
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-5">
                <h3 class="text-gray-500 text-sm">
                    Total Reports Resolved
                </h3>

                <p class="text-3xl font-bold text-green-900 mt-2">
                    0
                </p>
            </div>

        </div>

        <!-- Make New Report Button -->
        <a href="{{ route('report.create') }}"
           class="block bg-green-700 hover:bg-green-800 text-white text-center font-semibold rounded-xl p-4">

            + Make New Report

        </a>

        <!-- Reports Table -->
        <x-recent-reports />

    </div>
</x-app-layout>