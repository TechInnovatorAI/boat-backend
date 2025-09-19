<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">
    <!-- Breadcrumb -->
    <nav class="text-gray-500 mb-4 space-x-1">
        <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
        <span>&gt</span>
        <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">Yachts</a>
        <span>&gt</span>
        <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}"
           class="hover:underline">{{ $yacht->name }}</a>
        <span>&gt</span>
        <a href="{{ route('yacht.event.index', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}"
           class="hover:underline">Events</a>
        <span>&gt Checklists</span>
    </nav>

    <!-- Heading -->
    <h2 class="text-2xl font-semibold text-left my-6">Create New Yacht Event</h2>

    <section class="flex items-center justify-left">
        <form class="w-full max-w-xl" action="{{ route('yacht.store', ['user' => auth()->id()]) }}" method="POST">
            @csrf



            <!-- Yacht Make -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="make_id" class="block font-medium">Checklist:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="make_id"
                            name="make_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"

                    >
                        <option value="" disabled selected>Select Checklist</option>
                        @foreach($checklists as $list)
                            <option value="{{ $list->id }}">{{ $list->name }}</option>
                        @endforeach
                    </select>
                </div>


            <!-- Errors -->
            @if($errors->any())
                <ul class="px-4 py-2 mb-4 bg-red-100 border border-red-300 rounded">
                    @foreach($errors->all() as $error)
                        <li class="text-red-600">{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="flex justify-end ml-4">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 transition">
                    Select
                </button>
            </div>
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
</div>
</x-user-layout>
