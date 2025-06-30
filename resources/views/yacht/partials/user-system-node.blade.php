<ul class="ml-4 border-l pl-4">
    @foreach ($nodes as $node)
        <li class="mb-2">
            {{-- Show category ONLY at root level --}}
            @if (!isset($parent))
                <div class="text-lg text-gray-500 mb-1">
                    {{ optional($node->domain)->name ?? 'Uncategorized' }}
                </div>
            @endif

            <div class="font-medium">
                {{ $node->node }}
                {{ optional($node->item)->name  }}
                {{ optional($node->item)->name ?? $node->node }}
            </div>

            @if ($node->children->isNotEmpty())
                @include('yacht.partials.user-system-node', [
                    'nodes' => $node->children,
                    'parent' => true
                ])
            @endif
        </li>
    @endforeach
</ul>