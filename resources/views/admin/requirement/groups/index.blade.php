<x-admin-layout>
    <section>
        <div class="p-6">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="px-2 flex justify-between mt-3 h-8">
                <h3 class="py-1">Requirement Groups </h3>
                <a href="{{ route('requirement.group.create') }}" class="btn-yt1">Create Group</a>
            </div>
    </section>
    <section>
        <div class="flex flex-col mt-5 rounded border border-gray-200 p-2">
            <table class="">
                <thead class="">
                <tr class="">
                    <th class="thc">id</th>
                    <th class="thl">Name</th>
                    <th class="thl flex-1">Description</th>
                    <th class="thc">Action</th>
                </tr>
                </thead>
                <tbody class="">

                @foreach ($reqGroups as $reqGroup)

                    <tr class="hover:bg-stone-100">
                        <td class="tdc" name="id">{{ $reqGroup->id }}</td>
                        <td class="tdl">{{ $reqGroup->name }}</td>
                        <td class="tdl flex-1">{{ $reqGroup->description }}</td>
                        <td class="tdc">
                            <div class="flex space-x-2">
                                <a href="{{ route('requirement.group.edit', $reqGroup->id) }}"
                                   class="text-blue-600 hover:underline">Edit</a>
                                <a href="{{ url('requirements/'.$reqGroup->id.'/delete') }}"
                                   class="">Delete</a>
                                <a href="{{ route('requirement.node.parents', ['group' => $reqGroup->id]) }}" class="">View</a>

                                <div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>