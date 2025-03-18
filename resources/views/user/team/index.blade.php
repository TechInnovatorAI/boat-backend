<x-admin-layout>
    <section>
        <div class="p-6">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="px-2 flex justify-between mt-3 h-8">
                <h3 class="py-1">Teams</h3>
                <a href="{{ url('teams/create') }}" class="btn-yt1">Create Team</a>
            </div>
    </section>
    <section>
        <div class="flex flex-col mt-5 rounded border border-gray-200 p-2">
            <table class="">
                <thead class="">
                <tr class="">
                    <th class="thc">id</th>
                    <th class="thl">Team Name</th>
                    <th class="thl flex-1">Team Description</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                </tr>
                </thead>
                <tbody class="">
                @foreach ($teams as $team)
                    <tr class="hover:bg-stone-100">
                        <td class="tdc">{{ $team->id }}</td>
                        <td class="tdl">{{ $team->name }}</td>
                        <td class="tdl flex-1">{{ $team->description }}</td>
                        <td class="tdc">
                            <a href="{{ url('teams/'.$team->id.'/add-roles') }}" class="">Add/Edit
                                Roles </a>
                        </td>
                        <td class="tdc">
                            <a href="{{ url('teams/'.$team->id.'/edit') }}" class="">Edit</a>
                        </td>
                        <td class="tdc">
                            <a href="{{ url('teams/'.$team->id.'/delete') }}" class="">Delete</a>
                        </td>
                        <td class="tdc">
                            <a href="{{ url('teams/'.$team->id) }}" class="">View</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
    </x-layout-admin>