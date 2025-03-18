<x-admin-layout>
    <div class="p-6">

        @if (session('status'))
            <div class="text-green-500">{{ session('status') }}</div>
        @endif

        <div class="px-2 flex justify-between mt-3 h-8">
            <h3 class="py-1">Roles</h3>
            <a href="{{ url('roles/create') }}" class="btn-yt1">Add Role</a>
        </div>

        <div class="flex flex-col mt-5 flex rounded border border-gray-200 p-2">
            <table class="">
                <thead>
                <tr>
                    <th class="thc">id</th>
                    <th class="thl flex-1">Permission Name</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($roles as $role)
                    <tr class="hover:bg-stone-100">
                        <td class="tdc">{{ $role->id }}</td>
                        <td class="tdl">{{ $role->name }}</td>
                        <td class="tdc">
                            <a href="{{ url('roles/'.$role->id.'/give-permissions') }}" class="">Edit
                                Permission</a>
                        </td class="tdc">
                        <td class="tdc">
                            <a href="{{ url('roles/'.$role->id.'/edit') }}" class="">Edit</a>
                        </td>
                        <td class="tdc">
                            <a href="{{ url('roles/'.$role->id.'/delete') }}" class="">Delete</a>
                        </td>
                        <td class="tdc">
                            <a href="{{ url('roles/'.$role->id) }}" class="">View</a>
                        </td>

                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>
    </x-layout-admin>