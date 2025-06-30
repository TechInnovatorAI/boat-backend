<x-user-layout>
    <section class="my-4 mx-4">
        <!-- Breadcrumb -->
        <div class="py-1">
            <a href="/user/dashboard">Home</a>
            <a href="/user/yacht">&#62; My Yachts</a>
            <a href="'{{'/user/yacht/' . $yacht->id}}">&#62; {{ $yacht->name }} </a>&#62; Edit</a>

        </div>

        <!-- Page Heading -->
        <div>
            <h2 class="grow">Edit Details for Yacht {{ $yacht->name }}</h2>
        </div>

        <!-- Edit Yacht Form -->
        <div class="my-4 ">
            <form method="POST" action="{{ route('user.yacht.update', $yacht->id) }}">
                @csrf  <!-- CSRF protection -->
                @method('PUT')

                <!-- Edit Name -->
                <div class="flex mb-2">
                    <div class="w-36 flex items-center mr-2">
                        <label>Name &#58;</label>
                    </div>
                    <div class="flex-grow">
                        <input
                                type="text"
                                name="name"
                                value="{{ $yacht->name }}"
                                class="flex rounded-s"
                        >
                    </div>
                </div>

                <!-- Yacht Make -->
                <div class="flex mb-2">
                    <div class="w-36 flex items-center mr-2">
                        <label for="make_id">Make:</label>
                    </div>
                    <div class="flex-grow">
                        <select
                                id="make_id"
                                name="make_id"
                                required
                        >
                            <option value="" disabled selected>{{ $yacht->yachtModel->make->make }}</option>
                            @foreach($yachtMakes as $make)
                                <option value="{{ $make->id }}">{{ $make->make }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Yacht Model -->
                <div class="flex mb-2">
                    <div class="w-36 flex items-center mr-2">
                        <label for="model_id">Model:</label>
                    </div>
                    <div class="flex-grow"> <!-- div required to contain custom button -->
                        <select
                                id="yacht_model_id"
                                name="yacht_model_id"
                                required
                                disabled
                        >
                            <option value="" disabled selected>{{ $yacht->yachtModel->model }}</option>
                        </select>
                        <button
                                type="button"
                                id="customModelBtn"
                                class="text-sm text-blue-600 mt-2 hidden"
                        >
                            Can't find your model? Add custom.
                        </button>
                    </div>
                </div>

                <!-- Button -->
                <button type="submit" class="btn-yt1">Save</button>
                <a href="{{ route('user.yacht.show', $yacht->id) }}" class="btn-yt1">
                    Cancel
                </a>

            </form>
        </div>
    </section>

    @push('scripts')
        <script>
            console.log('🚀 Script loaded');
            document.addEventListener('DOMContentLoaded', function () {
                const makeSelect = document.getElementById('make_id');
                const modelSelect = document.getElementById('yacht_model_id');
                const customBtn = document.getElementById('customModelBtn');
                const customFields = document.getElementById('customYachtFields');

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
                                    modelSelect.innerHTML += `<option value="${model.id}">${model.model}</option>`;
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

                customBtn.addEventListener('click', () => {
                    customFields.classList.toggle('hidden');
                });
            });
        </script>
    @endpush

</x-user-layout>