<x-user-layout>
    <section>

        <div class="p-6">
            @if (session('status'))
                <div class="text-green-500">{{ session('status') }}</div>
            @endif

            <div class="flex justify-between mt-3 h-8">
                <h3 class="py-1">Select Yacht System Parent</h3>
            </div>

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
            <span>&#62;</span>
            <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">My Yachts</a>
            <span>&#62;</span>
            <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}" class="hover:underline">{{ $yacht->name }}</a>
            <span>&#62;</span>
            <a href="{{ route('yacht.system.index', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}" class="hover:underline">Systems</a>
            <span>&#62;</span>
            Select Group
            <span></span>
        </nav>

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

                @foreach ($spcGroups as $spcGroup)

                    <tr class="hover:bg-stone-100">
                        <td class="tdc" name="id">{{ $spcGroup->id }}</td>
                        <td class="tdl">{{ $spcGroup->name }}</td>
                        <td class="tdl flex-1">{{ $spcGroup->description }}</td>
                        <td class="tdc">
                            <a href="{{ route('yacht.system.clone.select.children', ['user' => $user, 'yacht' => $yacht, 'group' => $spcGroup->id] ) }}" class="mr-4">View</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-admin-layout>