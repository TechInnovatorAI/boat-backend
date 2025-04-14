<x-layout-admin>
    <div class="nav-1">
        <h2 class="grow">Regulation: {{ $clause->regulation->title }}</h2>
    </div>
    <div class="bg-gray-200 p-4 rounded">
        <p><strong>Regulator: </strong>{{ $clause->regulation->regulator }}</p>
        <p><strong>Country: </strong>{{ $clause->regulation->country->name }}</p>
        <p><strong>Version: </strong>{{ $clause->regulation->version }}</p>
        <p><strong>Issue Date: </strong>{{ $clause->regulation->issue_date }}</p>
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
            <tr>
                <td class="td-center">{{ $clause->clause_ref }}</td>
                <td class="td-left">{{ $clause->clause_text }}</td>
            </tr>
            </tbody>
        </table>
    </div>

    <h2>How this Regulatory Clause is Implemented:</h2>

    <!-- compliance via documentation -->
    <x-card>
        <h3>Compliance Via Documentation</h3>
    </x-card>

    <table>
        <thead class="thead">
        <tr>
            <th class="td-center">Action ID</th>
            <th class="td-left">Method</th>
            <th class="td-left">Description</th>
            <th class="td-left">Status</th>
            <th class="td-left">Status</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td class="td-center">001</td>
            <td class="td-center">Inventory</td>
            <td class="td-left">The Yacht carries a life jacket per person</td>
            <td class="td-left">OK</td>
        </tr>
        </tbody>
    </table>

    <!-- compliance via crew -->
    <x-card>
        <h3>Compliance Via Crew</h3>
    </x-card>
    <table>
        <thead class="thead">
        <tr>
            <th class="td-center">Action ID</th>
            <th class="td-left">Method</th>
            <th class="td-left">Description</th>
            <th class="td-left">Status</th>
            <th class="td-left">Status</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td class="td-center">001</td>
            <td class="td-center">Inventory</td>
            <td class="td-left">The Yacht carries a life jacket per person</td>
            <td class="td-left">OK</td>
        </tr>
        </tbody>
    </table>

    <!-- compliance via Yacht Specifications -->
    <x-card>
        <h3>Compliance Via Yacht Specifications</h3>
    </x-card>
    <table>
        <thead class="thead">
        <tr>
            <th class="td-center">Action ID</th>
            <th class="td-left">Method</th>
            <th class="td-left">Description</th>
            <th class="td-left">Status</th>
            <th class="td-left">Status</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td class="td-center">001</td>
            <td class="td-center">Inventory</td>
            <td class="td-left">The Yacht carries a life jacket per person</td>
            <td class="td-left">OK</td>
        </tr>
        </tbody>
    </table>

    <!-- compliance via Yacht Systems -->
    <x-card>
        <h3>Compliance Via Yacht Systems</h3>
    </x-card>
    <table>
        <thead class="thead">
        <tr>
            <th class="td-center">Action ID</th>
            <th class="td-left">Method</th>
            <th class="td-left">Description</th>
            <th class="td-left">Status</th>
            <th class="td-left">Status</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td class="td-center">001</td>
            <td class="td-center">Inventory</td>
            <td class="td-left">The Yacht carries a life jacket per person</td>
            <td class="td-left">OK</td>
        </tr>
        </tbody>
    </table>

    <!-- compliance via inventory -->
    <x-card>
        <h3>Compliance Via Yacht Inventory</h3>
    </x-card>
    <table>
        <thead class="thead">
        <tr>
            <th class="td-center">Action ID</th>
            <th class="td-left">Method</th>
            <th class="td-left">Description</th>
            <th class="td-left">Status</th>
            <th class="td-left">Status</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td class="td-center">001</td>
            <td class="td-center">Inventory</td>
            <td class="td-left">The Yacht carries a life jacket per person</td>
            <td class="td-left">OK</td>
        </tr>
        </tbody>
    </table>
    <!-- compliance via crew -->
    <x-card>
        <h3>Compliance Via Crew</h3>
    </x-card>

    <table>
        <thead class="thead">
        <tr>
            <th class="td-center">Action ID</th>
            <th class="td-left">Method</th>
            <th class="td-left">Description</th>
            <th class="td-left">Status</th>
            <th class="td-left">Status</th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td class="td-center">001</td>
            <td class="td-center">Inventory</td>
            <td class="td-left">The Yacht carries a life jacket per person</td>
            <td class="td-left">OK</td>
        </tr>
        </tbody>
    </table>

    </x-layout-public>