<div class="flex items-center gap-10 py-2 pl-5 pr-5 bg-gray-800">
    <div class="flex-1 flex-row ">
        <a class="text-white" href="{{ route('dashboard') }}">Admin Dashboard</a>
        <div class="flex flex-row gap-1">
            <p class="text-white text-sm" id=" appName">{{ config('app.app_environment')}}</p>
            <p class=" text-white text-sm">|</p>
            <p class=" text-white text-sm">Version {{ config('app.app_version')}}</p>
        </div>
    </div>
    <nav class="flex gap-4 items-center">
        <a class="dropdown-toggle" data-toggle="dropdown" href="#">
            @if (session('username'))
                {{ session('username') }}
            @endif
        </a>
        <a href="" class="">User Management</a>
        <a>|</a>
        <a href="{{ url('roles') }}" class="">Roles</a>
        <a>|</a>
        <a href="{{ url('permissions') }}" class="">Permissions</a>
        <a>|</a>
        <a href="{{ url('teams') }}" class="">Teams</a>
        <form class="" action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-yt" type="submit">Logout</button>
        </form>
    </nav>
</div>
