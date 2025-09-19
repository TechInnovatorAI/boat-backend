<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="{{ route('user.dashboard.index', ['user' => $user->id]) }}" class="hover:underline">Home</a>
            <span>&gt</span>
            <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">Yachts</a>
            <span>&gt</span>
            <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht]) }}" class="hover:underline">{{ $yacht->name }}</a>
            <span>&gt</span>
            <a href="{{ route('yacht.system.parents', ['user' => auth()->id(), 'yacht' => $yacht]) }}" class="hover:underline">Systems</a>
            <span>&gt</span>
            <span>Create</span>
        </nav>

        <!-- Page Title -->
        <div class="flex items-center justify-between mb-4">
            <h2>{{ $yacht->name }} System > Create</h2>
        </div>

        <hr class="mb-6">

        <!-- Form -->
            <form class="w-full max-w-xl" action="{{ route('yacht.system.parent.store', ['user' => $user->id, 'yacht' => $yacht->id, 'yachtSystemNode' => $yacht->id]) }}" method="POST">
            @csrf

            <!-- Hidden -->
            <input type="hidden" name="yacht" value="{{ $yacht->id }}">
            <input type="hidden" name="user" value="{{ $user->id }}">

            <!-- Parent Group -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="parent_id" class="block font-medium">Parent Group:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="parent_id"
                            name="parent_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                    >
                        <option value="" disabled
                                {{ old('parent_id') ? '' : 'selected' }}>
                            Select Parent Group
                        </option>

                        @foreach($spcGroupParents as $parent)
                            <option
                                    value="{{ $parent['id'] }}"
                                    data-default-uom="{{ $parent['name'] }}"
                                    {{ old('parent_id') == $parent['id'] ? 'selected' : '' }}
                            >
                                {{ $parent['name'] ?? '—' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Child Spec Group (disabled until a parent group is selected) -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="child_group_id" class="block font-medium">Child Group System:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="child_group_id"
                            name="child_group_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            disabled
                    >
                        <option value="" disabled {{ old('child_group_id') ? '' : 'selected' }}>Select System</option>
                    </select>
                </div>
            </div>

            <!-- SpcNodeTpye -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="spc_node_type_id" class="block font-medium">System Type:</label>
                </div>
                <div class="flex-grow">
                    <select
                            id="spc_node_type_id"
                            name="spc_node_type_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                    >
                        <option value="" disabled
                                {{ old('spc_node_type_id') ? '' : 'selected' }}>
                            Select Type
                        </option>

                        @foreach($spcNodeTypes as $t)
                            <option
                                    value="{{ $t['id'] }}"
                                    data-default-uom="{{ $t['name'] }}"
                                    {{ old('spc_node_type_id') == $t['id'] ? 'selected' : '' }}
                            >
                                {{ $t['name'] ?? '—' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

                <!-- Node text -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="node" class="block font-medium">Value:</label>
                </div>
                <div class="flex-grow">
                    <input
                            type="node"
                            id="node"
                            name="node"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                            value="{{ old('node') }}"
                            placeholder="Value"
                            required
                    >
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
                {{-- --}}
                document.addEventListener('DOMContentLoaded', function () {
                    const parentSel = document.getElementById('parent_id');
                    const childSel  = document.getElementById('child_group_id');
                    const urlTpl    = @json(route('ajax.spcgroup.child', ['spcGroup' => 'PARENT_ID']));

                    const oldParent     = "{{ old('parent_id') }}";
                    const oldChild     = "{{ old('child_group_id') }}";

                    function populateChildren(parent_id, preselectId = null) {
                        if (!parent_id) return;

                        childSel.innerHTML = '<option value="" disabled>Loading...</option>';
                        childSel.disabled = true;

                        const url = urlTpl.replace('PARENT_ID', encodeURIComponent(parent_id));

                        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }})
                            .then(r => r.json())
                            .then(rows => {
                                childSel.innerHTML = '<option value="" disabled selected>Select Unit</option>';

                                rows.forEach(row => {
                                    const opt = document.createElement('option');
                                    opt.value = row.id;
                                    opt.text  = row.name + (typeof row.children_count === 'number' ? ` (${row.children_count})` : '');
                                    if (preselectId && String(preselectId) === String(row.id)) opt.selected = true;
                                    childSel.appendChild(opt);
                                });

                                childSel.disabled =  rows.length === 0;
                            })
                            .catch(() => {
                                childSel.innerHTML = '<option value="" disabled selected>Failed to load units</option>';
                                childSel.disabled = true;
                            });
                    parentSel.addEventListener('change', function () {
                        populateChildren(this.value)
                    });
                }

                parentSel.addEventListener('change', function () {
                    populateChildren(this.value);
                });
                // Restore selections after validation errors
                if (oldParent) {
                    populateChildren(oldParent, oldChild || null);
                }
                });
            </script>
        @endpush
    </div>
</x-user-layout>
