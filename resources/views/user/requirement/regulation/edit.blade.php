<x-user-layout>
    <div class="my-4 mx-4">
        <div class="flex-1 p-4">
            <h2 class="grow">Regulation: {{ $regulation->title }}</h2>
            <div class="flex">
                <p>Edit and select your selection</p>
            </div>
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

        {{-- Select Clause Form --}}
        <form method="POST" action="{{ route('user.regulation.update', $regulation->id) }}">
            @csrf  <!-- CSRF protection -->
            @method('PUT')

            <table class="">
                <thead class="">
                <tr>
                    <th class="tdc">ClauseXXXXXXXXX</th>
                    <th class="tdl">Text</th>
                    <th class="w-48 tdc">In-scope</th>
                </tr>
                </thead>
                <tbody class="">
                @foreach($clauses as $clause)
                    <tr>
                        <td class="tdl">{{ $clause->clause_ref }}</td>
                        <td class="tdl">{{ $clause->text }}</td>
                        <td class="tdc">
                            <input
                                    type="checkbox"
                                    name="clause_id[]"
                                    value="{{ $clause->clause_id }}"
                                    {{ in_array($clause->id, $selectedClauses ?? []) ? 'checked' : '' }}
                            >
                        </td>
                    </tr>
                @endforeach

                </tbody>
            </table>
            {{-- Button --}}
            <button type="submit" class="btn btn-primary mt-4">Save Selection</button>
        </form>
</x-user-layout>