<ul class="ml-4 border-l pl-4">
    @foreach ($nodes as $node)
        <li class="mb-2">
            <div class="font-medium">
                {{ optional($node->item)->name ?? $node->node }}

            </div>

            @if ($node->children->isNotEmpty())
                @include('user.yacht.partials.user-system-node', [
                    'nodes' => $node->children,
                    'category' => optional($node->category)->name ?? 'Uncategorized'
                    ])
            @endif
        </li>
    @endforeach
</ul>