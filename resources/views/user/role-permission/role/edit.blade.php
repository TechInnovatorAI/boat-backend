<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ url('roles/'.$role->id) }}" class="">< Back</a>
            <h2 class="">Edit Role</h2>

        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class=" border border-gray-200 p-2">
                        <form class="" action="{{ url('roles/'.$role->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="">
                                <label class="" for="">Role name: </label>
                                <input
                                        type="text"
                                        name="name" value="{{ $role->name }}"
                                        class="flex-grow  rounded-s"/>

                                <!-- Team Selector -->
                                <label class="" for="">Teams</label>
                                <div class="mb-3">
                                    @foreach($teams as $team)
                                        <div class="col-md-2 p-5">
                                            <label for="">
                                                <input
                                                        type="checkbox"
                                                        name="team_id"
                                                        value="{{ $team->id }}"
                                                        {{ in_array($team->id, $roleTeams) ? 'checked':'' }}
                                                />
                                                {{ $team->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <button type="submit" class="btn">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </x-layout-admin>

