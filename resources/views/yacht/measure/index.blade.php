<x-user-layout>
    <main class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">Yachts</a>
            <span>&gt;</span>
            <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht]) }}" class="hover:underline">{{ $yacht->name }}</a>
            <span>&gt; Measures</span>
        </nav>

        <!-- Page Heading -->
        <section class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Measures</h2>
                @if (session('status'))
                    <div class="text-sm text-green-600 bg-green-100 rounded px-4 py-2 inline-block">
                        {{ session('status') }}
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            <div class="space-x-3">
                <a href="{{ route('yacht.measure.create', ['user' => auth()->id(), 'yacht' => $yacht]) }}"
                   class="inline-block px-5 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition">
                    Create New
                </a>
            </div>
        </section>

        <!-- Measure List -->
        <section aria-labelledby="measures-table-caption">
            <div class="overflow-x-auto rounded-lg shadow-sm border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200 text-left">
                    <caption id="measures-table-caption" class="sr-only">Yacht Measures</caption>
                    <!-- Table Header -->
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-semibold text-gray-600 text-left">Id</th>
                        <th scope="col" class="px-6 py-3 font-semibold text-gray-600 text-left">Measure</th>
                        <th scope="col" class="px-6 py-3 font-semibold text-gray-600 text-left" >Base</th>
                        <th scope="col" class="px-6 py-3 font-semibold text-gray-600 text-left">Input</th>
                        <th scope="col" class="px-6 py-3 font-semibold text-gray-600">Actions</th>
                    </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="bg-white divide-y divide-gray-100">
                    @forelse($yachtMeasures as $measure)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">{{ $measure['id'] }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">{{ $measure['measure_name'] }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">{{ $measure['base_value'] }} {{ $measure['base_uom'] }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800 text-left">{{ $measure['input_value'] }} {{ $measure['input_uom'] }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}"
                                   class="text-blue-600 hover:text-blue-800 font-semibold transition">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                                You don't have any measures for your yacht yet.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <input type="hidden" name="_token" id="csrf_id" value="{{ csrf_token() }}">
    </main>
</x-user-layout>
