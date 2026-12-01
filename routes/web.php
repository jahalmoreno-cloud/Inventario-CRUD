<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductostiendaController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Rutas públicas de autenticación y registro
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rutas exclusivas para Administrador
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('stores', [StoreController::class, 'index'])->name('stores.index');
    Route::get('stores/create', [StoreController::class, 'create'])->name('stores.create');
    Route::post('stores', [StoreController::class, 'store'])->name('stores.store');
    Route::get('stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.edit');
    Route::put('stores/{store}', [StoreController::class, 'update'])->name('stores.update');
    Route::delete('stores/{store}', [StoreController::class, 'destroy'])->name('stores.destroy');

    Route::resource('users', UserController::class)->except(['show']);
});

// Rutas de detalle de tienda y CRUD de productos (Admin ve todas; Vendedor solo su propia tienda)
Route::middleware(['auth', 'role:admin,vendedor', 'own.store'])->group(function () {
    Route::get('stores/{store}', [StoreController::class, 'show'])->name('stores.show');

    Route::post('stores/{store}/productos', [ProductostiendaController::class, 'store'])
        ->name('stores.productos.store');

    Route::get('stores/{store}/productos/{producto}/edit', [ProductostiendaController::class, 'edit'])
        ->name('stores.productos.edit');

    Route::put('stores/{store}/productos/{producto}', [ProductostiendaController::class, 'update'])
        ->name('stores.productos.update');

    Route::delete('stores/{store}/productos/{producto}', [ProductostiendaController::class, 'destroy'])
        ->name('stores.productos.destroy');
});

// Panel de respaldo del Vendedor (cuando aún no tiene tienda asignada)
Route::middleware(['auth', 'role:vendedor'])->group(function () {
    Route::get('/vendedor/dashboard', function () {
        $user = auth()->user();
        if ($user->store) {
            return redirect()->route('stores.show', $user->store);
        }
        return view('vendedor.dashboard');
    })->name('vendedor.dashboard');
});