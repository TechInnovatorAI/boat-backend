<x-admin-layout>

    @if (session('status'))
        <div class="text-green-500">{{ session('status') }}</div>
    @endif

    <!-- Breadcrumb -->
    <div class="py-1">
        <a href="{{ route('specification.group.index') }}">Specification Groups</a> &#62; <a href="{{ route('specification.group.children', $parent->id) }}">{{ $parent->name }}</a>
            <span>&#62; {{ $spcGroup->name }}</span>
    </div>

    <!-- Heading -->
    <div class="px-2 flex justify-between mt-3 h-8">
        <h2>Requirement Group: {{ $spcGroup->name  }} </h2>
        <a href="{{ route('specification.group.grandchild.create', ['group' => $group, 'group2' => $group2 ]) }}"
           class="btn-yt1">Create New Specification Sources</a>
    </div>

    <ul>
        @foreach($children as $child)
            <li class="mb-3 p-2">
                <x-card class=""
                        href="{{ route('specification.nodes.index', $child['id']) }}"
                        :highlight="$child['title']">
                    <div>
                        <h3 class="p-2">{{ $child['name'] }}</h3>
                        <p class="p-2">Version: {{ $child['description'] }}, Node Id: {{ $child['id'] }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

</x-admin-layout>