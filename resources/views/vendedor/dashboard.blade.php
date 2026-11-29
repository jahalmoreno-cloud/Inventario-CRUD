<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Vendedor - Inventario CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">Inventario CRUD | Vendedor: {{ auth()->user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
        </form>
    </nav>

    <div class="container py-4">
        <div class="alert alert-info">
            Bienvenido, <strong>{{ auth()->user()->name }}</strong>. Tienes acceso de <strong>Vendedor</strong> para consultar tiendas y registrar productos en inventario.
        </div>
        <a href="{{ route('stores.index') }}" class="btn btn-primary">Ver Tiendas e Inventario</a>
    </div>
</body>
</html>