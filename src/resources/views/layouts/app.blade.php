<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
</head>
<body>
    <header>
        <h1>Mi Aplicación Laravel</h1>
        <nav>
            <a href="{{ route('note.index') }}">Inicio</a> |
            <a href="{{ route('note.create') }}">Crear Nota</a> |
            <a href="{{ route('product.index') }}">Productos</a>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
</body>
</html>