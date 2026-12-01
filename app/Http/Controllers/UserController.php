<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('store')->orderBy('id', 'desc')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        // Solo mostrar tiendas que aún no tienen un vendedor asignado
        $assignedStoreIds = User::where('role', 'vendedor')
            ->whereNotNull('store_id')
            ->pluck('store_id');

        $stores = Store::whereNotIn('id', $assignedStoreIds)
            ->orderBy('Nombre_Tienda')
            ->get();

        return view('users.create', compact('stores'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'vendedor'])],
            'store_id' => [
                'nullable',
                'exists:stores,id',
                Rule::unique('users', 'store_id')->where(fn ($q) => $q->where('role', 'vendedor')),
            ],
        ], [
            'store_id.unique' => 'Esa tienda ya está asignada a otro vendedor. Cada vendedor debe tener su bloque único y privado.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'store_id' => $validated['role'] === 'vendedor' ? ($validated['store_id'] ?? null) : null,
        ]);

        return redirect()->route('users.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user)
    {
        // Mostrar la tienda actual de este usuario + las tiendas que no pertenecen a nadie más
        $assignedStoreIds = User::where('role', 'vendedor')
            ->whereNotNull('store_id')
            ->where('id', '!=', $user->id)
            ->pluck('store_id');

        $stores = Store::whereNotIn('id', $assignedStoreIds)
            ->orderBy('Nombre_Tienda')
            ->get();

        return view('users.edit', compact('user', 'stores'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'vendedor'])],
            'store_id' => [
                'nullable',
                'exists:stores,id',
                Rule::unique('users', 'store_id')
                    ->where(fn ($q) => $q->where('role', 'vendedor'))
                    ->ignore($user->id),
            ],
        ], [
            'store_id.unique' => 'Esa tienda ya pertenece a otro vendedor. Cada vendedor debe tener su propio bloque único.',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'store_id' => $validated['role'] === 'vendedor' ? ($validated['store_id'] ?? null) : null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario mientras tienes la sesión activa.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}