<x-admin-layout>

    <!-- header row -->
    <div class="mt-5 px-6">
        <a href="{{ url('teams/'.$team->id) }}" class="">< Back</a>
        <h2 class="">Edit Team</h2>
    </div>
    <!-- Form -->
    <form class="" action="{{ url('teams/'.$team->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="px-6">
            <div class="border border-gray-200 p-2">
                <!-- Enter Team Name -->
                <div class="flex mb-3">
                    <label class="mr-2 w-36 py-2" for="name">Team name: </label>
                    <input
                            type="text"
                            name="name"
                            value="{{ $team->name }}"
                            class="p-2 flex-grow rounded-s"/>
                </div>
                <!-- Enter Team Description -->
                <div class="flex mb-3">
                    <label class="mr-2 w-36 py-2" for="description">Team description: </label>
                    <input
                            type="text"
                            name="description"
                            value="{{ $team->description }}"
                            class="p-2 flex-grow rounded-s"/>
                </div>
                <!-- Submit button -->
                <div class="flex mb-3 mt-6">
                    <button type="submit" class="flex-1 btn">Update</button>
                </div>
            </div>
        </div>
    </form>
</x-admin-layout>

