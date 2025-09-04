<x-admin-layout>
    <!-- Breadcrumb -->
    <div class="py-1">
        <a href="{{ route('requirement.group.index') }}">Requirement Groups</a> &#62;
        <a href="{{ route('requirement.node.children', ['group' =>$group->id, 'parent' =>$parent->id]) }}">{{ $group->name  }}</a>
        &#62;

    <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-2xl font-bold mb-4">
            Node: {{ $node->id }} {{ $node->node }}
        </h1>

        <!-- Original Clause Text -->
        <h2 class="text-xl font-semibold mb-2">Requirements under this node</h2>
        @php $t = $node->texts->first(); @endphp
        <div class="mb-6">
            @if($t)
                @if(!empty($t->identifier)) <strong>{{ $t->identifier }}</strong> @endif
                <span>{{ $t->text }}</span>
            @else
                <em class="text-gray-500">No text for this language.</em>
            @endif
        </div>

        <!-- Checklist to satisfy this clause -->
        <h2 class="text-xl font-semibold mb-2">Check list to satisfy this clause</h2>
        @if($reqChks->isEmpty())
            <p class="text-gray-500">No checks for this node.</p>
        @else
            <ul class="list-disc ml-6 space-y-2">
                @foreach($reqChks as $chk)
                    <li>{{ $chk->text }}</li>
                @endforeach
            </ul>
        @endif

    </div>
</x-admin-layout>
