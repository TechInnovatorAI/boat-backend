<x-admin-layout>
    <section>
        <div class="p-6">

            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="px-2 flex justify-between mt-3 h-8">
                <h3 class="py-1">Specification Categories </h3>
                <a href="{{ route('specification.category.create') }}" class="btn-yt1">Create Category</a>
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

                @foreach ($specificationCategories as $specificationCategory)

                    <tr class="hover:bg-stone-100">
                        <td class="tdc" name="id">{{ $specificationCategory->id }}</td>
                        <td class="tdl">{{ $specificationCategory->name }}</td>
                        <td class="tdl flex-1">{{ $specificationCategory->description }}</td>
                        <td class="tdc">
                            <a href="{{ url('specifications/'.$specificationCategory->id.'/edit') }}"
                               class="mr-4">Edit</a>
                            <a href="{{ url('specifications/'.$specificationCategory->id.'/delete') }}"
                               class="mr-4">Delete</a>
                            <a href="{{ url('specification_category/'.$specificationCategory->id) }}"
                               class="">View</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>