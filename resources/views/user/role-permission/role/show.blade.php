<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('roles') }}" class="">< Back</a>
            <h2 class="">View Role</h2>
        </div>
    </section>
    <section>
        <!-- Table -->
        <div class="mt-5 flex rounded border border-gray-200 p-2">
            <table class="table-fixed flex-1">
                <thead>
                <tr>
                    <th class="thc">id</th>
                    <th class="thl">Role</th>
                    <th class="thl">Team</th>
                    <th class="thl">Permissions</th>
                    <th class="thc">Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr class="hover:bg-stone-100">
                    <td class="tdc">{{ $role->id }}</td>
                    <td class="tdl">{{ $role->name }}</td>
                    <td class="tdl flex-1">
                        @if (!empty($role->team_id))
                            @foreach ($teams as $team)
                                {{ $team->name }}
                            @endforeach
                        @endif
                    </td>

                    <td class="tdl">
                        @foreach($permissions as $permission)
                            <p class="flex">{{ $permission->name }}</p>
                        @endforeach
                    </td>
                    <td class="tdc">
                        <a href="{{ url('roles/'.$role->id.'/edit') }}" class="">Edit</a>
                        <a href="{{ url('roles/'.$role->id.'/delete') }}" class="">Delete</a>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>
    </x-layout-admin>