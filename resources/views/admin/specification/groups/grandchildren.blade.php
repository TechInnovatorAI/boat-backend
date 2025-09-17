<x-admin-layout>




    <div class="px-2 flex justify-between mt-3 h-8">
        <h2>Requirement Group: {{ $group2->name  }} </h2>
    </div>




    <!--- CatalogStatus --->
    @if (session('status'))
        <div class="text-green-500">{{ session('status') }}</div>
    @endif

    <!--- Categories --->
        <section>
            <div class="p-6">
                <!-- Breadcrumb -->
                <div class="py-1">
                    <a href="{{ route('specification.group.index') }}">Specification Groups</a> &#62; <a href="{{ route('specification.group.children', $parent->id) }}">{{ $parent->name }}</a>
                    <span>&#62; {{ $group2->name }}</span>
                </div>

                <!-- Heading -->
                <div class="px-0 flex justify-between mt-3 h-8">
                    <h3 class="py-1">Specification Category > {{ $group2->name  }}</h3>
                    <a href="{{ route('specification.group.grandchild.create', ['group' => $group, 'group2' => $group2 ]) }}"
                       class="btn-yt1">Create New Specification Sources</a>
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
                                <a href="{{ route('specification.nodes.index', $child['id']) }}" class="mr-4">View</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>



</x-admin-layout>