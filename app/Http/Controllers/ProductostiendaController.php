<?php

namespace App\Http\Controllers;

use App\Models\Productos_Tienda;
use App\Models\Store;
use Illuminate\Http\Request;

class ProductostiendaController extends Controller
{
    public function store(Request $request, Store $store)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'precio' => 'required|numeric|min:0',
            'stock'  => 'required|integer|min:0',
        ]);

        $store->productos()->create([
            'nombre' => $data['nombre'],
            'precio' => $data['precio'],
            'stock'  => $data['stock'],
            'activo' => $request->has('activo'),
        ]);

        return redirect()->route('stores.show', $store)->with('success', 'Producto agregado a la tienda.');
    }

    public function edit(Store $store, Productos_Tienda $producto)
    {
        abort_if($producto->store_id !== $store->id, 404);

        return view('stores.productos.edit', compact('store', 'producto'));
    }

    public function update(Request $request, Store $store, Productos_Tienda $producto)
    {
        abort_if($producto->store_id !== $store->id, 404);

        $data = $request->validate([
            'nombre' => 'required|string|max:120',
            'precio' => 'required|numeric|min:0',
            'stock'  => 'required|integer|min:0',
        ]);

        $producto->update([
            'nombre' => $data['nombre'],
            'precio' => $data['precio'],
            'stock'  => $data['stock'],
            'activo' => $request->has('activo'),
        ]);

        return redirect()->route('stores.show', $store)->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Store $store, Productos_Tienda $producto)
    {
        abort_if($producto->store_id !== $store->id, 404);

        $producto->delete();

        return redirect()->route('stores.show', $store)->with('success', 'Producto eliminado de la tienda.');
    }
}