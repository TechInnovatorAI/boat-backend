<x-admin-layout>
    @php
        $userName = '';

        if (isset($user->first_name)) {
            $userName = $user->first_name;
        }

        if (isset($user->last_name)) {
            $userName = $user->last_name;
        }

        if (isset($user->first_name) && isset($user->last_name)) {
            $userName = $user->first_name . ' ' . $user->last_name;
        }

        if (isset($user->display_name) && !$userName) {
            $userName = $user->display_name;
        }
    @endphp

    <div id="container-home ">
        <div class="py-3 px-4">
            <a href="/dashboard">Home</a> &#62; <a href="/users/">Users</a> &#62; <a href="#">{{$userName}}</a>
            <x-auth-session-status class="mb-4" :status="session('status')"/>
            <!-- Validation Errors -->
            <x-auth-validation-errors class="mb-4" :errors="$errors"/>

            <!-- validation errors -->
            @if($errors->any())
                <ul class="px-4 py-2 bg-red-100">
                    @foreach($errors->all() as $error)
                        <li class="my-2.text-red-500">{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="">
                <h2>User Details for {{$userName}}</h2>
            </div>
            <hr class="mb-5">
            {{-- Form--}}
            <form class="" action="{{ route('user.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="flex-col">
                    <div class="flex mb-2">
                        <label class="mr-2 w-36">ID &#58;</label>
                        <p class="">{{isset($user->ID) ? $user->ID : ''}}</p>
                    </div>

                    <div class="flex mb-2">
                        <label class="mr-2 w-36">Status &#58;</label>
                        <p class="">{{isset($user->user_status) ? ($user->user_status ? 'Active' : 'Inactive') : ''}}</p>
                    </div>

                    <div class="flex mb-2">
                        <label class="mr-2 w-36">Title &#58;</label>
                        <input
                                type="text"
                                name="title"
                                value="{{ $user->title }}"
                                class="flex rounded-s"
                        >
                    </div>

                    <div class="flex mb-2">
                        <label class="mr-2 w-36">First name &#58;</label>
                        <input
                                type="text"
                                name="first_name"
                                value="{{ $user->first_name }}"
                                class="flex rounded-s mb-2"
                        >
                    </div>

                    <div class="flex mb-2">
                        <label class="mr-2 w-36">Last name &#58;</label>
                        <input
                                type="text"
                                name="last_name"
                                value="{{ $user->first_name }}"
                                class="flex rounded-s"
                        >
                    </div>

                    <div class="flex mb-2">
                        <label class="mr-2 w-36">Display name &#58;</label>
                        <input
                                type="text"
                                name="display_name"
                                value="{{ $user->display_name }}"
                                class="flex rounded-s"
                        >
                    </div>

                    <div class="flex mb-2">
                        <label class="mr-2 w-36">SignIn method &#58;</label>
                        <p class="user-value">{{isset($user->signin_method) ? ucfirst($user->signin_method) : ''}}</p>
                    </div>

                    <div class="flex mb-2">
                        <label class="mr-2 w-36">Email &#58;</label>
                        <p class="user-value">{{isset($user->email) ? $user->email : ''}}</p>
                    </div>

                    <div class="flex mb-2">
                        <label class="mr-2 w-36">Date of Birth &#58;</label>
                        <input
                                type="date"
                                name="dob"
                                value="{{ $user->dob }}"
                                class="flex rounded-s"
                        >
                    </div>
                    <!-- Edit Country -->
                    <div class="flex">
                        <label class="mr-2 w-36">Country &#58;</label>
                        <select
                                class="bg-gray-50 border border-gray-300 text-gray-900 flex-grow rounded-s"
                                type="integer"
                                name="country_id"
                        >
                            <option value="{{ $user->country_id }}">{{ $user->country->name }}</option>

                            @foreach($countries as $country)
                                <option value="{{ $country->id }}">{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Edit Gender -->
                    <div class="flex">
                        <label class="mr-2 w-36">Gender &#58;</label>
                        <select
                                name="gender"
                                id="gender"
                                class="bg-gray-50 border border-gray-300 text-gray-900 flex-grow  rounded-s">
                            <option value="">{{isset($user->gender) ? $user->gender : ''}}</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <!-- Edit Phone -->
                    <div class="flex">
                        <label class="mr-2 w-36">Phone &#58;</label>
                        <input
                                type="tel"
                                name="phone"
                                value="{{ $user->phone }}"
                                pattern="[0-9]+{2}-[0-9]{3}-[0-9]{3}[0-9]{3}"
                                class="flex rounded-s"
                        >
                    </div>

                    <div class="flex">
                        <label class="mr-2 w-36">Language &#58;</label>
                        <select
                                class="bg-gray-50 border border-gray-300 text-gray-900 flex-grow  rounded-s"
                                type="integer"
                                name="language_id"
                                required
                        >
                            <option value="{{ $user->language_id }}">{{ $user->language->name }}</option>

                            @foreach($languages as $language)
                                <option value="{{ $language->id }}">{{ $language->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex">
                        <label class="mr-2 w-36">Email verified at &#58;</label>
                        <div class="user-value">{{isset($user->email_verified_at) ? $user->email_verified_at : ''}}</div>
                    </div>

                    <div class="flex">
                        <label class="mr-2 w-36">Created at &#58;</label>
                        <p class="user-value">{{isset($user->created_at) ? $user->created_at : ''}}</p>
                    </div>

                    <div class="flex">
                        <label class="mr-2 w-36">Updated at &#58;</label>
                        <p class="user-value">{{isset($user->updated_at) ? $user->updated_at : ''}}</p>
                    </div>
                </div>

                <div class="flex">
                    <button type="submit" class="btn-yt1">Update</button>
                </div>
            </form>
            <div class="row">
                <div class="col-md-12">
                    <br>
                    <div class="form-group">
                        <label>Tokens</label>
                        <hr>
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">
</x-admin-layout>