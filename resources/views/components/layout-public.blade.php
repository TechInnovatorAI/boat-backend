<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT0</title>

    @vite(['resources/css/app.css'])
</head>
<body>
    <header>
        <nav>
            <h1><a href="/">CAT0</a></h1>
            <a href="{{ route('regulations.index') }}">Regulations</a>
            <a href="{{ route('regulations.create') }}">Create Regulation</a>
            <a href="{{ route('dashboard') }}">Admin</a>
        </nav>
    @yield('header')
</header>

<main class=container-home>
    {{ $slot }}
</main>

<footer>
    @yield('footer')
</footer>
</body>

</html>