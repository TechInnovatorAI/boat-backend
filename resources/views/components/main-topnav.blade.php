@vite(['resources/css/app.css'])
<nav class="nav-admin">
    <div class="shrink-0 flex items-center">
        <a href="{{ route('dashboard') }}">
            <x-cat0-logo class="block h-10 w-auto fill-current text-gray-600"/>
        </a>
    </div>

    <span class="left-full">
			<b class="left-full">Admin Panel</b>
			<br>
			<b class="left-full">Version {{ config('app.app_version')}}</b>
		</span>
    <span id=" appName">{{ config('app.app_environment')}}</span>

    <a class="dropdown-toggle" data-toggle="dropdown" href="#">@if (session('username'))
            {{ session('username') }}
        @endif
    </a>

    <div class="container mt-3">
        <div class="">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn float-right" type="submit">Logout</button>
            </form>
            <div class="float-end px-6">
                <a href="" class="">User Management</a>
                |
                <a href="{{ url('roles') }}" class="">Roles</a>
                |
                <a href="{{ url('permissions') }}" class="">Permissions</a>
                |
                <a href="" class="">Teams</a>
            </div>
        </div>
    </div>
</nav>