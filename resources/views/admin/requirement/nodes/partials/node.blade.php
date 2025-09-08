<li class="ml-4">

    @foreach ($node['texts'] as $text)
        <div class="ml-4">
            <strong>{{ $node['id'] }} {{ $text['identifier'] }} {{ $node['node'] }}</strong>: {{ $text['text'] }}

            <div class="ml-auto space-x-2">
                <a href="{{ route('requirement.node.edit', ['group' => $group->id, 'parent' => $parent['id'], 'node' => $node['id']]) }}"
                   class="text-blue-600 hover:underline">Edit</a>

                <a href="{{ route('requirement.node.child.create', ['group' => $group->id, 'parent' => $parent->id, $node['id']]) }}"
                   class="text-green-600 hover:underline">Add Child</a>

                @if(!empty($node['has_checks']))
                    <a
                            href="{{ route('requirement.node.show', [
                                'group'  => $group->id,
                                'parent' => $parent->id,
                                'node'   => $node['id'],
                            ]) }}" class="">Requirement</a>
                @endif
            </div>
        </div>
    @endforeach

    @if (!empty($node['children']))
        <ul class="mt-2 ml-6 border-l-2 pl-4 border-gray-300">
            @foreach ($node['children'] as $child)
                @include('admin.requirement.nodes.partials.node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
