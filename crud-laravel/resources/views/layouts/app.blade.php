<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Laravel</title>

    <!-- Aquí se carga Bootstrap -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('productos.index') }}">CRUD Productos</a>
    </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>