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
            <a href="/dashboard">Home</a> &#62; <a href="/users/list">Users</a> &#62; <a href="#">{{$userName}}</a>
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


            <div class="col-md-12">
                <h2>User Details for {{$userName}}</h2>
            </div>
            <hr class="mb-5">
            <form class="" action="{{ url('users/'.$user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="flex-1 ml-2">
                    <div class="inline-block">
                        <div class="flex mb-2">
                            <div class="mr-2 w-36">ID</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->ID) ? $user->ID : ''}}</div>
                        </div>

                        <div class="flex mb-2">
                            <div class="mr-2 w-36">Status</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->user_status) ? ($user->user_status ? 'Active' : 'Inactive') : ''}}</div>
                        </div>

                        <div class="flex mb-2">
                            <div class="mr-2 w-36">Title</div>
                            <div class="mr-2">&#58;</div>
                            <input
                                    type="text"
                                    name="title"
                                    value="{{ $user->title }}"
                                    class="flex rounded-s"
                            >
                        </div>
                        <div class="flex mb-2">
                            <div class="mr-2 w-36">First name</div>
                            <div class="mr-2">&#58;</div>
                            <input
                                    type="text"
                                    name="first_name"
                                    value="{{ $user->first_name }}"
                                    class="flex rounded-s mb-2"
                            >
                        </div>

                        <div class="flex mb-2">
                            <div class="mr-2 w-36">Last name</div>
                            <div class="mr-2">&#58;</div>
                            <input
                                    type="text"
                                    name="last_name"
                                    value="{{ $user->first_name }}"
                                    class="flex rounded-s"
                            >
                        </div>

                        <div class="flex mb-2">
                            <div class="mr-2 w-36">Display name</div>
                            <div class="mr-2">&#58;</div>
                            <input
                                    type="text"
                                    name="display_name"
                                    value="{{ $user->display_name }}"
                                    class="flex rounded-s"
                            >
                        </div>

                        <div class="flex mb-2">
                            <div class="mr-2 w-36">SignIn method</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->signin_method) ? ucfirst($user->signin_method) : ''}}</div>
                        </div>

                        <div class="flex mb-2">
                            <div class="mr-2 w-36">Email</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->email) ? $user->email : ''}}</div>
                        </div>

                        <div class="flex mb-2">
                            <div class="mr-2 w-36">Social id</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->social_id) ? $user->social_id : ''}}</div>
                        </div>

                        <div class="flex mb-2">
                            <div class="mr-2 w-36">Date of Birth</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->dob) ? date_format(date_create($user->dob),"d M Y") : ''}}</div>
                            <input
                                    type="date"
                                    name="dob"
                                    value="{{ $user->dob }}"
                                    class="flex rounded-s"
                            >
                        </div>

                        <div class="flex">
                            <label class="mr-2 w-36">Country</label>
                            <div class="mr-2">&#58;</div>
                            <select
                                    class="bg-gray-50 border border-gray-300 text-gray-900 flex-grow  rounded-s"
                                    type="integer"
                                    name="country_id"
                                    value="{{ $user->country_id }}"
                                    required
                            >
                                <option>{{ $user->country->name }}</option>

                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>

                        </div>

                        <div class="flex">
                            <div class="mr-2 w-36">Gender</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->gender) ? $user->gender : ''}}</div>
                            <select name="gender" id="gender"
                                    class="bg-gray-50 border border-gray-300 text-gray-900 flex-grow  rounded-s">
                                <option value="">{{isset($user->gender) ? $user->gender : ''}}</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>

                        <div class="flex">
                            <div class="mr-2 w-36 font-bold">Phone</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->phone) ? $user->phone : ''}}</div>
                            <input
                                    type="tel"
                                    name="phone"
                                    value="{{ $user->phone }}"
                                    pattern="[0-9]+{2}-[0-9]{3}-[0-9]{3}[0-9]{3}"
                                    class="flex rounded-s"
                            >
                        </div>

                        <div class="flex">
                            <div class="mr-2 w-36 font-bold">Language</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->language) ? $user->language->name : ''}}</div>
                            <select
                                    class="bg-gray-50 border border-gray-300 text-gray-900 flex-grow  rounded-s"
                                    type="integer"
                                    name="country_id"
                                    value="{{ $user->language->name }}"
                                    required
                            >
                                <option>{{ $user->language->name }}</option>

                                @foreach($languages as $language)
                                    <option value="{{ $language->id }}">{{ $user->language->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex">
                            <div class="mr-2 w-36 font-bold">Email verified at</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->email_verified_at) ? $user->email_verified_at : ''}}</div>
                        </div>

                        <div class="flex">
                            <div class="mr-2 w-36 font-bold">Created at</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->created_at) ? $user->created_at : ''}}</div>
                        </div>

                        <div class="flex">
                            <div class="mr-2 w-36 font-bold">Updated at</div>
                            <div class="mr-2">&#58;</div>
                            <div class="user-value">{{isset($user->updated_at) ? $user->updated_at : ''}}</div>
                        </div>
                    </div>
                    <div class="flex">
                        <button type="submit" class="btn-yt1">Save</button>
                    </div>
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