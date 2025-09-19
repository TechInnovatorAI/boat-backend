
<x-user-layout>

    <div class="py-6 px-8 max-w-6xl mx-auto bg-white">

    <!-- Breadcrumb -->
    <nav class="text-gray-500 mb-4 space-x-1">
        <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
        <span>&gt</span>
        <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">Yachts</a>
        <span>&gt</span>
        <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}"
           class="hover:underline">{{ $yacht->name }}</a>
        <span>&gt</span>
        <a href="{{ route('yacht.checklist.index', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}"
           class="hover:underline">Checklists</a>
        <span>&gt {{$checklist->name }}</span>
    </nav>

        <h2 class="text-2xl font-semibold mb-2">{{ $checklist->name }}</h2>
        @if($checklist->description)
            <p class="text-gray-600 mb-6">{{ $checklist->description }}</p>
        @endif

        <div class="overflow-hidden rounded-lg border border-gray-200">
            <table class="min-w-full text-left">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600">#</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 text-left">Label</th>
                    <th class="px-6 py-3 font-semibold text-gray-600">Required</th>
                    <th class="px-6 py-3 font-semibold text-gray-600">Description</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                @forelse($items as $idx => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-3 text-gray-500">{{ $idx + 1 }}</td>
                        <td class="px-6 py-3 font-medium text-gray-900 text-left">
                            {{ $item->label }}
                            @if($item->code)
                                <span class="ml-2 text-xs text-gray-500">({{ $item->code }})</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            @if($item->required)
                                <span class="inline-block text-xs px-2 py-1 rounded bg-red-100 text-red-700">Required</span>
                            @else
                                <span class="inline-block text-xs px-2 py-1 rounded bg-gray-100 text-gray-600">Optional</span>
                            @endif
                        </td>
                        <td class="px-6 py-3 text-gray-700">{{ $item->description ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                            No items on this checklist yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-user-layout>


