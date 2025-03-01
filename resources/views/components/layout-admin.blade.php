<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT0</title>

    @vite(['resources/css/app.css'])
</head>
</header>

<x-admin-topnav></x-admin-topnav>
<main class=container>
    {{ $slot }}
</main>

<footer>
    @yield('footer')
</footer>
</body>

</html>