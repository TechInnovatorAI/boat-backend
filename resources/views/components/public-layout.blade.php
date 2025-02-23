<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT0</title>

    @vite('resources/css/app.css')
</head>
<body>
    @if (session('success'))
    <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
        {{ session('success') }}
    </div>
    @endif

    <header class=hero>

        <nav>
            @guest
                <h1><a href="/">CAT0</h1>
                <a href="/boatapi">Boats API</a>
                <a href="/portfolio">HERO</a>
                <a href="{{ route('show.signin') }}" class = btn>SignIn</a>
                <a href="{{ route('show.register') }}" class = btn>Register</a>
            @endguest

            @auth
                <h1><a href="{{ route('yachts.index') }}">CAT0</h1>

              <span class="border-r-2 pr-2">
                Welcome {{ Auth::user()->name }}
              </span>
                <a href="{{ route('yachts.index') }}">All Yachts</a>

                <a href="{{ route('yachts.create') }}">Add New Yacht</a>
              <form action="{{ route('signout') }}" method="POST" class="m-0">
                @csrf
                <button class="btn-pink">Sign Out</button>
              </form>
        @endauth
        </nav>
    @yield('header')
</header>

<main class=container>
    {{ $slot }}
</main>

<footer>
    @yield('footer')
</footer>
</body>

</html>

