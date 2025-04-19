<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('teams/'.$role->id) }}" class="">< Back</a>
            <h2 class="">Edit Role</h2>

        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="flex border border-gray-200 p-2">
            <form class="" action="{{ url('roles/'.$role->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="flex mb-2">
                    <label class="w-36" for="">Role name: </label>
                    <input
                            type="text"
                            name="name" value="{{ $role->name }}"
                            class="flex-grow  rounded-s"/>
                </div>
                <!-- Team Selector -->
                <div class="flex mb-2">
                    <label class="mr-2 w-36" for="">Teams</label>
                    <div class="mb-3">
                        @foreach($teams as $team)
                            <input
                                    type="checkbox"
                                    name="team_id"
                                    class=""
                                    value="{{ $team->id }}"
                                    {{ in_array($team->id, $roleTeams) ? 'checked':'' }}
                            />
                            {{ $team->name }}
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="btn">Update</button>
        </div>
        </form>
        </div>
        </div>
        </div>
        </div>
    </section>

</x-admin-layout>

