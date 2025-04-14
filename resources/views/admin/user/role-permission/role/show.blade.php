<x-admin-layout>
    <!-- header row -->
    <div class="mt-5 px-4">
        <a href="{{ url('roles') }}" class="">< Back</a>
        <h2 class="">View Role</h2>
    </div>
    <!-- new section -->
    <div class="mt-5 px-4">
        <div class="mt-5 rounded border border-gray-200 p-2">
            <!-- Role id -->
            <div class="flex">
                <label class="mr-2 w-36 py-2">id</label>
                <p class="p-1 rounded-s">{{ $role->id }}</p>
            </div>
            <!-- Role Name -->
            <div class="flex">
                <label class="mr-2 w-36 py-2">Role</label>
                <p class="p-1 rounded-s">{{ $role->name }}</p>
            </div>
            <!-- Role Team -->
            <div class="flex">
                <p class="mr-2 w-36 py-2">Team</p>
                @if (!empty($role->team_id))
                    @foreach ($teams as $team)
                        {{ $team->name }}
                    @endforeach
                @endif
            </div>
            <!-- Role Permissions -->
            <div class="flex">
                <p class="mr-2 w-36 py-2">Permissions</p>
                <p class="p-1 rounded-s">
                @foreach($permissions as $permission)
                    {{ $permission->name }}
                @endforeach

            </div>
        </div>
    </div>
    <!-- Buttons -->
    <div class="flex px-4 mt-3 space-x-2">
        <a href="{{ url('roles/'.$role->id.'/edit') }}" class="btn-yt">Edit</a>
        <a href="{{ url('roles/'.$role->id.'/delete') }}" class="btn-yt">Delete</a>
    </div>

</x-admin-layout>