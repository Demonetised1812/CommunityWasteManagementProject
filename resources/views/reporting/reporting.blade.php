<x-app-layout title="Reports">

    <div class="max-w-5xl mx-auto space-y-6">

        <!-- Report Statistics -->
        <div class="grid grid-cols-2 gap-4">

            <!-- Active Reports -->
            <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-6">

                <h3 class="text-sm sm:text-base text-gray-500">
                    Active Reports Filed
                </h3>

                <p class="text-3xl sm:text-4xl font-bold text-green-900 mt-3">
                    5
                </p>

            </div>


            <!-- Resolved Reports -->
            <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-6">

                <h3 class="text-sm sm:text-base text-gray-500">
                    Total Reports Resolved
                </h3>

                <p class="text-3xl sm:text-4xl font-bold text-green-900 mt-3">
                    0
                </p>

            </div>

        </div>


        <!-- Make New Report Button -->
        <button
            type="button"
            onclick="document.getElementById('reportModal').showModal()"
            class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold rounded-xl p-4 transition-colors">

            + Make New Report

        </button>


        <!-- Recent Reports -->
        <x-recent-reports />


        <!-- Report Modal -->
        <dialog id="reportModal"
            class="m-auto w-[calc(100%-2rem)] max-w-lg max-h-[90dvh] rounded-2xl p-0 shadow-xl backdrop:bg-black/50">

            <div class="bg-white rounded-2xl p-5 sm:p-7 max-h-[90dvh] overflow-y-auto">


                <!-- Modal Heading -->
                <div class="flex justify-between items-center mb-6">

                    <h2 class="text-xl sm:text-2xl font-bold text-green-900">
                        Make a New Report
                    </h2>

                    <button
                        type="button"
                        onclick="document.getElementById('reportModal').close()"
                        class="text-gray-500 hover:text-red-600 text-2xl font-bold">

                        &times;

                    </button>

                </div>


                <!-- Report Form -->
                <form id="reportForm" 
                    class="space-y-6"
                    action="{{ route('report.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <!-- Block Number -->
                    <div>

                        <label for="block_number"
                            class="block font-semibold text-gray-700 mb-2">

                            Block Number

                        </label>

                        <select
                            id="block_number"
                            name="block_number"
                            required
                            class="w-full border border-gray-300 rounded-lg p-3 bg-white focus:outline-none focus:ring-2 focus:ring-green-500">

                            <option value="" disabled selected>
                                Select your block
                            </option>

                            @for($i = 1; $i <= 10; $i++)

                                <option value="{{ $i }}">
                                    Block {{ $i }}
                                </option>

                            @endfor

                        </select>

                    </div>


                    <!-- Comments -->
                    <div>

                        <label for="comments"
                            class="block font-semibold text-gray-700 mb-2">

                            Comments

                        </label>

                        <textarea
                            id="comments"
                            name="comments"
                            rows="5"
                            placeholder="Describe the issue and its location..."
                            required
                            class="w-full border border-gray-300 rounded-lg p-3 resize-none focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>

                    </div>


                    <!-- Photo Upload -->
                    <div>

                        <label class="block font-semibold text-gray-700 mb-3">

                            Upload Photos

                        </label>


                        <!-- Hidden File Input -->
                        <input
                            type="file"
                            id="reportPhotos"
                            name="photos[]"
                            accept="image/*"
                            multiple
                            class="hidden">


                        <!-- Upload Button -->
                        <button
                            type="button"
                            id="addPhotosButton"
                            class="w-full border-2 border-dashed border-green-600 text-green-700 hover:bg-green-50 rounded-xl p-5 font-semibold transition-colors">

                            + Take / Upload Photos

                        </button>


                        <!-- Photo Preview Grid -->
                        <div
                            id="photoPreview"
                            class="grid grid-cols-3 gap-3 mt-4">

                        </div>


                        <!-- Add More Photos Button -->
                        <button
                            type="button"
                            id="addMorePhotosButton"
                            class="hidden mt-4 text-green-700 font-semibold hover:underline">

                            + Add More Photos

                        </button>

                    </div>


                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-green-700 hover:bg-green-800 text-white font-semibold rounded-xl p-4 transition-colors">

                        Submit Report

                    </button>


                </form>

            </div>

        </dialog>

        <dialog id="reportSuccessModal"
            aria-labelledby="reportSuccessTitle"
            aria-describedby="reportSuccessMessage"
            class="m-auto w-[calc(100%-2rem)] max-w-60 rounded-3xl p-5 text-center shadow-xl backdrop:bg-black/50">

            <div class="flex flex-col items-center gap-3">
                <svg aria-hidden="true" viewBox="0 0 64 64" class="size-20 text-green-700">
                    <circle cx="32" cy="32" r="29" fill="none" stroke="currentColor" stroke-width="3" />
                    <path d="m18 33 9 9 20-21" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                </svg>

                <h2 id="reportSuccessTitle" class="text-xl font-semibold text-green-700">
                    Thank You!
                </h2>

                <p id="reportSuccessMessage" class="text-sm text-gray-700">
                    Your report has been submitted successfully.
                </p>

                <button
                    type="button"
                    autofocus
                    onclick="document.getElementById('reportSuccessModal').close()"
                    class="mt-1 rounded-sm bg-green-700 px-3 py-1 text-sm text-white hover:bg-green-800">
                    OK
                </button>
            </div>

        </dialog>

    </div>


    <!-- JavaScript for Modal and Photo Upload -->
    <script>

        // Get HTML elements
        const reportModal = document.getElementById('reportModal');
        const reportSuccessModal = document.getElementById('reportSuccessModal');
        const reportForm = document.getElementById('reportForm');

        const photoInput = document.getElementById('reportPhotos');

        const photoPreview = document.getElementById('photoPreview');

        const addPhotosButton = document.getElementById('addPhotosButton');

        const addMorePhotosButton = document.getElementById('addMorePhotosButton');

        reportForm.addEventListener('submit', function (event) {
            reportModal.close();
            reportSuccessModal.showModal();
        });


        // Store selected photos
        let selectedFiles = [];

        let objectUrls = [];


        // Open photo selector
        addPhotosButton.addEventListener('click', function () {

            photoInput.click();

        });


        // Open photo selector when Add More is clicked
        addMorePhotosButton.addEventListener('click', function () {

            photoInput.click();

        });


        // Update the file input with selected photos
        function updateInputFiles() {

            const dataTransfer = new DataTransfer();

            selectedFiles.forEach(function (file) {

                dataTransfer.items.add(file);

            });

            photoInput.files = dataTransfer.files;

        }


        // Display selected photo previews
        function displayPhotos() {

            // Remove old preview URLs
            objectUrls.forEach(function (url) {

                URL.revokeObjectURL(url);

            });

            objectUrls = [];

            photoPreview.innerHTML = '';


            selectedFiles.forEach(function (file, index) {

                const imageURL = URL.createObjectURL(file);

                objectUrls.push(imageURL);


                // Photo container
                const container = document.createElement('div');

                container.className = 'relative aspect-square';


                // Image
                const image = document.createElement('img');

                image.src = imageURL;

                image.className = 'w-full h-full object-cover rounded-lg';


                // Remove button
                const removeButton = document.createElement('button');

                removeButton.type = 'button';

                removeButton.innerHTML = '&times;';

                removeButton.className = 'absolute -top-2 -right-2 bg-red-600 text-white w-7 h-7 rounded-full font-bold';


                // Remove selected photo
                removeButton.addEventListener('click', function () {

                    selectedFiles.splice(index, 1);

                    updateInputFiles();

                    displayPhotos();

                });


                container.appendChild(image);

                container.appendChild(removeButton);

                photoPreview.appendChild(container);

            });


            // Show Add More button if photos exist
            addMorePhotosButton.classList.toggle(
                'hidden',
                selectedFiles.length === 0
            );

        }


        // Handle photo selection
        photoInput.addEventListener('change', function (event) {

            const files = Array.from(event.target.files);


            files.forEach(function (file) {

                if (file.type.startsWith('image/')) {

                    selectedFiles.push(file);

                }

            });


            updateInputFiles();

            displayPhotos();

        });


        // Close modal when clicking outside the popup
        reportModal.addEventListener('click', function (event) {

            if (event.target === reportModal) {

                reportModal.close();

            }

        });

    </script>

</x-app-layout>