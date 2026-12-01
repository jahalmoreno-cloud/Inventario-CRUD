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
        <span class="navbar-brand">Inventario CRUD - Vendedor</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
        </form>
    </nav>

    <div class="container py-5">
        <div class="alert alert-warning shadow-sm">
            <h4>Hola, {{ auth()->user()->name }}</h4>
            <p class="mb-0">Aún no tienes una tienda asignada. Pídele a un administrador que te asigne tu tienda desde la gestión de usuarios.</p>
        </div>
    </div>
</body>
</html>