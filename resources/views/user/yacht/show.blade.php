<x-user-layout>

    <div class="py-3 px-4">
        <!-- Breadcrumb -->
        <div class="py-1">
            <a href="/user/dashboard">Home</a>
            <a href="/user/yacht">&#62; My Yachts</a>
            &#62; {{ $yacht->name }} </a>
        </div>
        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')"/>
        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors"/>
        <div class="col-md-12 mb-2">
            <h2 style="display: inline">Yacht {{ $yacht->name }}</h2>
        </div>

        <!-- Buttons -->
        <div class="space-x-4 mb-2">
            <a class="btn-yt" href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}">Edit</a>
            <a class="btn-yt" href="{{ url('user/yacht/' . $yacht->id .'/edit/') }}">Delete</a>
        </div>
        <hr class="mb-5">
        <div class="ml-2">
        </div>
        <!-- User Status -->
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


    </div>

    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="csrf_id">

</x-user-layout>