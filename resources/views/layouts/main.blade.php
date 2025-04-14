<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT0</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
    <header>
        <div class="" id="wrapper">
            @php $url = request()->route()->getAction('as'); @endphp
            <x-main-topnav :url="$url" />
        </div>
    </header>

    <x-admin-sidebar :url="$url" />

    @yield('page')
    </div>
<x-main-footer />
</body>
</html>
@yield('foot')
