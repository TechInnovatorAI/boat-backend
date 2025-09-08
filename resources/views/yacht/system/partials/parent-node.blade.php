<ul class="ml-4 border-l pl-4">
    @foreach ($nodes as $node)
        <li class="mb-2">
            <!-- Show category ONLY at root level -->
            @if (!isset($parent))
                <div class="text-lg text-gray-500 mb-1">
                    {{ $node->spcGroup?->parent->name ?? '-' }} > {{ optional($node->spcGroup)->name ?? 'Uncategorized' }}
            <!-- Buttons -->
            <div class="mb-2 mt-0">
                <!-- View -->
                <a href="{{ route('yacht.system.show', ['user' => $user->id, 'yacht' => $yacht->id, 'yachtSystemNode' => $node]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">View</a>
                <!-- Edit -->
                <a href="{{ route('yacht.system.node.edit', ['user' => $user->id, 'yacht' => $yacht, 'yachtSystemNode' => $node, 'spcNodeType' => $node->spcNodeType->id ]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600">Edit</a>
                <!-- Add Requirement -->
                <a href="{{ route('yacht.system.node.measure.create',
                        [
                            'user' => $user->id,
                            'yacht' => $yacht,
                            'yachtSystemNode' => $node,
                            'spcNodeType' => $node->spcNodeType->id
                            ]) }}"
                   class="text-sm text-green-600 mb-2 mr-2 hover:underline">+ Requirement</a>
                <!-- Add Maintenance -->
                <a href="{{ route('yacht.system.node.measure.create', ['user' => $user->id, 'yacht' => $yacht, 'yachtSystemNode' => $node, 'spcNodeType' => $node->spcNodeType->id]) }}"
                   class="text-sm text-green-600 mr-2 hover:underline">+ Maintenance</a>
                <div class="font-medium">
            </div>
            </div>
            @endif
            <!-- Node Information -->
            <div class="border border-gray-300 rounded-lg p-4 bg-white shadow-sm space-y-2">
                <div class="font-medium">
                    <strong>YachtSystemNode (id = {{ $node->id }}) SystemNodeType</strong>
                </div>

                <div class="font-medium">
                     Description : {{ $node->node }}, Type : {{ $node->spcNodeType->name }} id: {{ $node->spcNodeType->id }}

                </div>
                    <strong>CatalogItem (id = {{ optional($node->item)->id }})</strong>
                <div>
                    {{ optional($node->item)->name }}
                </div>
                <strong>CatalogMake, CatalogModel, CatalogCompany</strong>
                <div>
                    {{ $node->item?->make?->name ?? '-' }}, {{ $node->item?->model?->name ?? '-' }}, {{ $node->item?->make?->company?->name ?? '-'}}
                </div>
                <div class="font-medium">
                    @forelse($node->measures as $measure)
                        <strong>{{ $measure->catalogMeasure?->name }} :</strong> {{ $measure->input_value ?? '' }} {{ $measure->inputUom->symbol ?? '' }}
                    @empty
                        No measures
                    @endforelse
                </div>
                <!-- Add Measure -->
                <a href="{{ route('yacht.system.node.measure.create', ['user' => $user->id, 'yacht' => $yacht, 'yachtSystemNode' => $node, 'spcNodeType' => $node->spcNodeType->id]) }}"
                   class="text-sm text-green-600 mr-2 hover:underline">+ Measure</a>

            </div>

            <div class="font-medium">




            <!-- Loop Children-->
            {{--
            @if ($node->children->isNotEmpty())
                @include('yacht.system.partials.system-node', [
                    'nodes' => $node->children,
                    'parent' => true
                ])
            @endif

            --}}
        </li>
    @endforeach
</ul>