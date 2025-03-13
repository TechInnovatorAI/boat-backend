<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT0</title>
    @vite(['resources/css/app.css'])
</head>
<header>
    @php $url = request()->route()->getAction('as'); @endphp
    <x-admin-topnav :url="$url"></x-admin-topnav>
</header>
<body>
<div class="flex" id="wrapper">
    <x-admin-sidebar :url="$url"></x-admin-sidebar>

    <div id="body" class="w-full h-screen overflow-y-auto bg-white">
        <main class=container>
            {{ $slot }}
        </main>
        <div>
</body>
<footer>
    @yield('footer')
</footer>
</html>