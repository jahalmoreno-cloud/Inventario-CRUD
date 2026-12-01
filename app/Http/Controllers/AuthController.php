<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    private const ADMIN_SECRET_CODE = '2465269';

    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        $stores = Store::orderBy('nombre_tienda')->get();
        return view('auth.register', compact('stores'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'vendedor'])],
            'admin_code' => ['nullable', 'string'],
            'store_id' => ['nullable', 'exists:stores,id'],
        ]);

        if ($validated['role'] === 'admin') {
            if (($validated['admin_code'] ?? '') !== self::ADMIN_SECRET_CODE) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation', 'admin_code'))
                    ->withErrors([
                        'admin_code' => 'Contraseña de autorización incorrecta. Solo puedes registrarte como Vendedor o ingresar la clave válida de Administrador.',
                    ]);
            }
            $storeId = null;
        } else {
            if (empty($validated['store_id'])) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation'))
                    ->withErrors([
                        'store_id' => 'Debes seleccionar la tienda asignada para el perfil de Vendedor.',
                    ]);
            }
            $storeId = $validated['store_id'];
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'store_id' => $storeId,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectByRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('stores.index');
        }

        if ($user->store) {
            return redirect()->route('stores.show', $user->store);
        }

        return redirect()->route('vendedor.dashboard');
    }
}