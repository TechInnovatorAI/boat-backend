<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="/user/dashboard" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="/user/yacht" class="hover:underline">My Yachts</a>
            <span>&gt;</span>
            <a href="/user/yacht/{{ $yacht->id }}" class="hover:underline">{{ $yacht->name }}</a>
            <span>&gt;</span>
            <span class="text-gray-700">Systems</span>
        </nav>

        <!-- Session & Validation -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>

        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2>{{ $yacht->name }} Systems</h2>
            <div class="space-x-2">
                <a href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Edit</a>
                <a href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600">Delete</a>
            </div>
        </div>

        <hr class="mb-6">

        <!-- Specification - Yacht Systems -->
        @include('user.yacht.partials.user-system-node', ['nodes' => $rootNodes])
    </div>

</x-user-layout>
