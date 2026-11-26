<!DOCTYPE html>
<html lang="es">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<head>
    <meta charset="UTF-8">
    <title>
        @yield('title')
    </title>
</head>
<body>
    <header>
        @yield('header')
        @include('_partials.nav')
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Año: &copy; 2025</p>
    </footer>
</body>
</html>