<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">Yachts</a>
            <span>&gt;</span>
            <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht]) }}" class="hover:underline">{{ $yacht->name }}</a>
            <span>&gt;</span>
            <a href="{{ route('yacht.system.index', ['user' => auth()->id(), 'yacht' => $yacht]) }}" class="hover:underline">Systems</a>
            <span>&gt;</span>
            <span>Create</span>
        </nav>

        <!-- Page Heading -->
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Add Yacht Measure</h2>

        <form class="w-full max-w-xl" action="{{ route('yacht.system.node.measure.store', ['user' => auth()->id(), 'yacht' => $yacht->id, 'yachtSystemNode' => $node->id]) }}" method="POST">
            @csrf

            <!-- Hidden -->
            <input type="hidden" name="yacht" value="{{ $yacht->id }}">

            <!-- Measure -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="yachtMeasure" class="block font-medium">Measure:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="yachtMeasure"
                            name="yachtMeasure"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                    >
                        <option value="" disabled
                                {{ old('yachtMeasure') ? '' : 'selected' }}>
                            Select Measure
                        </option>

                        @foreach($yachtMeasures as $measure)
                            <option
                                    value="{{ $measure->measure->id }}"
                                    data-default-uom="{{ $measure->default_display_uom_id }}"
                                    {{ old('yachtMeasure') == $measure->measure->id ? 'selected' : '' }}
                            >
                                {{ $measure->measure->name }} ({{ $measure->measure->symbol ?? '—' }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Measure Value -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="name" class="block font-medium">Value:</label>
                </div>
                <div class="flex-grow">
                    <input
                            type="text"
                            id="input_value"
                            name="input_value"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            value="{{ old('input_value') }}"
                            placeholder="Value"
                            required
                    >
                </div>
            </div>

            <!-- UOM (disabled until a measure is selected) -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="input_uom_id" class="block font-medium">UOM:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="input_uom_id"
                            name="input_uom_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            disabled
                    >
                        <option value="" disabled {{ old('input_uom_id') ? '' : 'selected' }}>Select Unit of Measure</option>
                    </select>
                </div>
            </div>


            <!-- Source -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="source" class="block font-medium">Source:</label>
                </div>
                <div class="flex-grow">
                    <input
                            type="text"
                            id="source"
                            name="source"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            value="{{ old('source') }}"
                            placeholder="To do. User should be able to add links to 1 or many sources of the UOM. E.g. survey, registration, plans...etc..."
                    >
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

    <!-- Scripts -->
        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const measureSel = document.getElementById('yachtMeasure');
                    const uomSel     = document.getElementById('input_uom_id');
                    const oldUom     = "{{ old('input_uom_id') }}";
                    const urlTpl     = @json(route('ajax.measure.uoms', ['measure' => 'MEASURE_ID']));

                    function loadUoms(measureId, preselectId = null) {
                        if (!measureId) return;
                        uomSel.innerHTML = '<option value="" disabled>Loading...</option>';
                        uomSel.disabled = true;

                        const url = urlTpl.replace('MEASURE_ID', measureId);

                        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
                            .then(r => r.json())
                            .then(rows => {
                                uomSel.innerHTML = '<option value="" disabled selected>Select Unit</option>';
                                rows.forEach(u => {
                                    const opt = document.createElement('option');
                                    opt.value = u.id;
                                    opt.text  = u.symbol + (u.description ? ' — ' + u.description : '');
                                    if (preselectId && String(preselectId) === String(u.id)) opt.selected = true;
                                    uomSel.appendChild(opt);
                                });
                                uomSel.disabled = false;
                            })
                            .catch(() => {
                                uomSel.innerHTML = '<option value="" disabled selected>Failed to load units</option>';
                                uomSel.disabled = true;
                            });
                    }

                    measureSel.addEventListener('change', function () {
                        const opt = this.options[this.selectedIndex];
                        const defaultUom = opt?.dataset?.defaultUom || null;
                        loadUoms(this.value, defaultUom);
                    });

                    const oldMeasure = "{{ old('yachtMeasure') }}";
                    if (oldMeasure) {
                        loadUoms(oldMeasure, oldUom || null);
                    }
                });
            </script>
        @endpush
    </div>
</x-user-layout>
