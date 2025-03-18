<x-public-layout>

    <body>
    <h2>CAT0 Yacht App</h2>
    <p><strong>Issue Date: </strong>terms</p>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Text</th>
        </tr>
        </thead>
        <tbody>
        @foreach($terms as $term)
            <tr class="bg-gray-800">
                <td class="td-left text-white">{{ $term->id }}</td>
                <td class="td-left text-white">{{ $term->type }}</td>
                <td class="grow td-left text-white">{{ $term->text }}</td>
            </tr>
        @endforeach
        </tbody>

        </x-layout-public>

