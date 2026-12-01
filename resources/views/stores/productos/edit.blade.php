<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto - {{ $store->Nombre_Tienda }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen p-6">
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex items-center justify-between border-b border-gray-800 pb-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Editar producto: {{ $producto->nombre }}</h1>
                <p class="text-sm text-gray-400 mt-1">Tienda: {{ $store->Nombre_Tienda }}</p>
            </div>
            <a href="{{ route('stores.show', $store) }}"
               class="px-4 py-2 rounded bg-gray-800 hover:bg-gray-700 text-sm text-gray-200">
                &larr; Volver a la tienda
            </a>
        </div>

        @if ($errors->any())
            <div class="p-4 rounded bg-red-950 border border-red-700 text-red-300 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-gray-900 border border-gray-800 rounded-lg p-6">
            <form action="{{ route('stores.productos.update', [$store, $producto]) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="nombre" class="block text-sm text-gray-300 mb-1">Nombre *</label>
                    <input type="text" name="nombre" id="nombre" value="{{ old('nombre', $producto->nombre) }}" required
                           class="w-full rounded bg-gray-950 border border-gray-700 px-3 py-2 text-white focus:outline-none focus:border-blue-500">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="precio" class="block text-sm text-gray-300 mb-1">Precio *</label>
                        <input type="number" step="0.01" min="0" name="precio" id="precio" value="{{ old('precio', $producto->precio) }}" required
                               class="w-full rounded bg-gray-950 border border-gray-700 px-3 py-2 text-white focus:outline-none focus:border-blue-500">
                    </div>

                    <div>
                        <label for="stock" class="block text-sm text-gray-300 mb-1">Stock *</label>
                        <input type="number" min="0" name="stock" id="stock" value="{{ old('stock', $producto->stock) }}" required
                               class="w-full rounded bg-gray-950 border border-gray-700 px-3 py-2 text-white focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="pt-1">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-300">
                        <input type="checkbox" name="activo" value="1" {{ old('activo', $producto->activo) ? 'checked' : '' }}
                               class="rounded bg-gray-950 border-gray-700 text-blue-600">
                        Producto activo
                    </label>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-800">
                    <a href="{{ route('stores.show', $store) }}"
                       class="px-4 py-2 rounded bg-gray-800 hover:bg-gray-700 text-sm text-gray-200">
                        Cancelar
                    </a>
                    <button type="submit"
                            class="px-4 py-2 rounded bg-blue-600 hover:bg-blue-500 text-sm text-white font-medium">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>