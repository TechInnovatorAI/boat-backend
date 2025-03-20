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
            <div class="py-1">
                <a href="/dashboard">Home</a> &#62; <a href="/users">Users</a> &#62; <a href="#">{{$userName}}</a>
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <x-auth-session-status class="mb-4" :status="session('status')"/>

                            <!-- Validation Errors -->
                            <x-auth-validation-errors class="mb-4" :errors="$errors"/>
                            <div class="">
                                <div class="col-md-12">
                                    <div class="">
                                        <div class="" style="margin-bottom: 8px">
                                            <h2 style="display: inline">User Details for {{$userName}}</h2>
                                        </div>
                                        <a class="btn-yt" href="{{ url('users/'.$user->ID.'/edit/') }}">Edit</a>
                                    </div>
                                    <hr class="mb-5">

                                    <div class="flex-1 ml-2">
                                        <div class="inline-block">
                                            <div class="flex">
                                                <div class="mr-2 w-36">ID &#58;</div>
                                                <div class="user-value">{{isset($user->ID) ? $user->ID : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Status &#58;</label>
                                                <p class="">{{isset($user->user_status) ? ($user->user_status ? 'Active' : 'Inactive') : ''}}</p>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Name &#58;</label>
                                                <div class="flex space-x-1">
                                                    <p class="">{{isset($user->title) ? $user->title : ''}}</p>
                                                    <p class="">{{isset($user->first_name) ? $user->first_name : ''}}</p>
                                                    <p class="">{{isset($user->last_name) ? $user->last_name : ''}}</p>
                                                </div>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Display name &#58;</label>
                                                <p class="">{{isset($user->display_name) ? $user->display_name : ''}}</p>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">SignIn method &#58;</label>
                                                <p class="">{{isset($user->signin_method) ? ucfirst($user->signin_method) : ''}}</p>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Email &#58;</label>
                                                <div class="">{{isset($user->email) ? $user->email : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36">Date of Birth &#58;</div>
                                                <div class="">{{isset($user->dob) ? date_format(date_create($user->dob),"d M Y") : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Country &#58;</label>
                                                <p class="">{{isset($user->country) ? $user->country->name : ''}}</p>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Gender &#58;</label>
                                                <p class="">{{isset($user->gender) ? $user->gender : ''}}</p>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36">Phone &#58;</div>
                                                <div class="">{{isset($user->phone) ? $user->phone : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Language &#58</label>
                                                <p class="">{{isset($user->language) ? $user->language->name : ''}}</p>
                                            </div>
                                            <!-- User Teams -->
                                            <div class="flex">
                                                <label class="mr-2 w-36 ">Roles &#58;</label>
                                                <p>
                                                    @foreach( $user->getRoleNames() as $rolename )
                                                        {{ $rolename }}
                                                    @endforeach
                                                </p>
                                            </div>
                                            <!-- User Roles -->
                                            <div class="flex">
                                                <label class="mr-2 w-36 ">Roles &#58;</label>
                                                <p>
                                                    @foreach( $user->getRoleNames() as $rolename )
                                                        {{ $rolename }}
                                                    @endforeach
                                                </p>
                                            </div>
                                            <!-- User Email Verified at -->
                                            <div class="flex">
                                                <label class="mr-2 w-36 ">Email verified at &#58;</label>
                                                <p class="">{{isset($user->email_verified_at) ? $user->email_verified_at : ''}}</p>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Created at &#58;</label>
                                                <p class="">{{isset($user->created_at) ? $user->created_at : ''}}</p>
                                            </div>

                                            <div class="flex">
                                                <label class="mr-2 w-36">Updated at &#58;</label>
                                                <p class="">{{isset($user->updated_at) ? $user->updated_at : ''}}</p>
                                            </div>
                                        </div>
                                    </div>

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
                            <!-- /.row (nested) -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
        </div>
    </div>
    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">


</x-admin-layout>