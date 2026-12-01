<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Tiendas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Barra de navegación superior -->
    <nav class="bg-gray-900 text-white px-6 py-4 shadow mb-6">
        <div class="max-w-7xl mx-auto flex flex-wrap justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <span class="font-bold text-lg">Inventario CRUD</span>
                <a href="{{ route('stores.index') }}" class="text-sm bg-gray-800 px-3 py-1.5 rounded hover:bg-gray-700 transition">
                    Tiendas
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('users.index') }}" class="text-sm bg-indigo-600 px-3 py-1.5 rounded hover:bg-indigo-700 transition font-medium">
                        Gestionar Usuarios
                    </a>
                @else
                    <a href="{{ route('vendedor.dashboard') }}" class="text-sm bg-gray-800 px-3 py-1.5 rounded hover:bg-gray-700 transition">
                        Mi Panel
                    </a>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-300">
                    {{ auth()->user()->name }}
                    <span class="ml-1 px-2 py-0.5 text-xs rounded-full {{ auth()->user()->isAdmin() ? 'bg-indigo-600 text-white' : 'bg-emerald-600 text-white' }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded transition">
                        Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 pb-8">
        <!-- Encabezado y botón de crear -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Listado de Tiendas</h1>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('stores.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                    + Nueva Tienda
                </a>
            @endif
        </div>

        <!-- Alerta de éxito si existe -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Tabla de registros -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dirección</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teléfono</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($stores as $store)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <a href="{{ route('stores.show', $store->slug) }}" class="text-blue-600 hover:underline">
                                    {{ $store->Nombre_Tienda }}
                                </a>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $store->Direccion }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $store->Telefono ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $store->Email ?? 'N/A' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $store->Estado_Activo ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $store->Estado_Activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('stores.show', $store->slug) }}" class="text-emerald-600 hover:text-emerald-900 mr-3">Productos</a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('stores.edit', $store->slug) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
                                    <form action="{{ route('stores.destroy', $store->slug) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 ml-2" onclick="return confirm('¿Estás seguro de que deseas eliminar esta tienda?')">
                                            Eliminar
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">No hay tiendas registradas todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>