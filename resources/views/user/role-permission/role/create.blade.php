<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('user') }}" class="">< Back</a>
            <h2 class="">Create Role</h2>

        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="px-6">
            <div class=" border border-gray-200 p-2">
                <form class="" action="{{ route('roles.index') }}" method="POST">
                    @csrf
                    <select class="">
                        <!-- Enter Role Name -->
                        <label class="" for="">Role name: </label>
                        <input type="text" name="name" class="flex-grow  rounded-s"/>

                        <!-- Select a Team -->
                        <label class="" for="">Select a Team: </label>
                        <select
                                type="integer"
                                id="team_id"
                                name="team_id"
                                value="{{ old('team_id') }}"
                                required
                        >
                            <option>select a team</option>

                            @foreach($teams as $team)
                                <option value="{{ $team->id }}">{{ $team->name }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn">Save</button>
            </div>
            </form>
        </div>
        </div>
        </div>
        </div>
    </section>

    </x-layout-admin>

