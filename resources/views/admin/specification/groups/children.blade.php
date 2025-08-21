<x-admin-layout>

    @if (session('status'))
        <div class="text-green-500">{{ session('status') }}</div>
    @endif

    <!-- Breadcrumb -->
    <div class="py-1">
        <a href="{{ route('specification.group.index') }}">Specification Groups</a> &#62; {{ $spcGroup->name }}
    </div>

    <!-- Heading -->
    <div class="px-2 flex justify-between mt-3 h-8">
        <h2>Specification Group: {{ $spcGroup->name  }} </h2>
        <a href="{{ route('specification.group.child.create', ['group' => $spcGroup->id]) }}"
           class="btn-yt1">Create New Specification Group</a>
    </div>

    <ul>
        @foreach($children as $child)
            <li class="mb-3 p-2">
                <x-card class=""
                        href="{{ route('specification.group.grandchildren', [$spcGroup['id'], $child['id']]) }}"
                        :highlight="$child['title']">
                    <div>
                        <h3 class="p-2">{{ $child['name'] }}</h3>
                        <p class="p-2">Version: {{ $child['description'] }}, Issue
                            Date: {{ $child['issue_date'] }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

</x-admin-layout>