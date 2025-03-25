<x-admin-layout>
    <!-- Heading & breadcrumb -->
    <div class="mt-5 px-6">
        <a href="{{ url('roles') }}" class="">< Back</a>
        <h2 class="">Create Role</h2>
    </div>

    <!-- Form -->
    <form class="" action="{{ route('roles.store', $id) }}" method="POST">
        @csrf
        <div class="px-6">
            <div class="border border-gray-200 p-4">

                <!-- Enter Role Name -->
                <div class="flex mb-3">
                    <label class="mr-2 w-36 py-2" for="name">Role name: </label>
                    <input
                            type="text"
                            name="name"
                            class="flex-grow rounded-s"
                    />
                </div>

                <!-- Select a Team -->
                <div class="flex mb-3">
                    <label
                            class="mr-2 w-36 py-1"
                            for="team_id"
                            name="team_id"
                            value="{{ $team->id }}">team:{{$team->name}} </label>
                    <select
                            class="p-2 flex-grow rounded-s border border-gray-200"
                            type="integer"
                            id="team_id"
                            name="team_id"
                            value="{{ old('team_id') }}"
                            required
                    >
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    </select>

                </div>

                <!-- Submit button -->
                <div class="flex mb-3 mt-6">
                    <button type="submit" class="flex-1 btn">Save</button>
                </div>
            </div>
        </div>
    </form>
</x-admin-layout>