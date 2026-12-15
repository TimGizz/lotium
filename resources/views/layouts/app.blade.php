<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'LOTIUM — Аукционная площадка')</title>

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>

    <x-header />

    <main class="main">
        @yield('content')
    </main>

    <script>
        const timezoneUrl = @json(route('profile.timezone.update'));
    </script>

</body>
</html>