<x-admin-layout>
    <div class="p-6">

        @if (session('status'))
            <div class="text-green-500">{{ session('status') }}</div>
        @endif

        <div class="px-2 flex justify-between mt-3 h-8">
            <h3 class="py-1">Roles</h3>
        </div>

        <div class="flex mt-5 flex rounded border border-gray-200 p-2">
            <table class="flex-1">
                <thead class="flex-1">
                <tr>
                    <th class="thl">Team</th>
                    <th class="thl">Role (id)</th>
                    <th class="thl flex-1">Permissions (id)</th>
                    <th class="thc">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($roles as $role)

                    <tr class="hover:bg-stone-100">
                        <!-- Team -->
                        <td class="tdl">
                            @if (isset($teamNames[$role->team_id]))
                                @foreach ($teamNames[$role->team_id] as $team)
                                    <p>{{ $team }}</p>
                                @endforeach
                            @else
                                <p>No roles assigned</p>
                            @endif
                        </td>

                        <!-- Role Name -->
                        <td class="tdl">{{ $role->name }} ({{ $role->id }})</td>
                        <!-- Role Permissions -->
                        <td class="tdl">
                            @if($role->permissions->isEmpty())
                                <p>-</p>
                            @else
                                @foreach ($role->permissions as $permission)
                                    <p>{{ $permission->name }} ({{ $permission->id }})</p>
                                @endforeach
                            @endif
                        </td>

                        <!-- Action Buttons -->
                        <td class="tdc space-x-4">
                            <a href="{{ url('roles/'.$role->id.'/give-permissions') }}" class="">Edit
                                Permission</a>
                            <a href="{{ url('roles/'.$role->id) }}" class="">View</a>
                        </td>

                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>
</x-admin-layout>