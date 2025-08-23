<x-admin-layout>

    @if (session('status'))
        <div class="text-green-500">{{ session('status') }}</div>
    @endif

    <!-- Heading -->
    <div class="flex justify-between mt-3 h-8">
        <h2>{{ $spcGroup->name }}</h2>
    </div>

    <!-- Breadcrumb -->
    <div class="py-1">
        <a href="{{ route('specification.group.index') }}">Specification Groups NEWggg</a> &#62; <a href="{{ route('specification.group.children', $parent->id) }}">{{ $parent->name }}</a>
            <span>&#62; {{ $spcGroup->name }}</span>
    </div>

    <!-- Breadcrumb -->
    <nav class="text-gray-500 mb-4 space-x-1">
        <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
        <span>&#62;</span>
        <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">My Yachts</a>
        <span>&#62;</span>
        <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}" class="hover:underline">{{ $yacht->name }}</a>
        <span>&#62;</span>
        <a href="{{ route('yacht.system.index', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}" class="hover:underline">Systems</a>
        <span>&#62;</span>
        <a href="{{ route('yacht.system.select.group', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}" class="hover:underline">Select</a>
        <span>&#62;</span>
        {{ $spcGroup->name }}
        <span></span>
    </nav>



    <!-- Heading -->
    <div class="px-2 flex justify-between mt-3 h-8">
        <h2>Requirement Group: {{ $spcGroup->name  }} </h2>
        <a href="{{ route('specification.group.grandchild.create', ['group' => $group, 'group2' => $group2 ]) }}"
           class="btn-yt1">Create New {{ $spcGroup->name }}</a>
    </div>

    <ul>
        @foreach($children as $child)
            <li class="mb-3 p-2">
                <x-card-select class=""
                        href="{{ route('specification.nodes.index', $child['id']) }}"
                        :highlight="$child['title']">
                    <div>
                        <h3 class="p-2">{{ $child['name'] }}</h3>
                        <p class="p-2">Version: {{ $child['description'] }}, Node Id: {{ $child['id'] }}</p>
                    </div>
                </x-card-select>
            </li>
        @endforeach
    </ul>

</x-admin-layout>