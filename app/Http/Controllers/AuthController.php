<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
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
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in(['admin', 'vendedor'])],
            'admin_code' => ['nullable', 'string'],
        ];

        if ($request->input('role') === 'vendedor') {
            $rules['Nombre_Tienda'] = ['required', 'string', 'max:100'];
            $rules['tipo_tienda'] = ['required', 'string', 'max:100'];
            $rules['Direccion'] = ['required', 'string', 'max:200'];
            $rules['Telefono'] = ['nullable', 'string', 'max:20'];
        }

        $validated = $request->validate($rules);

        if ($validated['role'] === 'admin') {
            if (($validated['admin_code'] ?? '') !== self::ADMIN_SECRET_CODE) {
                return back()
                    ->withInput($request->except('password', 'password_confirmation', 'admin_code'))
                    ->withErrors([
                        'admin_code' => 'Contraseña de autorización incorrecta. Solo puedes registrarte como Vendedor o ingresar la clave válida de Administrador.',
                    ]);
            }

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'admin',
                'store_id' => null,
            ]);
        } else {
            $user = DB::transaction(function () use ($validated) {
                $baseSlug = Str::slug($validated['Nombre_Tienda']);
                $slug = $baseSlug;
                $counter = 1;
                while (Store::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $store = Store::create([
                    'Nombre_Tienda' => $validated['Nombre_Tienda'],
                    'tipo_tienda' => $validated['tipo_tienda'],
                    'Direccion' => $validated['Direccion'],
                    'Telefono' => $validated['Telefono'] ?? null,
                    'slug' => $slug,
                    'Email' => $validated['email'],
                    'Estado_Activo' => true,
                ]);

                return User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'vendedor',
                    'store_id' => $store->id,
                ]);
            });
        }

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