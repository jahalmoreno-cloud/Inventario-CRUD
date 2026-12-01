<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Inventario CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark px-4 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="navbar-brand mb-0">Inventario CRUD</span>
            <a href="{{ route('stores.index') }}" class="btn btn-outline-light btn-sm">Tiendas</a>
            <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">Usuarios</a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white small">{{ auth()->user()->name }} (Admin)</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </nav>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Usuarios y Administradores</h2>
            <a href="{{ route('users.create') }}" class="btn btn-primary">+ Nuevo Usuario</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Tienda Privada (Bloque Único)</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->role === 'admin')
                                        <span class="badge bg-primary">Administrador</span>
                                    @else
                                        <span class="badge bg-secondary">Vendedor</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($user->role === 'admin')
                                        <span class="text-muted small">Acceso global</span>
                                    @elseif ($user->store)
                                        <strong>{{ $user->store->Nombre_Tienda }}</strong>
                                        @if ($user->store->tipo_tienda)
                                            <span class="badge bg-info text-dark ms-1">{{ $user->store->tipo_tienda }}</span>
                                        @endif
                                    @else
                                        <span class="text-danger small">Sin asignar</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-sm">Editar</a>
                                    @if (auth()->id() !== $user->id)
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>