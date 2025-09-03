<x-user-layout>
    <div class="py-6 px-8 max-w-8xl mx-auto bg-white ">

        <!-- Breadcrumb -->
        <nav class="text-gray-500 mb-4 space-x-1">
            <a href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}" class="hover:underline">Home</a>
            <span>&gt;</span>
            <a href="{{ route('fleet.index', ['user' => auth()->id()]) }}" class="hover:underline">Yachts</a>
            <span>&gt;</span>
             <a href="{{ route('yacht.show', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}" class="hover:underline">{{ $yacht->name }}</a>
            <span>&gt;</span>
            <span class="text-gray-700">Crew</span>
        </nav>

        <!-- Session & Validation -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>

        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <h2>{{ $yacht->name }} Crew</h2>
            <div class="space-x-2">
                <a href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded hover:bg-blue-700">Edit</a>
                <a href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}"
                   class="px-4 py-2 text-sm font-medium text-white bg-red-500 rounded hover:bg-red-600">Delete</a>
            </div>
        </div>

        <hr class="mb-6">

        <!-- Yacht Crew -->
        
        <table class="w-full table-auto border border-gray-200 shadow-sm rounded-lg">
            <thead class="bg-gray-100 text-left text-sm text-gray-600">
            <tr>
                <th class="px-4 py-2 border-b">ID</th>
                <th class="px-4 py-2 border-b">Name</th>
            </tr>
            </thead>
            <tbody class="text-sm text-gray-700">
            @foreach ($yacht->crewList as $member)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border-b">{{ $member->id }}</td>
                    <td class="px-4 py-2 border-b">{{ $member->name }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    </div>

</x-user-layout>
