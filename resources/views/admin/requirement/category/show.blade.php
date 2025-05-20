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

    @if($items->count())
        <ul class="mt-4 space-y-2">
            @foreach($items as $item)
                <li class="p-4 bg-white shadow rounded">
                    <strong>{{ $item->reference ?? 'Item' }}</strong> – {{ $item->title ?? '' }}
                    <a href="{{ url('regulations/' . $item->id) }}" class="">View</a>

                </li>
            @endforeach
        </ul>
    @else
        <p class="text-gray-500 mt-4">No items found in this category.</p>
    @endif

</x-admin-layout>