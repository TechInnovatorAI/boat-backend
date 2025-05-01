<x-user-layout>
    <div class="py-6 px-8 max-w-5xl mx-auto bg-white rounded-lg shadow-md">

        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-4 space-x-1">
            <a href="/user/dashboard" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="/user/yacht" class="hover:underline">Companies</a>
            <span>&gt;</span>
            <span class="text-gray-700">{{ $company->name }}</span>
        </nav>

        <!-- Session & Validation -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>

        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-semibold text-gray-800">Company: {{ $company->name }}</h2>
            <!-- Buttons -->
            <div class="space-x-2">
                <a href="{{ url('user/yacht/' . $company->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Edit</a>
                <a href="{{ url('user/yacht/' . $company->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600">Delete</a>
            </div>
        </div>

        <hr class="mb-6">

        <!-- Yacht Information Group -->
        <div class="space-y-4 text-sm text-gray-700">

            <!-- Company Name -->
            <div class="flex">
                <span class="w-48 font-medium">Name:</span>
                <span>{{ $company->name ?? '' }}</span>
            </div>

            <!-- Company Description -->
            <div class="flex">
                <span class="w-48 font-medium">Description:</span>
                <span>{{ $company->description ?? '' }}</span>
            </div>

            <!-- Company Sector -->
            <div class="flex">
                <span class="w-48 font-medium">Country:</span>
                <span>{{ $company->sector ?? '' }}</span>
            </div>

        </div>

        <!-- CSRF -->
        <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">

    </div>
</x-user-layout>
