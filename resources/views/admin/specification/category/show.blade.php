<x-admin-layout>

    @if (session('status'))
        <div class="text-green-500">{{ session('status') }}</div>
    @endif

    <div class="px-2 flex justify-between mt-3 h-8">
        <h2>{{ $specificationCategory->name  }} Specification Categories</h2>
        <a href="{{ route('specification.source.create', ['specificationCategoryId' => $specificationCategory->id]) }}"
           class="btn-yt1">Create New Source</a>
    </div>

    <ul>
        @foreach($specificationSources as $specification)
            <li class="mb-3 p-2">
                <x-card class=""
                        href="{{ route('specification.domain.index', $specification['id']) }}"
                        :highlight="$specification['name']">
                    <div>
                        <h3 class="p-2">{{ $specification['name'] }}</h3>
                        <p class="p-2">Version: {{ $specification['version'] }}, Issue
                            Date: {{ $specification['issue_date'] }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

</x-admin-layout>