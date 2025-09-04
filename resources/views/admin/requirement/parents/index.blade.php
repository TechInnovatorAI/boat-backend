<x-admin-layout>
    <section>
        <div class="p-6">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

                <!-- Heading -->
                <div class="px-2 flex justify-between mt-3 h-8">
                <h3 class="py-1">Requirement Node Parents </h3>

                    <!-- Create Parent -->
                <a href="{{ route('requirement.node.parent.create', ['group' => $group->id]) }}"
                   class="btn-yt1">Create Parent Node</a>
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

                @foreach ($parents as $parent)

                    <tr class="hover:bg-stone-100">
                        <td class="tdc" name="id">{{ $parent->id }}</td>
                        <td class="tdl">{{ $parent->text ?? '—' }}</td>
                        <td class="tdl flex-1">{{ $parent->description }}</td>
                        <td class="tdc">
                            <div class="flex space-x-2">
                                <a href="{{ route('requirement.group.edit', $group->id) }}"
                                   class="text-blue-600 hover:underline">Edit</a>
                                <a href="{{ url('requirements/'.$group->id.'/delete') }}"
                                   class="">Delete</a>
                                <a href="{{ route('requirement.node.children', ['group' => $group->id, 'parent' => $parent->id]) }}" class="">View</a>

                                <div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>