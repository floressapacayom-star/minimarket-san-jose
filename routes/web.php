<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\PuntoVentaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\HistorialVentasController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\GastoCajaController;
use App\Http\Controllers\AjusteInventarioController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\ReporteVentasController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdministracionController;
use App\Http\Controllers\InventarioInicialController;
use App\Http\Controllers\ValorizacionController;
use App\Http\Middleware\VerificarRol;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::middleware(VerificarRol::class . ':ADMINISTRADOR,CAJERO')->group(function () {
        Route::get('/caja', [CajaController::class, 'index'])->name('caja.index');
        Route::post('/caja/sesiones/{id}/cerrar', [CajaController::class, 'cerrar'])
            ->whereNumber('id')->name('caja.cerrar');
    });

    Route::post('/caja/{id}/abrir', [CajaController::class, 'abrir'])
        ->middleware(VerificarRol::class . ':CAJERO')->whereNumber('id')->name('caja.abrir');

    Route::middleware(VerificarRol::class . ':CAJERO')->group(function () {
        Route::get('/pos', [PuntoVentaController::class, 'index'])->name('pos.index');
        Route::post('/pos', [PuntoVentaController::class, 'guardar'])->name('pos.store');
    });

    Route::middleware(VerificarRol::class . ':ADMINISTRADOR,CAJERO')->group(function () {
        Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
        Route::post('/clientes', [ClienteController::class, 'guardar'])->name('clientes.store');
        Route::put('/clientes/{id}', [ClienteController::class, 'guardar'])->whereNumber('id')->name('clientes.update');
    });

    Route::get('/ventas/historial', [HistorialVentasController::class, 'index'])
        ->middleware(VerificarRol::class . ':ADMINISTRADOR,CAJERO')->name('ventas.historial');

    Route::get('/pos/tickets/{id}', [PuntoVentaController::class, 'ticket'])
        ->middleware(VerificarRol::class . ':ADMINISTRADOR,CAJERO')->whereNumber('id')->name('pos.ticket');

    Route::middleware(VerificarRol::class . ':ADMINISTRADOR')->group(function () {
        Route::get('/caja/sesiones/{id}/gastos', [GastoCajaController::class, 'index'])
            ->whereNumber('id')->name('caja.gastos');
        Route::post('/caja/sesiones/{id}/gastos', [GastoCajaController::class, 'guardar'])
            ->whereNumber('id')->name('caja.gastos.store');
    });

    Route::post('/inventario/lotes/{id}/ajuste', [AjusteInventarioController::class, 'guardar'])
        ->middleware(VerificarRol::class . ':ADMINISTRADOR')->whereNumber('id')->name('inventario.ajuste');

    Route::middleware(VerificarRol::class . ':ADMINISTRADOR')->group(function () {
        Route::get('/ventas/{id}/devoluciones', [DevolucionController::class, 'index'])
            ->whereNumber('id')->name('ventas.devolucion');
        Route::post('/ventas/{id}/devoluciones', [DevolucionController::class, 'guardar'])
            ->whereNumber('id')->name('ventas.devolucion.store');
    });

    Route::get('/reportes/ventas', [ReporteVentasController::class, 'index'])
        ->middleware(VerificarRol::class . ':ADMINISTRADOR')->name('ventas.reporte');

    Route::middleware(VerificarRol::class . ':ADMINISTRADOR')->group(function () {
        Route::get('/usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::post('/usuarios', [UsuarioController::class, 'guardar'])->name('usuarios.store');
        Route::put('/usuarios/{id}', [UsuarioController::class, 'guardar'])->whereNumber('id')->name('usuarios.update');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(VerificarRol::class . ':ADMINISTRADOR')->group(function () {
        Route::get('/administracion/control', [AdministracionController::class, 'index'])->name('administracion.control');
        Route::post('/administracion/descuentos', [AdministracionController::class, 'autorizar'])->name('administracion.autorizar');
        Route::post('/administracion/configuracion', [AdministracionController::class, 'configurar'])->name('administracion.configurar');
        Route::get('/inventario/inicial', [InventarioInicialController::class, 'index'])->name('inventario.inicial');
        Route::post('/inventario/inicial', [InventarioInicialController::class, 'guardar'])->name('inventario.inicial.store');
    });

    Route::get('/inventario/valorizacion', [ValorizacionController::class, 'index'])
        ->middleware(VerificarRol::class . ':ADMINISTRADOR,ALMACENERO')->name('inventario.valorizacion');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(VerificarRol::class . ':ADMINISTRADOR,CAJERO,ALMACENERO')
        ->name('dashboard');

    Route::middleware(VerificarRol::class . ':ADMINISTRADOR')->group(function () {
        Route::prefix('catalogos')->name('catalogos.')->group(function () {
            Route::get('/', fn() => redirect()->route('catalogos.index', [
                'catalogo' => 'categorias',
            ]))->name('inicio');

            Route::get('/{catalogo}', [CatalogoController::class, 'index'])
                ->whereIn('catalogo', ['categorias', 'unidades'])
                ->name('index');

            Route::post('/{catalogo}', [CatalogoController::class, 'guardar'])
                ->whereIn('catalogo', ['categorias', 'unidades'])
                ->name('store');

            Route::put('/{catalogo}/{id}', [CatalogoController::class, 'guardar'])
                ->whereIn('catalogo', ['categorias', 'unidades'])
                ->whereNumber('id')
                ->name('update');
        });

        Route::post('/productos', [ProductoController::class, 'guardar'])
            ->name('productos.store');

        Route::put('/productos/{id}', [ProductoController::class, 'guardar'])
            ->whereNumber('id')
            ->name('productos.update');

        Route::post('/proveedores', [ProveedorController::class, 'guardar'])
            ->name('proveedores.store');

        Route::put('/proveedores/{id}', [ProveedorController::class, 'guardar'])
            ->whereNumber('id')
            ->name('proveedores.update');
    });

    Route::middleware(VerificarRol::class . ':ADMINISTRADOR,ALMACENERO')->group(function () {
        Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
        Route::get('/inventario/lotes/{id}/kardex', [InventarioController::class, 'kardex'])->whereNumber('id')->name('inventario.kardex');

        Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
        Route::get('/compras/nueva', [CompraController::class, 'formulario'])->name('compras.create');
        Route::post('/compras', [CompraController::class, 'guardar'])->name('compras.store');
        Route::get('/compras/{id}', [CompraController::class, 'formulario'])->whereNumber('id')->name('compras.show');
        Route::put('/compras/{id}', [CompraController::class, 'guardar'])->whereNumber('id')->name('compras.update');
        Route::post('/compras/{id}/recibir', [CompraController::class, 'recibir'])->whereNumber('id')->name('compras.recibir');
        Route::post('/compras/{id}/cancelar', [CompraController::class, 'cancelar'])->whereNumber('id')->name('compras.cancelar');

        Route::get('/productos', [ProductoController::class, 'index'])
            ->name('productos.index');

        Route::get('/proveedores', [ProveedorController::class, 'index'])
            ->name('proveedores.index');
    });
});