<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PedidoItemController;
use App\Http\Controllers\SalonController;
use App\Http\Controllers\CocinaController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\ReporteController;

// Usuarios que no han iniciado sesión.
Route::middleware('guest')->group(function () {

    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');

    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.authenticate');
});

// Todos los usuarios autenticados.
Route::middleware('auth')->group(function () {

    // Inicio.
    Route::get('/', function () {
        return view('inicio');
    })->name('inicio');

    // Cerrar sesión.
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    // Categorías: solamente administrador.
    Route::middleware('rol:administrador')->group(function () {

        Route::resource('categorias', CategoriaController::class)
            ->except(['show']);
    });

// Caja: consulta para administrador y cajero.
Route::middleware('rol:administrador,cajero')->group(function () {

    Route::get('/caja', [CajaController::class, 'index'])
        ->name('caja.index');
});

// Caja: apertura exclusiva para cajero.
Route::middleware('rol:cajero')->group(function () {

    Route::post('/caja/abrir', [CajaController::class, 'abrir'])
        ->name('caja.abrir');

    Route::post('/caja/cerrar', [CajaController::class, 'cerrar'])
        ->name('caja.cerrar');

});

    // Productos: consulta para todos los roles.
    Route::middleware('rol:administrador,mesero,cocinero,cajero')->group(function () {

        Route::resource('productos', ProductoController::class)
            ->only(['index', 'show']);
    });

    // Productos: gestión solamente para administrador.
    Route::middleware('rol:administrador')->group(function () {

        Route::resource('productos', ProductoController::class)
            ->except(['index', 'show']);

        Route::patch(
            'productos/{producto}/estado',
            [ProductoController::class, 'cambiarEstado']
        )->name('productos.estado');
    });

    // Usuarios: gestión solamente para administrador.
    Route::middleware('rol:administrador')->group(function () {

        Route::resource('usuarios', UsuarioController::class)
            ->except(['show', 'destroy']);

        Route::patch(
            'usuarios/{usuario}/estado',
            [UsuarioController::class, 'cambiarEstado']
        )->name('usuarios.estado');
    });

    // Mesas: consulta para administrador, mesero y cajero.
    Route::middleware('rol:administrador,mesero,cajero')->group(function () {

        Route::resource('mesas', MesaController::class)
            ->only(['index', 'show']);
    });

    // Mesas: gestión solamente para administrador.
    Route::middleware('rol:administrador')->group(function () {

        Route::resource('mesas', MesaController::class)
            ->except(['index', 'show', 'destroy']);

        Route::patch(
            'mesas/{mesa}/activa',
            [MesaController::class, 'cambiarActiva']
        )->name('mesas.activa');
    });

        // Pedidos: creación y gestión para administrador y mesero.
    Route::middleware('rol:administrador,mesero')->group(function () {

        Route::resource('pedidos', PedidoController::class)
            ->only(['create', 'store']);

        Route::patch(
            'pedidos/{pedido}/enviar',
            [PedidoController::class, 'enviarACocina']
        )->name('pedidos.enviar');

        Route::patch(
            'pedidos/{pedido}/espera-cuenta',
            [PedidoController::class, 'esperaCuenta']
        )->name('pedidos.espera-cuenta');

        Route::patch(
            'pedidos/{pedido}/anular',
            [PedidoController::class, 'anular']
        )->name('pedidos.anular');

        Route::post(
            'pedidos/{pedido}/items',
            [PedidoItemController::class, 'store']
        )->name('pedidos.items.store');

        Route::patch(
            'items/{item}/estado',
            [PedidoItemController::class, 'cambiarEstado']
        )->name('items.estado');
    });

    // Pedidos: consulta para administrador, mesero y cajero.
    Route::middleware('rol:administrador,mesero,cajero')->group(function () {

        Route::resource('pedidos', PedidoController::class)
            ->only(['index', 'show']);
    });

        // Salón: consulta para administrador, mesero y cajero.
    Route::middleware('rol:administrador,mesero,cajero')->group(function () {

        Route::get('/salon', [SalonController::class, 'index'])
            ->name('salon.index');
    });

    // Cocina: consulta exclusiva para administrador y cocinero.
Route::middleware('rol:administrador,cocinero')->group(function () {
    Route::get('/cocina', [CocinaController::class, 'index'])
        ->name('cocina.index');

    Route::patch('/cocina/items/{item}/estado', [CocinaController::class, 'cambiarEstado'])
        ->name('cocina.items.estado');
});

    // Reportes: consulta exclusiva para administrador.
    Route::middleware('rol:administrador')->group(function () {

        Route::get('/reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');
    });
});
