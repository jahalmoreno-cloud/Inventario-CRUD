<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductostiendaController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Rutas públicas de autenticación
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rutas exclusivas para Administrador (tiendas y gestión de usuarios/admins)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('stores/create', [StoreController::class, 'create'])->name('stores.create');
    Route::post('stores', [StoreController::class, 'store'])->name('stores.store');
    Route::get('stores/{store}/edit', [StoreController::class, 'edit'])->name('stores.edit');
    Route::put('stores/{store}', [StoreController::class, 'update'])->name('stores.update');
    Route::delete('stores/{store}', [StoreController::class, 'destroy'])->name('stores.destroy');

    Route::resource('users', UserController::class)->except(['show']);
});

// Rutas compartidas entre Administrador y Vendedor (ver tiendas y agregar productos)
Route::middleware(['auth', 'role:admin,vendedor'])->group(function () {
    Route::get('stores', [StoreController::class, 'index'])->name('stores.index');
    Route::get('stores/{store}', [StoreController::class, 'show'])->name('stores.show');
    Route::post('stores/{store}/productos', [ProductostiendaController::class, 'store'])->name('stores.productos.store');
});

// Panel específico del Vendedor
Route::middleware(['auth', 'role:vendedor'])->group(function () {
    Route::get('/vendedor/dashboard', function () {
        return view('vendedor.dashboard');
    })->name('vendedor.dashboard');
});