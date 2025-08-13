<x-admin-layout>
    <div>
        <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
            <h1 class="text-2xl font-bold mb-4">Regulation</h1>

            <ul class="space-y-2">
                <ul class="space-y-2">
                    @foreach ($structure as $node)
                        @include('admin.requirement.source.partials.node', ['node' => $node])
                    @endforeach
                </ul>

            </ul>
        </div>

    </div>

</x-admin-layout>