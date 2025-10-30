<x-user-layout>
    <h2 class="text-2xl font-semibold text-center my-6">Create New Yacht</h2>

    <section class="flex items-center justify-center">
        <form class="w-full max-w-xl" action="{{ route('yacht.store', ['user' => auth()->id()]) }}" method="POST">
            @csrf

            <!-- Yacht Name -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="name" class="block font-medium">Name:</label>
                </div>
                <div class="flex-grow">
                    <input
                            type="text"
                            id="name"
                            name="name"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            value="{{ old('name') }}"
                            placeholder="Enter the yacht's name"
                            required
                    >
                </div>
            </div>

            <!-- Yacht Make -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="make_id" class="block font-medium">Make:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="make_id"
                            name="make_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"

                    >
                        <option value="" disabled selected>Select Yacht Make</option>
                        @foreach($yachtMakes as $make)
                            <option value="{{ $make->id }}">{{ $make->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Yacht Model -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="catalog_model_id" class="block font-medium">Model:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="catalog_model_id"
                            name="catalog_model_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            disabled
                    >
                        <option value="" disabled selected>Select Yacht Model</option>
                    </select>
                </div>
            </div>

            <!-- Build Date -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="build_date" class="block font-medium">Build Date:</label>
                </div>
                <div class="flex-grow">
                    <input
                            type="date"
                            id="build_date"
                            name="build_date"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            value="{{ old('build_date') }}"
                            required
                    >
                </div>
            </div>

            <!-- Country of Build -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="country_id" class="block font-medium">Country of Build:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="country_id"
                            name="country_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            required
                    >
                        <option value="" disabled selected>Select Country of Build</option>
                        @foreach($countries as $country)
                            <option value="{{ $country->id }}">{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Errors -->
            @if($errors->any())
                <ul class="px-4 py-2 mb-4 bg-red-100 border border-red-300 rounded">
                    @foreach($errors->all() as $error)
                        <li class="text-red-600">{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="flex justify-end">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 transition">
                    Create
                </button>
            </div>
        </form>
    </section>

    <!-- Scripts -->
    @push('scripts')
        <script>
            console.log('🚀 Script loaded');
            document.addEventListener('DOMContentLoaded', function () {
                const makeSelect = document.getElementById('make_id');
                const modelSelect = document.getElementById('catalog_model_id');

                // Fetch models when a make is selected
                makeSelect.addEventListener('change', function () {
                    const makeId = this.value;
                    modelSelect.innerHTML = '<option value="">Loading...</option>';
                    modelSelect.disabled = true;

                    fetch(`/get-yacht-models/${makeId}`)
                        .then(res => res.json())
                        .then(data => {
                            modelSelect.innerHTML = '<option value="" disabled selected>Select Yacht Model</option>';
                            if (data.length > 0) {
                                data.forEach(model => {
                                    modelSelect.innerHTML += `<option value="${model.id}">${model.name}</option>`;
                                });
                                modelSelect.disabled = false;
                                customBtn.classList.remove('hidden');
                            } else {
                                modelSelect.innerHTML = '<option value="">No models found</option>';
                                modelSelect.disabled = false;
                                customBtn.classList.remove('hidden');
                            }
                        });
                });

                // Toggle custom input fields and hide/show selects
                customBtn.addEventListener('click', () => {
                    const isCustomVisible = !customFields.classList.contains('hidden');

                    // Toggle custom input visibility
                    customFields.classList.toggle('hidden');

                    // Toggle select containers
                    makeSelect.closest('.flex').style.display = isCustomVisible ? 'flex' : 'none';
                    modelSelect.closest('.flex').style.display = isCustomVisible ? 'flex' : 'none';

                    // Reset select fields if switching to custom
                    if (!isCustomVisible) {
                        makeSelect.value = '';
                        modelSelect.innerHTML = '<option value="" disabled selected>Select Yacht Model</option>';
                        modelSelect.disabled = true;
                        customBtn.textContent = 'Cancel custom entry';
                    } else {
                        customBtn.textContent = "Can't find your model? Add custom.";
                    }

                });
            });
        </script>
    @endpush

</x-user-layout>
