<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT0</title>
    @vite(['resources/css/app.css'])
</head>

<x-public-topnav>
</x-public-topnav>

<div class="min-h-screen">

    <main class="container-home">
        {{ $slot }}
    </main>

</div>

<x-public-footer>
</x-public-footer>

</html>