<x-admin-layout>

    <!-- Heading & breadcrumb -->
    <div class="mt-5 px-6">
        <a href="{{ route('specification.group.index') }}" class="">< Back</a>
        <h2 class="">Edit Specification Category</h2>
    </div>

    <!-- Form -->
    <form class="" action="{{ route('specification.group.child.update', $group ) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="px-6">
            <div class="border border-gray-200 p-4">

                <!-- Enter Requirement Category Name -->
                <div class="flex mb-3">
                    <label class="mr-2 w-36 py-2" for="name">Name: </label>
                    <input
                            type="text"
                            name="name"
                            id="name"
                            class="p-1 flex-grow rounded-s"
                            value="{{ old('name', $group->name) }}"
                    />
                </div>
                <!-- Enter team description -->
                <div class="flex mb-3">
                    <label class="mr-2 w-36 py-2" for="description">Description: </label>
                    <input
                            type="text"
                            name="description"
                            id="description"
                            class="p-1 flex-grow rounded-s"
                            value="{{ old('description', $group->description) }}"
                    />
                </div>
                <!-- Submit button -->
                <div class="flex mb-3 mt-6">
                    <button type="submit" class="flex-1 btn">Save</button>
                </div>
            </div>
        </div>
    </form>
</x-admin-layout>