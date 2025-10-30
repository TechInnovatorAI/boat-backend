<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">Yachts</a>
            <span>&gt;</span>
            <span class="text-gray-700">{{ $yacht->name }}</span>
        </nav>

        <!-- Session & Validation -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>

        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">MV {{ $yacht->name }}</h2>
            <div class="space-x-2">
                <a href="{{ route('yacht.edit', ['user' => $userId, 'yacht' => $yacht->id]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Edit</a>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex items-center justify-between mb-4">
            <div class="space-x-2">
                <!-- Button>System>Parents Nodes-->
                <a href="{{ route('yacht.system.parents', ['user' => $userId, 'yacht' => $yacht->id]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">System Parents</a>
                <!-- Button>Systems-->
                <a href="{{ route('yacht.system.index', ['user' => $userId, 'yacht' => $yacht->id]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">System All</a>
                <!-- Button>Events-->
                <a href="{{ route('yacht.event.index', ['user' => $userId, 'yacht' => $yacht->id]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Events</a>
                <!-- Button>Measures-->
                <a href="{{ route('yacht.measure.index', ['user' => $userId, 'yacht' => $yacht->id]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Measures</a>
                <!-- Button>Crew-->
                <a href="{{ url('user/yacht/' . $yacht->id .'/crew/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Crew</a>
                <!-- Documents -->
                <a href="{{ route('yacht.document.index', ['user' => $userId, 'yacht' => $yacht->id]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Documents</a>
                <!-- Checklists -->
                <a href="{{ route('yacht.checklist.index', ['user' => $userId, 'yacht' => $yacht->id]) }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Checklists</a>
            </div>
        </div>

        <hr class="mb-6">

        <!-- Yacht Information -->
        <div class="space-y-4 text-gray-700">

            <!-- Yacht Id -->
            <div class="flex">
                <span class="w-48 font-medium">Id:</span>
                <span>{{ $yacht->id ?? '' }}</span>
            </div>

            <!-- Yacht Name -->
            <div class="flex">
                <span class="w-48 font-medium">Name:</span>
                <span>{{ $yacht->name ?? '' }}</span>
            </div>

            <!-- Type -->
            <div class="flex">
                <span class="w-48 font-medium">Type:</span>
                <span>{{ $yacht->type ?? '' }}</span>
            </div>

            <!-- Yacht Item -->
            <div class="flex">
                <span class="w-48 font-medium">Item (Shortname):</span>
                <span>{{ $yacht->itemName ?? '' }}</span>
            </div>

            <!-- Yacht Make -->
            <div class="flex">
                <span class="w-48 font-medium">Make:</span>
                <span>{{ $yacht->make ?? '' }}</span>
            </div>

            <!-- Yacht Model -->
            <div class="flex">
                <span class="w-48 font-medium">Model:</span>
                <span>{{ $yacht->model2 ?? '' }}</span>
            </div>

            <!-- Yacht Manufacturer -->
            <div class="flex">
                <span class="w-48 font-medium">Manufacturer:</span>
                <span>{{ $yacht->manufacturer2 ?? '' }}</span>
            </div>

            <!-- Yacht Country -->
            <div class="flex">
                <span class="w-48 font-medium">Country:</span>
                <span>{{ $yacht->country    ?? '' }}</span>
            </div>

            <!-- Yacht Build Date -->
            <div class="flex">
                <span class="w-48 font-medium">Year:</span>
                <span>{{ $yacht->buildDate ? \Carbon\Carbon::parse($yacht->buildDate)->format('Y') : '' }}</span>
            </div>

        </div>


    </div>

</x-user-layout>
