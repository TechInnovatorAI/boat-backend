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
                    <th class="thl">Description</th>
                    <th class="thl flex-1">Type</th>
                    <th class="thc">Identifier</th>
                    <th class="thc">Other</th>
                    <th class="thc">Action</th>
                </tr>
                </thead>
                <tbody class="">

                @foreach ($spcNodes as $spcNode)

                    <tr class="hover:bg-stone-100">
                        <td class="tdc">{{ $spcNode->id }}</td>
                        <td class="tdl">{{ optional($spcNode->item)->name ?? '—' }}</td>
                        <td class="tdl">{{ optional(optional($spcNode->item)->type)->description ?? '—' }}</td>
                        <td class="tdl">{{ optional(optional($spcNode->item)->type)->name ?? '—' }}</td>


                    @foreach ($spcNode->texts as $t)
                            <td class="tdc">{{ $t->identifier }}</td>
                            <td class="tdc">{{ $t->text }}</td>
                    @endforeach
                        <td><a href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}"
                               class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600 mr-4">View</a>
                            <a href="{{ route('yacht.system.clone.from-spcNode.create', ['user' => auth()->id(), 'yacht' => $yacht->id, 'spcNode' => $spcNode->id]) }}"
                               class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600">Clone</a>
                        </td>


                    </tr>
                @endforeach


                </tbody>
            </table>
        </div>

    </section>
</x-admin-layout>