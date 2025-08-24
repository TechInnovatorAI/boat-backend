<x-admin-layout>
    <div class="max-w-2xl mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-xl font-bold mb-4">Add Child Node under: Group {{ $group->id }}-{{ $group->name }}>{{ $node->id }}-{{ $node->texts }} </h1>

        <form method="POST" action="{{ route('specification.node.child.store', ['group' => $group->id, 'node' => $node->id]) }}">
            @csrf

            <input type="hidden" name="spc_group_id" value="{{ $group->id }}">
            <input type="hidden" name="parent_id" value="{{ $node->id }}">
            <input type="hidden" name="language_id" value="{{ $languageId }}">

            <div class="mb-4">

                <!-- sort_order -->
                <label class="block font-semibold">Insert at Position</label>
                <select name="sort_order" class="w-full border rounded px-3 py-2">
                    @foreach ($siblings as $index => $sibling)
                        <option value="{{ $index + 1 }}">
                            Before: {{ $sibling->node }} ({{ $sibling->sort_order }})
                        </option>
                    @endforeach
                    <option value="{{ $siblings->count() + 1 }}">At the end</option>
                </select>
            </div>

            <!-- Node -->
            <div class="mb-4">
                <label class="block font-semibold">Node Name</label>
                <input
                        type="text"
                        name="node"
                        class="w-full border rounded px-3 py-2"
                        value="{{ old('node') }}"
                        required>
            </div>

            <!-- Node Type -->
            <div class="mb-4">

            <label class="block font-semibold">Type</label>
            <select name="spc_node_type_id" class="w-full border rounded px-3 py-2">
                @foreach ($nodeTypes as $nodeType)
                    <option value="{{ $nodeType->id }}">
                        {{ $nodeType->name }} (id {{ $nodeType->id }})
                    </option>
                @endforeach
            </select>
            </div>

            <!-- Catalog Item -->
            <div class="mb-4">

                <label class="block font-semibold">Catalog Item</label>
                <select name="catalog_item_id" class="w-full border rounded px-3 py-2">
                    @foreach ($catalogItems as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->name }} (id {{ $item->id }})
                        </option>
                    @endforeach
                </select>
            </div>



    <!-- Identifier -->
            <div class="mb-4">
                <label class="block font-semibold">Identifier</label>
                <input
                        type="text"
                        id="identifier"
                        name="identifier"
                        class="w-full border rounded px-3 py-2"
                        value="{{ old('identifier') }}"
                        required>
            </div>

            <!-- can_link -->
            <div class="flex items-center mb-3">
                <label for="can_link" class="mr-2 w-36 py-2">Can Link:</label>

                <!-- hidden field ensures 0 is always sent when unchecked -->
                <input type="hidden" id="can_link" name="can_link" value="0">

                <label class="relative inline-flex items-center cursor-pointer">
                    <input
                            type="checkbox"
                            name="can_link"
                            id="can_link"
                            value="1"
                            class="sr-only peer"
                            {{ old('can_link', 0) ? 'checked' : '' }}
                    >
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500
                    rounded-full peer dark:bg-gray-300
                    peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                    after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5
                    after:transition-all peer-checked:after:translate-x-full">
                    </div>
                </label>
            </div>

            <!-- is_translation -->
            <div class="flex items-center mb-3">
                <label for="can_link" class="mr-2 w-36 py-2">Is Translation:</label>

                <!-- hidden field ensures 0 is always sent when unchecked -->
                <input type="hidden" id="is_translation" name="is_translation" value="0">

                <label class="relative inline-flex items-center cursor-pointer">
                    <input
                            type="checkbox"
                            name="is_translation"
                            id="is_translation"
                            value="1"
                            class="sr-only peer"
                            {{ old('can_link', 0) ? 'checked' : '' }}
                    >
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500
                    rounded-full peer dark:bg-gray-300
                    peer-checked:bg-blue-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                    after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5
                    after:transition-all peer-checked:after:translate-x-full">
                    </div>
                </label>
            </div>

            <!-- Text -->
            <div class="mb-4">
                <label class="block font-semibold">Text (Language ID: {{ $languageId }})</label>
                <textarea
                        name="text"
                        rows="4"
                        class="w-full border rounded px-3 py-2"
                        value="{{ old('text') }}"
                        required></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </div>
        </form>
    </div>
</x-admin-layout>
