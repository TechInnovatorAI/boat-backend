<x-user-layout>
    <div class="flex-col p-4">
        <h2 class="grow">Regulation: {{ $regulation->title }}</h2>
        <div class="flex">
            <p class="flex-1">These are your selected clauses</p>
            <a class="btn-yt" href="{{ route('user.regulation.edit', $regulation->id) }}">Add Clause</a>
        </div>
    </div>
    <div class="bg-gray-200 ml-4 mr-4 p-4 rounded">
        <p><strong>Requirement Category: </strong>{{ $regulation->requirementCategory->name }}</p>
        <p><strong>Regulator: </strong>{{ $regulation->company->name }}</p>
        <p><strong>Reference: </strong>{{ $regulation->reference }}</p>
        <p><strong>Country: </strong>{{ $regulation->country->name }}</p>
        <p><strong>Version: </strong>{{ $regulation->version }}</p>
        <p><strong>Issue Date: </strong>{{ $regulation->issue_date }}</p>
        <p><strong>Web link: </strong>{{ $regulation->url }}</p>
    </div>

    {{-- Select Clauses table --}}
    <table class="ml-4 mr-4">
        <thead class="">
        <tr class="">
            <th class="tdc">Clause</th>
            <th class="flex-1 tdl">Text</th>
            <th class="w-48 tdc">Status</th>
        </tr>
        </thead>
        <tbody class="">
        @foreach($clauses as $clause)
            <tr>
                <td class="tdl">{{ $clause->clause_ref }}</td>
                <td class="flex-1 tdl">{{ $clause->text }}</td>
                <td class="tdc">{{ $clause->name }}</td>
            </tr>
        @endforeach

        </tbody>
    </table>
</x-user-layout>