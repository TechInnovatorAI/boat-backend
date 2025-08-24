<li class="">
    @foreach ($node['texts'] as $text)
        <!-- Node>Identifier & Name -->
        <div class="">
            <strong>Identifier: {{ $text['identifier'] }} > Name: {{ $node['name'] }}</strong>
        </div>
        <!-- Node>Text + Item -->
        <div class="">
            Text: {{ $text['text'] }},
            @if(!empty($node['item']))
                Item: {{ $node['item']['name'] }},
            @endif
            <!-- type  -->
            @if(!empty($node['type']))
                Type: {{ $node['type']['name'] }}
            @endif

            <!-- Node>Can_link -->
            <div class="">
            <span class="text-sm text-gray-500">
            Can link: {{ !empty($node['can_link']) ? 'Yes' : 'No' }}
            </span>
            </div>
        <!-- Buttons -->
        <div class="ml-auto space-x-2">
            <!-- Button>Edit -->
            <a href="{{ route('specification.node.edit', [$spcGroup->id, $node['id']]) }}"
               class="text-blue-600 hover:underline">Edit</a>
            <!-- Button>Create Child -->
            <a href="{{ route('specification.node.child.create', [$spcGroup->id, $node['id']]) }}"
               class="text-green-600 hover:underline">Add Child</a>

            @if($node['has_child'])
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
