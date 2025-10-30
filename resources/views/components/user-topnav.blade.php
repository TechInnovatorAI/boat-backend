<div class="flex items-center gap-10 py-2 pl-5 pr-5 bg-blue-800">
    <div class="flex-1 flex-row ">
        <a class="text-white font-bold" href="{{ route('admin.dashboard', ['user' => auth()->id()]) }}">Admin Dashboard</a>
        <p class=" text-white text-sm"></p>
        <a class="text-white" href="{{ route('user.dashboard.index', ['user' => auth()->id()]) }}">User Dashboard</a>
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
    </nav>

    {{-- Teams --}}
    <a href="#">
        <p>Team</p>
        <p>{{ __('DB: :team', ['team' => auth()->user()->currentTeam->id]) }}</p>
        <p>{{ __('Session: :team', ['team' => session('team_id')]) }}</p>
    </a>

    {{-- User Permissions --}}
    <div class="">
        <p class="font-bold text-white">Permissions</p>
        <p class="text-white">session: {{ session('permissions') }}</p>
        <p class="text-white">db {{ Auth()->user()->getDirectPermissions()->pluck('name') }}</p>
    </div>

    <hr/>
    </li>

    {{-- User Information --}}
    <nav>
        <p class="text-white">User: {{ Auth::user()->last_name }} ({{ Auth::user()->id }})</p>
    </nav>

    {{-- Team Switcher --}}
    <nav class=>
        <div class="bg-gray-800">
            <select class="bg-gray-800 text-white" id="team" name="team_id"
                    onchange="window.location.href=this.value;">

                @foreach($switchUserTeams as $switchUserTeam)
                    <option class="bg-gray-800" value="{{ route('switch.team', ['team' => $switchUserTeam->id]) }}"
                            @if(session('team_id') == $switchUserTeam->id) selected @endif>
                        {{ $switchUserTeam->name }} ({{ $switchUserTeam->id }})
                    </option>
                @endforeach
            </select>
        </div>
    </nav>

    {{-- Logout--}}
    <nav>
        <form class="" action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn-yt" type="submit">Logout</button>
        </form>
    </nav>


</div>
