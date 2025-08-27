<x-user-layout>
    <div class="px-6 mt-6">
        <a href="{{ route('yacht.system.index', [$user->id, $yacht->id]) }}">&lt; Back</a>
        <h2 class="text-xl font-semibold mt-4">Clone Specification Tree</h2>
        <p class="mt-2 text-gray-600">
            Clone <strong>SpcNode #{{ $spcNode->id }}</strong> ({{ $spcNode->node ?? 'unnamed' }})
            into Yacht <strong>#{{ $yacht->id }}</strong>.
        </p>

        <form class="mt-6" method="POST"
              action="{{ route('yacht.system.clone.from-spcNode.store', ['user' => $user->id, 'yacht' => $yacht->id,  'languageId' => $languageId = '1', 'spcNode' => $spcNode->id]) }}">
            @csrf
            <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Clone now</button>
        </form>
    </div>
</x-admin-layout>
