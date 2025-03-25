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
        <a class="dropdown-toggle text-white" data-toggle="dropdown" href="#">
            @if (session('username'))
                {{ dd(session('username')) }}
            @endif
        </a>
        <form class="" action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-yt" type="submit">Logout</button>
        </form>
    </nav>
    {{-- User Information --}}
    <p class="text-white">User: {{ Auth::user()->ID }}</p>

    {{-- Dropdown Menu --}}
    {{--
<li class="nav-item dropdown">
    <a href="#" class="nav-link"
       onclick="event.preventDefault(); this.nextElementSibling.classList.toggle('hidden');">
        Team ▾
    </a>
    <ul class="dropdown-menu hidden">
                <li><a href="#" class="dropdown-item">Web Development</a></li>
                <li><a href="#" class="dropdown-item">SEO</a></li>
                <li><a href="#" class="dropdown-item">Marketing</a></li>
            </ul> --}}
    <a href="#">
        Team
        <br>
        {{ __('DB: :team', ['team' => auth()->user()->currentTeam->id]) }}
        <br>
        {{ __('Session: :team', ['team' => session('team_id')]) }}

        {{-- {{ __('permissions: :permissions', ['permissions' => auth()->user()->getDirectPermissions()]) }}--}}


    </a>

    <nav class=>
        <div class="bg-gray-800">
            <select class="bg-gray-800 text-white" id="team" name="team_id" onchange="window.location.href=this.value;">
                @foreach($teams as $team)
                    <option class="bg-gray-800" value="{{ route('switch.team', ['team' => $team->id]) }}"
                            @if(session('team_id') == $team->id) selected @endif>
                        {{ $team->name }} ({{ $team->id }})
                    </option>
                @endforeach
            </select>
        </div>
    </nav>
    <a>
        <p>SessionTeam id: {{ session('team_id') }}</p>
        <br>
        <p>Session Permissions: {{ session('permissions') }}</p>
    </a>
    {{--
        {{ dd(auth()->role()) }}
        @if(auth()->user()->roles->count() > 1)

            @foreach(auth()->user()->teams->where('id', '!=', auth()->user()->current_team_id) as $team)
                <a :href="route('switch.team', $team->id)">
                    {{ __('Switch to :name', ['name' => $team->name]) }}
                </a>
            @endforeach
        @endif
    --}}
    <hr/>
    </li>

</div>
