<li class="ml-4">

    @foreach ($node['texts'] as $text)
        <div class="ml-4">
            <strong>{{ $text['reference'] }}</strong>: {{ $text['text'] }}

            <div class="ml-auto space-x-2">
                <a href="{{ route('regulationText.edit', $text['id']) }}"
                   class="text-blue-600 hover:underline">Edit</a>

                <a href="{{ route('regulation.create_child', $node['id']) }}"
                   class="text-green-600 hover:underline">Add Child</a>
            </div>
        </div>
    @endforeach

    @if (!empty($node['children']))
        <ul class="mt-2 ml-6 border-l-2 pl-4 border-gray-300">
            @foreach ($node['children'] as $child)
                @include('admin.requirement.regulation.partials.node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
