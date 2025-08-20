<x-admin-layout>
    <!-- Breadcrumb -->
    <div class="py-1">
        <a href="{{ route('requirement.group.index') }}">Requirement Groups</a> &#62;
        <a href="{{ route('requirement.nodes.index', ['group' =>$group->id]) }}">{{ $group->name  }}</a>
        &#62;

    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">

        <h1 class="text-2xl font-bold mb-4">
            Node: {{ $node->node }}
        </h1>

        {{-- Top node texts (e.g., DE/EN, etc.) --}}
        @if(!empty($clause['texts']))
            <div class="space-y-2 mb-6">
                @foreach ($clause['texts'] as $t)
                    <p>
                        {{-- identifier lives in texts per your model --}}
                        @if(!empty($t['identifier']))
                            <strong>{{ $t['identifier'] }}</strong>
                        @endif
                        {{ $t['text'] }}
                    </p>
                @endforeach
            </div>
        @endif

        <h2 class="text-xl font-semibold mb-2">Requirements under this node</h2>

        @if(empty($clause['requirements']))
            <p class="text-gray-500">No requirements under this node.</p>
        @else
            <ul class="list-disc ml-6 space-y-3">
                @foreach ($clause['requirements'] as $req)
                    {{-- Each requirement may have multiple texts (languages) --}}
                    @foreach ($req['texts'] as $t)
                        <li>
                            <strong>{{ $t['identifier'] ?? 'Requirement' }}</strong> — {{ $t['text'] }}
                        </li>
                    @endforeach
                @endforeach
            </ul>
        @endif
    </div>
</x-admin-layout>
