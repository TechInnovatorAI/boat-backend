<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT0</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<header>
    @php $url = request()->route()->getAction('as'); @endphp
    <x-admin-topnav :url="$url"></x-admin-topnav>
</header>

<body>
IF YOU SEE THIS REPLACE IT WITH ADMIN-LAYOUT.BLADE.PHP
<div class="flex" id="app">
    <x-admin-sidebar :url="$url"/>
    <div id="body" class="w-full overflow-y-auto bg-white">
        {{ $slot }}
    </div>
</div>
</body>

<footer>
</footer>

</html>
