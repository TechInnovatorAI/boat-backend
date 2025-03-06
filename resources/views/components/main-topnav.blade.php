@vite(['resources/css/app.css'])
<nav class="nav-admin">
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

    <a href="/admins/list" class="topnav-flex">
        <span class="topnav-fs-10"> User Management </span>
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn" type="submit">Logout</button>
    </form>


</nav>