<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIRA')</title>
    <link rel="icon" href="{{ asset('img/logoblanco.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="dashboard">

    <div class="sidebar">
        <h2 class="subtitle-functions">Menú Principal</h2>
<ul>
    <li><a href="{{ route('menu.index') }}">Inicio</a></li>
    <li><a href="{{ route('usuario.index') }}">Administración</a></li>
    <li><a href="{{ route('arma.index') }}">Armamento</a></li>
    <li><a href="{{ route('menu.index') }}">Novedades</a></li>
    <li><a href="{{ route('menu.index') }}">Inventario</a></li>
    <li><a href="{{ route('menu.index') }}">Reportes</a></li>
    <li><a href="{{ route('logout') }}">Cerrar sesión</a></li>
</ul>
    </div>

    @yield('content')

</div>

</body>
</html>