<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CAT0</title>
    @vite(['resources/css/app.css'])
</head>

<x-main-header-public>
</x-main-header-public>

<div class="min-h-screen">

    <main class="container-home">
        {{ $slot }}
    </main>

</div>

<x-main-footer-public>
</x-main-footer-public>

</html>