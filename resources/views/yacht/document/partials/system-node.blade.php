<ul class="ml-4 border-l pl-4">
    @foreach ($nodes as $node)
        <li class="mb-2">
            <!-- Show category ONLY at root level -->
            @if (!isset($parent))
                <div class="text-lg text-gray-500 mb-1">
                    {{ optional($node->spcGroup)->name ?? 'Uncategorized' }}
                </div>
            @endif
            <!-- Node Information -->
            <div class="font-medium">
                ID {{ $node->id }} > {{ $node->node }}>{{ optional($node->item)->name  }}
            </div>
            <div class="font-medium">
                @forelse($node->measures as $measure)
                    {{ $measure->input_value }} {{ $measure->inputUom->symbol ?? '' }}
                @empty
                    No measures
                @endforelse
            </div>

            <!-- Button>Edit -->
            <a href="{{ route('yacht.system.node.edit', ['user' => $user, 'yacht' => $yacht, 'sysNode' => $node]) }}"
               class="text-blue-600 mr-2 hover:underline">Edit</a>
            <!-- Button>Create Child -->
            <a href="{{ route('yacht.system.node.create', ['user' => $user, 'yacht' => $yacht, 'sysNode' => $node]) }}"
               class="text-green-600 mr-2 hover:underline">+ Child</a>
            <!-- Button>Add Measure -->
            <a href="{{ route('yacht.system.node.measure.create', ['user' => $user, 'yacht' => $yacht, 'sysNode' => $node]) }}"
               class="text-green-600 mr-2 hover:underline">+ Measure</a>

            <!-- Loop Children-->
            {{--- Commented out for now as we only want to return parents i.e. only list of docs
            @if ($node->children->isNotEmpty())
                @include('yacht.document.partials.system-node', [
                    'nodes' => $node->children,
                    'parent' => true
                ])
            @endif
            ---}}
        </li>
    @endforeach
</ul>