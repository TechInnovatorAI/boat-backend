<x-admin-layout>

    <!-- header row -->
    <div class="">
        <a href="{{ route('users.index') }}" class="">< Back</a>
        <h2 class="">Create User</h2>
    </div>
    <!-- Form -->
    <div class="">
        <div class=" ">
            <div class="px-6">
                <div class=" border border-gray-200 p-2">
                    <form class="" action="{{ route('users.store') }}" method="POST">
                        @csrf

                        <div class="flex mb-3">
                            <label class="mr-2 w-36" for="first_name">First name: </label>
                            <input
                                    type="text"
                                    name="first_name"
                                    class="flex-grow  rounded-s"
                                    value= {{ old('first_name') }}
                            >
                        </div>
                        <div class="flex mb-3">
                            <label class="mr-2 w-36" for="last_name">Last name: </label>
                            <input
                                    type="text"
                                    name="last_name"
                                    class="flex-grow rounded-s"
                                    value= {{ old('last_name') }} >
                        </div>
                        <div class="flex mb-3">
                            <label class="mr-2 w-36" for="email">Email: </label>
                            <input
                                    type="email"
                                    name="email"
                                    class="flex-grow rounded-s"
                                    value= {{ old('email') }}
                            >
                        </div>
                        <div class="flex mb-3">
                            <label class="mr-2 w-36" for="password">Password: </label>
                            <input
                                    type="password"
                                    name="password"
                                    class="flex-grow rounded-s"/>
                        </div>
                        <!-- Select a Country -->
                        <div class="flex">
                            <label class="mr-2 w-36" for="country_id">Country: </label>
                            <select
                                    class="bg-gray-50 border border-gray-300 text-gray-900 flex-grow  rounded-s"
                                    type="integer"
                                    name="country_id"
                                    required
                            >
                                <option value="{{ old('country_id') }}">{{ old('country_id') }}select a country</option>

                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Select a Language -->
                        <div class="flex">
                            <label class="mr-2 w-36" for="">Language: </label>
                            <select
                                    class="bg-gray-50 border border-gray-300 text-gray-900 flex-grow  rounded-s"
                                    type="integer"
                                    id="language_id"
                                    name="language_id"
                                    required
                            >
                                <option>Select</option>

                                @foreach($languages as $language)
                                    <option value="{{ $language->id }}">{{ $language->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Select Team -->
                        <div class="mb-3">
                            <label class="h-fit" for="">Team Membership: </label>
                            <select
                                    name="current_team_id"
                                    class="h-fit" multiple
                            >
                                @foreach ($teams as $team)
                                    <option class="h-fit" value="{{ $team->id }}">{{ $team->name }} ({{ $team->id }})
                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <!-- Select Role -->
                        <role-filter></role-filter>
                        <div class="mb-3">
                            <label class="" for="">Team role: </label>
                            <select
                                    name="roles[]"
                                    class=""
                                    multiple
                            >
                                @foreach ($roles as $role)
                                    <option class="" value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- validation errors -->
    @if($errors->any())
        <ul class="px-4 py-2 bg-red-100">
            @foreach($errors->all() as $error)
                <li class="my-2.text-red-500">{{ $error }}</li>
            @endforeach
        </ul>
    @endif


</x-admin-layout>
