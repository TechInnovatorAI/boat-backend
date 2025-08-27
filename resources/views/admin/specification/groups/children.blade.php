<x-admin-layout>
        <section>
            <div class="p-6">
            <!-- Breadcrumb -->
                <div class="py-0">
                    <a href="{{ route('specification.group.index') }}">Specification Groups</a> &#62; {{ $spcGroup->name }}
                </div>

                <div class="px-0 flex justify-between mt-3 h-8">
                    <h3 class="py-1">Specification Category > {{ $spcGroup->name  }}</h3>
                    <a href="{{ route('specification.group.child.create', ['group' => $spcGroup->id]) }}" class="btn-yt1">Create Category</a>
                </div>
                @if (session('status'))
                    <div class="text-green-500">{{ session('status') }}</div>
               @endif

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

                    @foreach ($children as $child)
                        <tr class="hover:bg-stone-100">
                            <td class="tdc" name="id">{{ $child->id }}</td>
                            <td class="tdl">{{ $child->name }}</td>
                            <td class="tdl flex-1">{{ $child->description }}</td>
                            <td class="tdc">
                                <a href="{{ route('specification.group.child.edit', $child->id ) }}" class="mr-4">Edit</a>
                                <a href="{{ url('specifications/'.$child->id.'/delete') }}" class="mr-4">Delete</a>
                                <a href="{{ route('specification.group.grandchildren', ['group' => $spcGroup->id, 'group2' => $child->id]) }}" class="mr-4">View</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
</x-admin-layout>