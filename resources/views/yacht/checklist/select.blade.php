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
        <a href="{{ route('yacht.event.index', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}"
           class="hover:underline">Events</a>
        <span>&gt Checklists</span>
    </nav>

    <!-- Heading -->
    <h2 class="text-2xl font-semibold text-left my-6">Create New Yacht Event</h2>

        <!-- Form -->
        <section class="flex items-center justify-left">
        <form class="w-full max-w-xl" action="{{ route('yacht.checklist.select.submit', ['user' => auth()->id(), 'yacht' => $yacht->id]) }}" method="POST">
            @csrf

            <!-- Checklist  -->
            <div class="flex mb-4">
                <div class="w-1/3">
                    <label for="checklist_id" class="block font-medium">Checklist:</label>
                </div>

                <div class="flex-grow">
                    <select
                            id="checklist_id"
                            name="checklist_id"
                            class="bg-gray-200 border border-gray-400 rounded px-6 py-2 w-full"
                    >
                        <option value="" disabled {{ old('checklist_id') ? '' : 'selected' }}>Select Checklist</option>
                        @foreach($checklists as $list)
                            <option value="{{ $list->id }}" {{ old('checklist_id') == $list->id ? 'selected' : '' }}>{{ $list->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Errors -->

                @error('checklist_id')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

{{--            @if($errors->any())
                <ul class="px-4 py-2 mb-4 bg-red-100 border border-red-300 rounded">
                    @foreach($errors->all() as $error)
                        <li class="text-red-600">{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
--}}
            <div class="flex justify-end ml-4">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 transition">
                    Select
                </button>
            </div>
            </div>
        </form>
    </section>



</div>
</x-user-layout>
