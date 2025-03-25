<x-admin-layout>
    <!-- header row -->
    <section class="mt-5 px-6">
        @if (session('status'))
            <div class="text-green-500">{{ session('status') }}></div>
        @endif
        <div class="">
            <div class="flex space-x-2">
                <a href="{{ url('teams/') }}" class="">Teams</a>
                <p>> Add Roles</p>
            </div>
            <h2 class="">Team: {{ $team->name }}</h2>
        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class="border border-gray-200 p-2">
                        <form class="" action="{{ url('teams/'.$team->id.'/add-roles') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                @error('role')
                                <span>{{ $message }}</span>
                                @enderror

                                <label class="" for="">Roles</label>
                                <div class="mb-3">
                                    @foreach($teamRoleNames as $name)
                                        <div class="col-md-2 p-5">
                                            <label for="">
                                                <input
                                                        type="checkbox"
                                                        name="role[]"
                                                        value="{{ $name }}"
                                                        {{ in_array($teamRole->id, $teamRoles) ? 'checked':'' }}
                                                />
                                                {{ $teamRole->name }}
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

</x-admin-layout>

