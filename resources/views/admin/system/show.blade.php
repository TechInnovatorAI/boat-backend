<x-admin-layout>
    <div class="py-6 px-8 max-w-5xl mx-auto bg-white rounded-lg shadow-md">

        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-4 space-x-1">
            <a href="/user/dashboard" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="/yacht" class="hover:underline">Yacht Models</a>
            <span>&gt;</span>
            <span class="text-gray-700">{{ $yachtModel->make->name }} {{ $yachtModel->name }}</span>
        </nav>

        <!-- Session & Validation -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>

        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-semibold text-gray-800">{{ $yachtModel->make->name }} {{ $yachtModel->name }}</h2>
            <div class="space-x-2">
                <a href="{{ url('user/yacht/' . $yachtModel->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Edit</a>
                <a href="{{ url('user/yacht/' . $yachtModel->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600">Delete</a>
            </div>
        </div>

        <hr class="mb-6">

        <!-- Yacht Information Group -->
        <div class="space-y-4 text-sm text-gray-700">

            <!-- Inventory Type -->
            <div class="flex">
                <span class="w-48 font-medium">Type:</span>
                <span>{{ $yachtModel->type->name ?? '' }}</span>
            </div>

            <!-- Yacht Make -->
            <div class="flex">
                <span class="w-48 font-medium">Make:</span>
                <span>{{ $yachtModel->make->name ?? '' }}</span>
            </div>

            <!-- Yacht Model -->
            <div class="flex">
                <span class="w-48 font-medium">Model:</span>
                <span>{{ $yachtModel->name    ?? '' }}</span>
            </div>

            <!-- Yacht Builder -->
            <div class="flex">
                <span class="w-48 font-medium">Manufacturer:</span>
                <span>{{ $yachtModel->company->name }}</span>
            </div>

            <!-- Yacht Builder Address -->
            <div class="flex">
                <span class="w-48 font-medium">Builder address:</span>
                <span>{{ $yachtModel->company->address }}</span>
            </div>

        </div>

        <!-- CSRF -->
        <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">

    </div>
</x-admin-layout>
