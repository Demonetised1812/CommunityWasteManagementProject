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
        <button
            type="button"
            onclick="document.getElementById('recyclingModal').showModal()"
            class="w-full bg-green-700 hover:bg-green-800 text-white text-center font-semibold rounded-xl p-4 transition-colors">

            + Recycle

        </button>

        <!-- Recycling Modal -->
        <dialog id="recyclingModal"
            class="m-auto w-[calc(100%-2rem)] max-w-lg max-h-[90dvh] rounded-2xl p-0 shadow-xl backdrop:bg-black/50">

            <div class="bg-white rounded-2xl p-5 sm:p-7 max-h-[90dvh] overflow-y-auto">


                <!-- Modal Heading -->
                <div class="flex justify-between items-center mb-6">

                    <h2 class="text-xl sm:text-2xl font-bold text-green-900">
                        Recycle Materials
                    </h2>

                    <button
                        type="button"
                        onclick="document.getElementById('recyclingModal').close()"
                        class="text-gray-500 hover:text-red-600 text-2xl font-bold">

                        &times;

                    </button>

                </div>


                <!-- Recycling Form -->
                <form id="recyclingForm"
                    class="space-y-6"
                    action="{{ route('recycling.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <!-- Material Type -->
                    <div>

                        <label for="material_type"
                            class="block font-semibold text-gray-700 mb-2">

                            Type of Material

                        </label>

                        <select
                            id="material_type"
                            name="material_type"
                            required
                            class="w-full border border-gray-300 rounded-lg p-3 bg-white focus:outline-none focus:ring-2 focus:ring-green-500">

                            <option value="" disabled selected>
                                Select material
                            </option>

                            @php
                                $materialTypes = ['Paper', 'Glass', 'Metal'];
                            @endphp

                            @foreach($materialTypes as $material)

                                <option value="{{ $material }}">
                                    {{ $material }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    <!-- Total Weight -->
                    <div>

                        <label for="weight"
                            class="block font-semibold text-gray-700 mb-2">

                            Total Weight

                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                id="weight"
                                name="weight_kg"
                                min="0.01"
                                step="0.01"
                                placeholder="Enter total weight"
                                required
                                class="w-full border border-gray-300 rounded-lg p-3 pr-12 focus:outline-none focus:ring-2 focus:ring-green-500">

                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500">
                                kg
                            </span>

                        </div>

                    </div>


                    <!-- Upload Photos -->
                    <div>

                        <label class="block font-semibold text-gray-700 mb-3">

                            Upload Photos

                        </label>


                        <!-- Hidden File Input -->
                        <input
                            type="file"
                            id="recyclingPhotos"
                            name="photos[]"
                            accept="image/*"
                            multiple
                            class="hidden">


                        <!-- Upload Button -->
                        <button
                            type="button"
                            id="addRecyclingPhotos"
                            class="w-full border-2 border-dashed border-green-600 text-green-700 hover:bg-green-50 rounded-xl p-5 font-semibold transition-colors">

                            + Take / Upload Photos

                        </button>


                        <!-- Photo Preview -->
                        <div
                            id="recyclingPhotoPreview"
                            class="grid grid-cols-3 gap-3 mt-4">

                        </div>


                        <!-- Add More Photos -->
                        <button
                            type="button"
                            id="addMoreRecyclingPhotos"
                            class="hidden mt-4 text-green-700 font-semibold hover:underline">

                            + Add More Photos

                        </button>

                    </div>


                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold rounded-xl p-4 transition-colors">

                        Submit

                    </button>


                </form>

            </div>

        </dialog>

        <dialog id="recyclingSuccessModal"
            aria-labelledby="recyclingSuccessTitle"
            aria-describedby="recyclingSuccessMessage"
            class="m-auto w-[calc(100%-2rem)] max-w-60 rounded-3xl p-5 text-center shadow-xl backdrop:bg-black/50">

            <div class="flex flex-col items-center gap-3">
                <svg aria-hidden="true" viewBox="0 0 64 64" class="size-20 text-green-700">
                    <circle cx="32" cy="32" r="29" fill="none" stroke="currentColor" stroke-width="3" />
                    <path d="m18 33 9 9 20-21" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                </svg>

                <h2 id="recyclingSuccessTitle" class="text-xl font-semibold text-green-700">
                    Thank You!
                </h2>

                <p id="recyclingSuccessMessage" class="text-sm text-gray-700">
                    Your recycling submission has been submitted successfully.
                </p>

                <button
                    type="button"
                    autofocus
                    onclick="document.getElementById('recyclingSuccessModal').close()"
                    class="mt-1 rounded-sm bg-green-700 px-3 py-1 text-sm text-white hover:bg-green-800">
                    OK
                </button>
            </div>

        </dialog>



        <!-- Recently Recycled Table -->
        <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-7">

            <h2 class="text-xl sm:text-2xl font-bold text-green-900 mb-5">
                Recently Recycled
            </h2>


            <div class="overflow-x-auto">

                <table class="w-full min-w-500px text-sm text-left">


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

    <script>

        // Get HTML elements
        const recyclingModal = document.getElementById('recyclingModal');
        const recyclingSuccessModal = document.getElementById('recyclingSuccessModal');
        const recyclingForm = document.getElementById('recyclingForm');
        const recyclingPhotoInput = document.getElementById('recyclingPhotos');
        const recyclingPhotoPreview = document.getElementById('recyclingPhotoPreview');
        const addRecyclingPhotos = document.getElementById('addRecyclingPhotos');
        const addMoreRecyclingPhotos = document.getElementById('addMoreRecyclingPhotos');

        recyclingForm.addEventListener('submit', function (event) {
            recyclingModal.close();
            recyclingSuccessModal.showModal();
        });


        // Store selected photos
        let recyclingSelectedFiles = [];
        let recyclingObjectUrls = [];


        // Open photo selector
        addRecyclingPhotos.addEventListener('click', function () {
            recyclingPhotoInput.click();
        });


        // Open photo selector to add more photos
        addMoreRecyclingPhotos.addEventListener('click', function () {
            recyclingPhotoInput.click();
        });


        // Update the file input
        function updateRecyclingFiles() {

            const dataTransfer = new DataTransfer();

            recyclingSelectedFiles.forEach(function (file) {
                dataTransfer.items.add(file);
            });

            recyclingPhotoInput.files = dataTransfer.files;

        }


        // Display selected photos
        function displayRecyclingPhotos() {

            // Remove previous preview URLs
            recyclingObjectUrls.forEach(function (url) {
                URL.revokeObjectURL(url);
            });

            recyclingObjectUrls = [];
            recyclingPhotoPreview.innerHTML = '';


            recyclingSelectedFiles.forEach(function (file, index) {

                const imageURL = URL.createObjectURL(file);

                recyclingObjectUrls.push(imageURL);


                // Photo container
                const container = document.createElement('div');

                container.className = 'relative aspect-square';


                // Preview image
                const image = document.createElement('img');

                image.src = imageURL;
                image.alt = 'Recycling proof photo';
                image.className = 'w-full h-full object-cover rounded-lg';


                // Remove photo button
                const removeButton = document.createElement('button');

                removeButton.type = 'button';
                removeButton.innerHTML = '&times;';
                removeButton.setAttribute('aria-label', 'Remove photo');
                removeButton.className = 'absolute -top-2 -right-2 bg-red-600 text-white w-7 h-7 rounded-full font-bold';


                // Remove selected photo
                removeButton.addEventListener('click', function () {

                    recyclingSelectedFiles.splice(index, 1);

                    updateRecyclingFiles();
                    displayRecyclingPhotos();

                });


                container.appendChild(image);
                container.appendChild(removeButton);

                recyclingPhotoPreview.appendChild(container);

            });


            // Show Add More button when photos exist
            addMoreRecyclingPhotos.classList.toggle(
                'hidden',
                recyclingSelectedFiles.length === 0
            );

        }


        // Handle selected photos
        recyclingPhotoInput.addEventListener('change', function (event) {

            const files = Array.from(event.target.files);

            files.forEach(function (file) {

                if (file.type.startsWith('image/')) {
                    recyclingSelectedFiles.push(file);
                }

            });

            updateRecyclingFiles();
            displayRecyclingPhotos();

        });


        // Close modal when clicking outside
        recyclingModal.addEventListener('click', function (event) {

            if (event.target === recyclingModal) {
                recyclingModal.close();
            }

        });

    </script>
</x-app-layout>