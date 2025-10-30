<x-admin-layout>
    <div>

        <!-- Breadcrumb -->
        <div class="py-1">
            <a href="{{ route('requirement.group.index') }}">Requirement Groups</a> &#62;
            <a href="{{ route('requirement.group.children', ['group' => $group->id]) }}">{{ $group->name  }}</a>
            &#62;

            <!-- Create Parent -->
            <div class="px-2 flex justify-between mt-3 h-8">
                <a href="{{ route('requirement.node.parent.create', ['group' => $group->id]) }}"
                   class="btn-yt1">Create Parent Node</a>
            </div>

        </div>

        <div class="max-w-6xl p-6 bg-white shadow rounded">
            <h1 class="text-2xl font-bold mb-4">Requirement Nodes</h1>

            <ul class="space-y-2">
                <ul class="space-y-2">
                    @foreach ($structure as $node)
                        @include('admin.requirement.nodes.partials.node', ['node' => $node])
                    @endforeach
                </ul>

            </ul>
        </div>

    </div>

</x-admin-layout>