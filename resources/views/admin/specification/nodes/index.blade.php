<x-admin-layout>
    <div>
        <div class="max-w-6xl p-6 bg-white shadow rounded">
            <!-- Heading -->
            <h1 class="text-2xl font-bold ">Specification Nodes</h1>

            <!-- Breadcrumb -->
            <div class="py-1">
                <a href="{{ route('specification.group.index') }}">Specification Groups</a> &#62;
                <a href="{{ route('specification.group.children', ['group' =>$spcGroup->id]) }}">{{ $spcGroup->name  }}</a>
            </div>

            <!-- Button>Create>Parent Node -->
            <div class="flex justify-between mt-3 h-8">
                <a href="{{ route('specification.node.parent.create', ['group' => $spcGroup->id]) }}"
                   class="btn-yt1">+ Parent Node</a>
            </div>

            <!-- Node Structure (Call Partials) -->
            <ul class="space-y-2">
                <ul class="space-y-2">
                    @foreach ($structure as $node)
                        @include('admin.specification.nodes.partials.node', ['node' => $node])
                    @endforeach
                </ul>
            </ul>
        </div>
    </div>
</x-admin-layout>