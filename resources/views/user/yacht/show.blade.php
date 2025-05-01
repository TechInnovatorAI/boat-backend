<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="/user/dashboard" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="/user/yacht" class="hover:underline">My Yachts</a>
            <span>&gt;</span>
            <span class="text-gray-700">{{ $yacht->name }}</span>
        </nav>

        <!-- Session & Validation -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>

        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2>Yacht: {{ $yacht->name }}</h2>
            <div class="space-x-2">
                <a href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Edit</a>
                <a href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600">Delete</a>
            </div>
        </div>

        <hr class="mb-6">

        <!-- Yacht Information Group -->
        <div class="space-y-4 text-gray-700">

            <!-- Yacht Name -->
            <div class="flex">
                <span class="w-48 font-medium">Name:</span>
                <span>{{ $yacht->name ?? '' }}</span>
            </div>

            <!-- Yacht Model -->
            <div class="flex">
                <span class="w-48 font-medium">Make:</span>
                <span>{{ $yacht->yachtModel->make->make ?? '' }}</span>
            </div>

            <!-- Yacht Model -->
            <div class="flex">
                <span class="w-48 font-medium">Model:</span>
                <span>{{ $yacht->yachtModel->model ?? '' }}</span>
            </div>


            <!-- Yacht Manufacturer -->
            <div class="flex">
                <span class="w-48 font-medium">Manufacturer:</span>
                <span>{{ $yacht->yachtModel->company->name ?? '' }}</span>
            </div>

            <!-- Yacht Country -->
            <div class="flex">
                <span class="w-48 font-medium">Country:</span>
                <span>{{ $yacht->country->name    ?? '' }}</span>
            </div>

            <!-- Yacht Build Date -->
            <div class="flex">
                <span class="w-48 font-medium">Year:</span>
                <span>{{ $yacht->build_date?->format('Y') ?? '' }}</span>
            </div>

        </div>

        <!-- CSRF -->
        <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">

    </div>
</x-user-layout>
