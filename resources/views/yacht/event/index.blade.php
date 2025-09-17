<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
            <span>&gt</span>
            <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">Yachts</a>
            <span>&gt</span>
            <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}"
               class="hover:underline">{{ $yacht->name }}</a>
            <span>&gt Events</span>
        </nav>

        <!-- Page Title + Actions -->
        <section class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Events</h2>
                @if (session('status'))
                    <div class="text-sm text-green-600 bg-green-100 rounded px-4 py-2 inline-block">
                        {{ session('status') }}
                    </div>
                @endif
            </div>
            <!--Button>Create New -->
            <div class="space-x-3 mt-4 sm:mt-0">
                <a href="{{ route('yacht.checklist.select.form', ['user' => auth()->id(), 'yacht' => $yacht->id]), }}"
                   class="inline-block px-5 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition">
                    Create New
                </a>
            </div>
        </section>

        <!-- Yacht Event List -->
        <section>
            <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 text-left">
                    <!-- Table Header -->
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 font-semibold text-gray-600 text-left">Id</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 text-left">Title</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 text-left">Kind</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 text-left">Node Category</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 text-left">Node Type</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 ">Started</th>
                        <th class="px-6 py-3 font-semibold text-gray-600 ">Finished</th>
                        <th class="px-6 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">{{ $event['id'] }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">{{ $event['title'] }}</td>
                            <td class="px-6 py-4 text-gray-700 text-left">{{ $event['kind'] ?? '-' }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">{{ $event['eventable']['type'] }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">{{ $event['eventable']['name'] }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $event['started_at'] ?->format('Y') ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $event['completed_at'] ?->format('Y') ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}"
                                   class="text-blue-600 hover:text-blue-800 font-semibold transition">
                                    View
                                </a>
                        </td>
                    </tr>
                        {{-- Nested check items --}}
                        @foreach($event['check_items'] as $item)
                            <tr class="bg-gray-50">
                                <td></td>
                                <td colspan="6" class="px-12 py-2 text-gray-600">
                                    • {{ $item['label'] }}
                                    @if($item['required']) <span class="text-red-500">*</span>@endif
                                    @if($item['result_status_id'])
                                        <span class="ml-2 text-sm text-gray-500">({{ $item['result_status_id'] }})</span>
                                    @endif
                                </td>
                                <td></td>
                            </tr>
                        @endforeach
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                            You don't have any yachts yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
</div>
</x-user-layout>
