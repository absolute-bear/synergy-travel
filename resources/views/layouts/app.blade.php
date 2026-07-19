<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/scss/app.scss', 'resources/js/app.ts'])
</head>
<body>
    @include('partials.navbar')

    <main class="py-4 py-lg-5">
        <div class="container">
            @include('partials.flash')
            @yield('content')
        </div>
    </main>

    <footer class="site-footer border-top py-4 bg-white">
        <div class="container text-center text-secondary small">
            © {{ date('Y') }} {{ config('app.name') }}
        </div>
    </footer>
</body>
</html>
