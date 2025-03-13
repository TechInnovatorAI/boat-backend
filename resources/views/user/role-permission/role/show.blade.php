<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('roles') }}" class="">< Back</a>
            <h2 class="">View Permission</h2>
        </div>
    </section>
    <section>
        <!-- Table -->
        <div class="mt-5 flex rounded border border-gray-200 p-2">
            <table class="table-fixed flex-1">
                <thead>
                <tr>
                    <th>id</th>
                    <th>Permission Name</th>
                    <th class=""></th>
                    <th class=""></th>
                    <th class=""></th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>{{ $role->id }}</td>
                    <td>{{ $role->name }}</td>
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
                </tbody>
            </table>
        </div>
    </section>
    </x-layout-admin>