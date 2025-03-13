<x-admin-layout>

    <!-- header row -->
    <section class="mt-5 px-6">
        <div class="">
            <a href="{{ route('users.index') }}" class="">< Back</a>
            <h2 class="">Create User</h2>

        </div>
    </section>
    <section>
        <!-- Form -->
        <div class="">
            <div class=" ">
                <div class="px-6">
                    <div class=" border border-gray-200 p-2">
                        <form class="" action="{{ route('users.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="" for="first_name">First name: </label>
                                <input
                                        type="text"
                                        name="first_name"
                                        class="flex-grow  rounded-s"
                                        value= {{ old('name') }}
                                >
                            </div>
                            <div class="mb-3">
                                <label class="" for="last_name">Last name: </label>
                                <input
                                        type="text"
                                        name="last_name"
                                        class="flex-grow rounded-s"
                                        value= {{ old('last_name') }} >
                            </div>
                            <div class="mb-3">
                                <label class="" for="email">Email: </label>
                                <input
                                        type="email"
                                        name="email"
                                        class="flex-grow rounded-s"
                                        value= {{ old('email') }}
                                >
                            </div>
                            <div class="mb-3">
                                <label class="" for="password">Password: </label>
                                <input
                                        type="password"
                                        name="password"
                                        class="flex-grow  rounded-s"/>
                            </div>
                            <div class="mb-3">
                                <label class="" for="country_id">Country: </label>
                                <input
                                        type="text"
                                        name="country_id"
                                        class="flex-grow rounded-s"/>
                            </div>
                            <div class="mb-3">
                                <label class="" for="language_id">Language: </label>
                                <input
                                        type="text"
                                        name="language_id"
                                        class="flex-grow rounded-s"/>
                            </div>


                            <div class="mb-3">
                                <label class="" for="">User role: </label>
                                <select name="roles[]" class="" multiple>
                                    <option value="">Select Role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role }}">{{ $role }}</option>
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
    </section>

    <!-- validation errors -->
    @if($errors->any())
        <ul class="px-4 py-2 bg-red-100">
            @foreach($errors->all() as $error)
                <li class="my-2.text-red-500">{{ $error }}</li>
            @endforeach
        </ul>
        @endif

        </x-layout-admin>

