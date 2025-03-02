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
    <div class="" id="wrapper">
        @php $url = request()->route()->getAction('as'); @endphp
        <x-main-topnav :url="$url"/>
</header>
<body>
<x-main-sidebar-admin :url="$url"/>

@yield('page')
</body>
</div>
</body>
<x-main-footer/>
</html>
@yield('foot')
