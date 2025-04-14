<x-admin-layout>
    <section id="heading">
        <div class="p-6">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="px-2 flex justify-between mt-3 h-8">
                <h3 class="py-1">Permissions</h3>
                <a href="{{ route('permissions.create') }}" class="btn-yt1">Add Permissions</a>
            </div>
    </section>
    <section>
        <div class="mt-5 flex rounded border border-gray-200 p-2">
            <table class="table-fixed flex-1">
                <thead>
                <tr>
                    <th class="thc">id</th>
                    <th class="thl">Permission Name</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                    <th class="thc">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($permissions as $permission)
                    <tr class="hover:bg-stone-100">
                        <td class="tdc">{{ $permission->id }}</td>
                        <td class="tdl">{{ $permission->name }}</td>
                        <td class="tdc">
                            <a href="{{ url('permissions/'.$permission->id.'/edit') }}" class="">Edit</a>
                        </td>
                        <td class="tdc">
                            <a href="{{ url('permissions/'.$permission->id.'/delete') }}" class="">Delete</a>
                        </td>
                        <td class="tdc">
                            <a href="{{ url('permissions/'.$permission->id) }}" class="">View</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </section>
</x-admin-layout>