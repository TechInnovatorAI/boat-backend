<x-admin-layout>

    <!-- Header Section -->
    <section class="mt-5 px-6">
        @if (session('status'))
            <div class="text-green-500">{{ session('status') }}</div>
        @endif

        <div>
            <!-- Bread Crumb -->
            <a href="{{ url('users/'.$user->ID) }}" class="text-blue-500">< Back</a>

            <!-- User Name -->
            <h2 class="text-xl font-bold mt-2">User: {{ $user->ID }} {{ $user->first_name }} {{ $user->last_name }}</h2>
        </div>
    </section>

    <!-- Main Content -->
    <section>
        <div class="flex px-6">
            <div class="flex-1 border border-gray-200 p-4 bg-white shadow-lg rounded-md">

                <!-- Form -->
                <form action="{{ url('users/'.$user->ID.'/add-roles') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Error Handling -->
                    <div class="mb-3 text-red-500">
                        @error('team_id') <p>{{ $message }}</p> @enderror
                        @error('roles') <p>{{ $message }}</p> @enderror
                    </div>

                    <!-- Team & Role Selection -->
                    <div class="mt-3">
                        <h3 class="text-lg font-semibold mb-2">Assign Teams & Roles</h3>

                        <table class="w-full border border-gray-300">
                            <thead>
                            <tr class="bg-gray-100">
                                <th class="border px-4 py-2 text-left">Team</th>
                                <th class="border px-4 py-2 text-left">Roles</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($teams as $team)
                                <tr>
                                    <!-- Team Selection -->
                                    <td class="border px-4 py-2 text-left">
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" name="team_id[]" value="{{ $team->id }}"
                                                   @if(in_array($team->id, $userTeams)) checked @endif>
                                            {{ $team->name }} (ID: {{ $team->id }})
                                        </label>
                                    </td>

                                    <!-- Roles Selection for Each Team -->
                                    <td class="border px-4 py-2 text-left">

                                        @foreach($roles->where('team_id', $team->id) as $role)
                                            <label class="inline-flex items-center mr-4">
                                                <input type="checkbox" name="roles[{{ $team->id }}][]"
                                                       value="{{ $role->name }}"
                                                       @if(in_array($role->id, $userRoles)) checked @endif>
                                                {{ $role->name }}
                                            </label>
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-4">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Update Roles
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </section>

</x-admin-layout>
