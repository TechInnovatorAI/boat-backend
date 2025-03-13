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
                <a href="/dashboard">Home</a> &#62; <a href="/users/list">Users</a> &#62; <a href="#">{{$userName}}</a>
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
                                    </div>
                                    <hr class="mb-5">

                                    <div class="flex-1 ml-2">
                                        <div class="inline-block">
                                            <div class="flex">
                                                <div class="mr-2 w-36">ID</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->ID) ? $user->ID : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36">Status</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->user_status) ? ($user->user_status ? 'Active' : 'Inactive') : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Title</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->title) ? $user->title : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">First name</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->first_name) ? $user->first_name : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Last name</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->last_name) ? $user->last_name : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Display name</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->display_name) ? $user->display_name : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">SignIn method</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->signin_method) ? ucfirst($user->signin_method) : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Email</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->email) ? $user->email : ''}}</div>
                                            </div>
                                            
                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Social id</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->social_id) ? $user->social_id : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Date of Birth</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->dob) ? date_format(date_create($user->dob),"d M Y") : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Country</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->country) ? $user->country->name : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Gender</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->gender) ? $user->gender : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Phone</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->phone) ? $user->phone : ''}}</div>
                                            </div>

                                            <div class="flex">
                                                <div class="mr-2 w-36 font-bold">Language</div>
                                                <div class="mr-2">&#58;</div>
                                                <div class="user-value">{{isset($user->language) ? $user->language->name : ''}}</div>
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