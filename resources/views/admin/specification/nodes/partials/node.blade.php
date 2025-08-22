<li class="ml-4">

    <span class="text-sm text-gray-500">
    Can link: {{ !empty($node['can_link']) ? 'Yes' : 'No' }}
</span>
    @foreach ($node['texts'] as $text)
        <div class="ml-4">
            <strong>{{ $text['identifier'] }} {{ $node['node'] }}</strong>: {{ $text['text'] }}

            <div class="ml-auto space-x-2">
                <a href="{{ route('specification.node.edit', [$spcGroup->id, $node['id']]) }}"
                   class="text-blue-600 hover:underline">Edit</a>

                <a href="{{ route('specification.node.child.create', [$spcGroup->id, $node['id']]) }}"
                   class="text-green-600 hover:underline">Add Child</a>

                @if($node['has_requirements_child'])
                    <a
                        href="{{ route('requirement.node.show', [$spcGroup->id, $node['id']]) }}"
                    >
                        Specifications
                    </a>
                @endif
            </div>
        </div>
    @endforeach

    @if (!empty($node['children']))
        <ul class="mt-2 ml-6 border-l-2 pl-4 border-gray-300">
            @foreach ($node['children'] as $child)
                @include('admin.specification.nodes.partials.node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
