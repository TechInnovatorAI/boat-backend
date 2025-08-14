<li class="ml-4">

    @foreach ($node['texts'] as $text)
        <div class="ml-4">
            <strong>{{ $text['identifier'] }} {{ $node['node'] }}</strong>: {{ $text['text'] }}

            <div class="ml-auto space-x-2">
                <a href="{{ route('requirement.text.edit', $text['id']) }}"
                   class="text-blue-600 hover:underline">Edit</a>

                <a href="{{ route('requirement.text.create', $node['id']) }}"
                   class="text-green-600 hover:underline">Add Child</a>

                @if($node['has_requirements_child'])
                    <strong><span class="text-gray-500 italic">add link later</span></strong>
                        View Requirements
                    </a>
                @endif
            </div>
        </div>
    @endforeach

    @if (!empty($node['children']))
        <ul class="mt-2 ml-6 border-l-2 pl-4 border-gray-300">
            @foreach ($node['children'] as $child)
                @include('admin.requirement.source.partials.node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
