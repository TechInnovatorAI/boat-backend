<x-admin-layout>

    @if (session('status'))
        <div class="text-green-500">{{ session('status') }}</div>
    @endif

    <div class="px-2 flex justify-between mt-3 h-8">
        <h2>Available {{ $requirementCategory->name  }} Requirements</h2>
        <a href="{{ route('requirement.group.create.child', ['id' => $requirementCategory->id]) }}"
           class="btn-yt1">Create New Requirement Source</a>
    </div>

    <ul>
        @foreach($requirementSources as $requirement)
            <li class="mb-3 p-2">
                <x-card class=""
                        href="{{ route('requirement.group.nodes.index', $requirement['id']) }}"
                        :highlight="$requirement['title']">
                    <div>
                        <h3 class="p-2">{{ $requirement['name'] }}</h3>
                        <p class="p-2">Version: {{ $requirement['description'] }}, Issue
                            Date: {{ $requirement['issue_date'] }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

</x-admin-layout>