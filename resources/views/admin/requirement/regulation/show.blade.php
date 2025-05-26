<x-admin-layout>
    <div class="nav-1">
        <h2 class="grow">Regulation: {{ $regulationTitle->text }}</h2>
    </div>
    <div>
        <div class="max-w-4xl mx-auto p-6 bg-white shadow rounded">
            <h1 class="text-2xl font-bold mb-4">Regulation Structure</h1>

            <ul class="space-y-2">
                @foreach ($structure as $node)
                    @include('admin.requirement.regulation.partials.node', ['node' => $node])
                @endforeach
            </ul>
        </div>

    </div>

</x-admin-layout>