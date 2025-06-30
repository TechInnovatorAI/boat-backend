<x-admin-layout>
    <div class="max-w-2xl mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-xl font-bold mb-4">Add Child Node under: {{ $parent->node }}</h1>

        <form method="POST" action="{{ route('requirement.text.store') }}">
            @csrf

            <input type="hidden" name="parent_id" value="{{ $parent->id }}">
            <input type="hidden" name="requirement_source_id" value="{{ $requirementSourceId }}">
            <input type="hidden" name="language_id" value="{{ $languageId }}">

            <div class="mb-4">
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


            <div class="mb-4">
                <label class="block font-semibold">Node Name</label>
                <input type="text" name="node" class="w-full border rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold">Text (Language ID: {{ $languageId }})</label>
                <textarea name="text" rows="4" class="w-full border rounded px-3 py-2" required></textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </div>
        </form>
    </div>
</x-admin-layout>
