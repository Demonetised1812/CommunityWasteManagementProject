<x-app-layout title="home">
    <div class="max-w-5xl mx-auto space-y-6">

        <!-- Welcome Message -->
        <div>
            <h2 class="text-xl sm:text-3xl font-bold text-green-900">
                Welcome back, A-12!
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Here's your recycling progress.
            </p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 gap-4">

            <!-- Total Recycled -->
            <div class="bg-white rounded-2xl shadow-sm p-4 sm:p-6">

                <h3 class="text-sm sm:text-base text-gray-500">
                    Total Recycled
                </h3>

                <p class="text-2xl sm:text-4xl font-bold text-green-900 mt-3">
                    24.5
                    <span class="text-sm font-medium">
                        kg
                    </span>
                </p>

            </div>

            <!-- Total Rewards -->
            <div class="bg-white rounded-2xl shadow-sm p-4 sm:p-6">

                <h3 class="text-sm sm:text-base text-gray-500">
                    Rewards
                </h3>

                <p class="text-2xl sm:text-4xl font-bold text-green-900 mt-3">
                    <span class="text-sm font-medium">
                        RM
                    </span>
                    12.50
                </p>

            </div>

        </div>

        <!-- Quick Action Buttons -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <!-- Recycle Button -->
            <a href="{{ route('recycling.create') }}"
               class="block w-full bg-green-700 hover:bg-green-800 text-white text-center font-semibold rounded-xl p-4 transition-colors">

                + Recycle

            </a>

            <!-- Report Button -->
            <a href="{{ route('report.create') }}"
               class="block w-full bg-white border border-green-700 hover:bg-green-100 text-green-700 text-center font-semibold rounded-xl p-4 transition-colors">

                + Report

            </a>

        </div>

        <div class="mt-8">

            <x-recent-reports :show-view-all="true" />

        </div>

    </div>
</x-app-layout>