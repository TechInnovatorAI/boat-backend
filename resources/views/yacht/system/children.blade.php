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
            <span>&gt</span>
            <a href="{{ route('yacht.system.parents', ['user' => auth()->id(), 'yacht' => $yacht->id, 'parent' => $parent->id]) }}"
               class="hover:underline">Systems</a>
            <span>&gt</span>
            <span class="text-gray-700">{{ $parent->node }}</span>
        </nav>

        <!-- Session & Validation -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>

        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2>{{ $yacht->name }} Systems</h2>
            <div class="space-x-2">
                <a href="{{ route('yacht.system.clone.select.parent', ['user' => $user->id, 'yacht' => $yacht->id]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Create</a>
                </div>
        </div>

        <hr class="mb-6">

        @if ($emptyState)
            <div class="rounded border p-4 text-gray-700 bg-gray-50 mb-5">
                No systems set up for this yacht yet.
                <a href="{{ route('yacht.system.clone.select.parent', ['user' => $user->id, 'yacht' => $yacht->id]) }}"
                   class="ml-2 text-blue-600 underline">Clone a system</a>
            </div>

            <div class="rounded border p-4 text-gray-700 bg-gray-50">
                No systems set up for this yacht yet.
                <a href="{{ route('yacht.system.clone.select.parent', ['user' => $user->id, 'yacht' => $yacht->id]) }}"
                   class="ml-2 text-blue-600 underline">Create a system (TO DO)</a>
            </div>
        @else
            <!-- Specification - Yacht Systems -->
            @include('yacht.system.partials.system-node', ['nodes' => $rootNodes])
        @endif
    </div>

</x-user-layout>
