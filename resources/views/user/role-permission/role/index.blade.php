<x-admin-layout>
    <div class="px-6">
        <div class="mt-5">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="mt-3">
                <div class="flex rounded border border-gray-200 p-2">
                    <h4 class="flex-1">Roles
                        <a href="{{ url('roles/create') }}" class="btn float-end">Add Role</a>
                    </h4>
                </div>
            </div>

            <div class="mt-5 flex rounded border border-gray-200 p-2">
                <table class="table-fixed flex-1">
                    <thead>
                    <tr>
                        <th>id</th>
                        <th>Permission Name</th>
                        <th class="">Action</th>
                        <th class="">Action</th>
                        <th class="">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td>
                                <a href="{{ url('roles/'.$role->id.'/give-permissions') }}" class="btn">Add / Edit Role
                                    Permission</a>
                            </td>
                            <td>
                                <a href="{{ url('roles/'.$role->id.'/edit') }}" class="btn">Edit</a>
                            </td>
                            <td>
                                <a href="{{ url('roles/'.$role->id.'/delete') }}" class="btn">Delete</a>
                            </td>
                            <td>
                                <a href="{{ url('roles/'.$role->id) }}" class="btn">View</a>
                            </td>

                        </tr>
                    @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>

    </div>

    </x-layout-admin>