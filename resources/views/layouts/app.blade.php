<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') · Tienda de Quesos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('facturas.index') }}">🧀 Tienda de Quesos</a>
        <div class="navbar-nav flex-row gap-3">
            <a class="nav-link" href="{{ route('facturas.index') }}">Facturas</a>
            <a class="nav-link" href="{{ route('clientes.index') }}">Clientes</a>
            <a class="nav-link" href="{{ route('proveedores.index') }}">Proveedores</a>
            <a class="nav-link" href="{{ route('articulos.index') }}">Artículos</a>
            <a class="nav-link" href="{{ route('devoluciones.index') }}">Devoluciones</a>
            <a class="nav-link" href="{{ route('consultas.index') }}">Consultas</a>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenido')
</main>
</body>
</html>
