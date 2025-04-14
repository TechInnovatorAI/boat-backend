<x-admin-layout>
    <div class="nav-1">
        <h2 class="grow">Requirement Category</h2>
        <a href="{{ route('requirementCategory.create', $requirementCategory->id) }}">Create Regulation XX Broken XX</a>
    </div>

    <div class="bg-gray-200 p-4 rounded">
        <div class="flex">
            <p class="w-36 font-bold">Category: </p>
            <p>{{ $requirementCategory->name }}</p>
        </div>
        <div class="flex">
            <p class="w-36 font-bold">Description: </p>
            <p>{{ $requirementCategory->description }}</p>
        </div>
    </div>
</x-admin-layout>