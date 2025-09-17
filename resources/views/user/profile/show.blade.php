<x-user-layout>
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

    <div class="py-3 px-4">
        <!-- Bredcrump -->
        <div class="py-1">
            <a href="/dashboard">Home</a> &#62; Profile </a>
        </div>
        <!-- Session CatalogStatus -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>
        <div class="col-md-12 mb-2">
            <h2 style="display: inline">My Profile</h2>
        </div>
        <div class="space-x-4 mb-2">
            <a class="btn-yt" href="{{ url('profile/edit') }}">Edit</a>
            <a class="btn-yt" href="{{ url('users/'.$user->id.'/add-roles/') }}">Assign Roles</a>
            <a class="btn-yt" href="{{ url('users/'.$user->id.'/delete/') }}">Delete</a>
        </div>
        <hr class="mb-5">
        <div class="ml-2">
        </div>
        <!-- User CatalogStatus -->
        <div class="flex">
            <label class="mr-2 w-36">Status &#58;</label>
            <p class="">{{isset($user->user_status) ? ($user->user_status ? 'Active' : 'Inactive') : ''}}</p>
        </div>
        <!-- User Name -->
        <div class="flex">
            <label class="mr-2 w-36">Name &#58;</label>
            <div class="flex space-x-1">
                <p class="">{{isset($user->title) ? $user->title : ''}}</p>
                <p class="">{{isset($user->first_name) ? $user->first_name : ''}}</p>
                <p class="">{{isset($user->last_name) ? $user->last_name : ''}}</p>
            </div>
        </div>
        <!-- User Display Name -->
        <div class="flex">
            <label class="mr-2 w-36">Display name &#58;</label>
            <p class="">{{isset($user->display_name) ? $user->display_name : ''}}</p>
        </div>
        <!-- User SignIn Method-->
        <div class="flex">
            <label class="mr-2 w-36">SignIn method &#58;</label>
            <p class="">{{isset($user->signin_method) ? ucfirst($user->signin_method) : ''}}</p>
        </div>
        <!-- User Email -->
        <div class="flex">
            <label class="mr-2 w-36">Email &#58;</label>
            <div class="">{{isset($user->email) ? $user->email : ''}}</div>
        </div>
        <!-- User Email Verified at -->
        <div class="flex">
            <label class="mr-2 w-36 ">Email verified at &#58;</label>
            <p class="">{{isset($user->email_verified_at) ? $user->email_verified_at : ''}}</p>
        </div>
        <!-- User DOB -->
        <div class="flex">
            <div class="mr-2 w-36">Date of Birth &#58;</div>
            <div class="">{{isset($user->dob) ? date_format(date_create($user->dob),"d M Y") : ''}}</div>
        </div>
        <!-- User Country -->
        <div class="flex">
            <label class="mr-2 w-36">Country &#58;</label>
            <p class="">{{isset($user->country) ? $user->country->name : ''}}</p>
        </div>
        <!-- User Gender -->
        <div class="flex">
            <label class="mr-2 w-36">Gender &#58;</label>
            <p class="">{{isset($user->gender) ? $user->gender : ''}}</p>
        </div>
        <!-- User Phone -->
        <div class="flex">
            <div class="mr-2 w-36">Phone &#58;</div>
            <div class="">{{isset($user->phone) ? $user->phone : ''}}</div>
        </div>
        <!-- User Language -->
        <div class="flex">
            <label class="mr-2 w-36">Language &#58</label>
            <p class="">{{isset($user->language) ? $user->language->name : ''}}</p>
        </div>

        <!-- Current Team -->
        <div class="flex">
            <label class="flex-col mr-2 w-36 ">Current Team &#58;</label>
            <p class="">{{ isset($user->current_team_id) ? $user->currentTeam->name : '' }}</p>
        </div>


        <!-- User Roles -->
        <div class="flex">
            <label class="flex-col mr-2 w-36 ">Roles &#58;</label>
            <div class="flex-row">
                @foreach( $roles as $role )
                    <p class="">{{ $role }}</p>
                @endforeach
            </div>
        </div>

        <!-- User Permissions -->
        <div class="flex">
            <label class="flex-col mr-2 w-36 ">Permissions &#58;</label>
            <div class="flex-row">
                @foreach( $permissions as $permission )
                    <p class="">{{ $permission }}</p>
                @endforeach
            </div>
        </div>
    </div>

    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">

</x-user-layout>