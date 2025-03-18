<x-admin-layout>
    <div class="nav-1">
        <h2 class="grow">Regulation: {{ $regulation->title }}</h2>
        <a href="{{ route('clauses.create', $regulation->id) }}">Add Clause</a>
    </div>
    <div class="bg-gray-200 p-4 rounded">
        <p><strong>Regulator: </strong>{{ $regulation->regulator }}</p>
        <p><strong>Country: </strong>{{ $regulation->country->name }}</p>
        <p><strong>Version: </strong>{{ $regulation->version }}</p>
        <p><strong>Issue Date: </strong>{{ $regulation->issue_date }}</p>
    </div>
    <nav class="nav-1">
    </nav>
    <div>
        <table>
            <thead class="thead">
            <tr>
                <th class="td-center">ID</th>
                <th class="td-left">Clause</th>
            </tr>
            </thead>
            <tbody>
            @foreach($regulation->regulationStructures as $structure)
                <tr class="bg-gray-800">
                    <td class="td-left text-white">Section {{ $structure->level }}</td>
                    <td class="grow td-left text-white">{{ $structure->level_name }}</td>
                </tr>

                @foreach($regulation->clauses as $clause)
                    <tr>
                        <a class="td-center"
                           href="{{ route('clauses.show', $clause->id) }}">{{ $clause->clause_ref }}</a>
                        <td class="td-center">{{ $clause->clause_ref }}</td>
                        <td class="td-left">{{ $clause->clause_text }}</td>
                    </tr>
                @endforeach

            @endforeach
            </tbody>
        </table>
    </div>
    </x-layout-public>