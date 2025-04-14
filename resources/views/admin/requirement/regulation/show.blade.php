<x-admin-layout>
    <div class="nav-1">
        <h2 class="grow">Regulation: {{ $regulation->title }}</h2>
        <a href="{{ route('clauses.create', $regulation->id) }}">Add Clause</a>
    </div>
    <div class="bg-gray-200 p-4 rounded">
        <p><strong>Requirement Category: </strong>{{ $regulation->requirementCategory->name }}</p>
        <p><strong>Regulator: </strong>{{ $regulation->company->name }}</p>
        <p><strong>Reference: </strong>{{ $regulation->reference }}</p>
        <p><strong>Country: </strong>{{ $regulation->country->name }}</p>
        <p><strong>Version: </strong>{{ $regulation->version }}</p>
        <p><strong>Issue Date: </strong>{{ $regulation->issue_date }}</p>
        <p><strong>Web link: </strong>{{ $regulation->url }}</p>

    </div>
    <nav class="nav-1">
    </nav>
    <div>
        <table>
            <thead class="thead">
            <tr>
                <th class="td-center">Clause</th>
                <th class="td-left">Text</th>
            </tr>
            </thead>

            <tbody>

            @foreach ($clauses as $clause)
                <tr class="">
                    <td class="tdl">{{ $clause->clause_ref }}</td>
                    @foreach ($clauseTexts[$clause->id] ?? [] as $text)
                        <td class="tdl">{{ $text->text }}</td> {{-- Display only English clause text --}}
            @endforeach
            @endforeach


            </tbody>
        </table>
    </div>
    </x-layout-public>