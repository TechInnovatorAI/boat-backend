<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('teams') }}" class="">< Back</a>
            <h2 class="">View Team</h2>
        </div>
    </section>
    <section>
        <!-- Table -->
        <div class="flex flex-col mt-5 flex rounded border border-gray-200 p-2">
            <table class="">
                <thead>
                <tr>
                    <th class="thc">id</th>
                    <th class="thl">Team Name</th>
                    <th class="thl">Description</th>
                    <th class="thl flex-1">Roles</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="tdc">{{ $team->id }}</td>
                    <td class="tdl">{{ $team->name }}</td>
                    <td class="tdl">{{ $team->description }}</td>
                    <td class="tdl flex-1">

                        @foreach ($roles as $role)
                            <p>{{ $role }}</p>
                        @endforeach

                    </td>
                    <td class="tdc">
                        <a href="{{ url('teams/'.$team->id.'/edit') }}" class="">Edit</a>
                    </td>
                    <td class="tdc">
                        <a href="{{ url('teams/'.$team->id.'/delete') }}" class="">Delete</a>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>
    </x-layout-admin>