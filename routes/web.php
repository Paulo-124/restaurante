<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MesaController;

// Rutas para usuarios que todavía no han iniciado sesión.
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'show'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->name('login.authenticate');

});

// Inicio y cierre de sesión.
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('inicio');
    })->name('inicio');

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});

// Rutas del módulo de categorías.
Route::resource('categorias', CategoriaController::class)
    ->except(['show']);

// Rutas del módulo de productos.
Route::resource('productos', ProductoController::class);

// Ruta para activar o desactivar productos.
Route::patch(
    'productos/{producto}/estado',
    [ProductoController::class, 'cambiarEstado']
)->name('productos.estado');

// Rutas del módulo Mesas
Route::resource('mesas', MesaController::class)
    ->except(['destroy']);

Route::patch('mesas/{mesa}/activa',
    [MesaController::class, 'cambiarActiva'])
    ->name('mesas.activa');
