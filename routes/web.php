<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CobroController;
use App\Http\Controllers\CorteCajaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\Mesero;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SucursalActivaController;
use App\Http\Controllers\SucursalController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// auth.session cierra las sesiones abiertas de un usuario cuando cambia su contraseña.
Route::middleware(['auth', 'auth.session', 'mesero'])->prefix('meseros')->name('meseros.')->group(function () {
    Route::get('/', [Mesero\MesaController::class, 'index'])->name('mesas');
    Route::post('mesas/{mesa}/abrir', [Mesero\MesaController::class, 'abrir'])->name('mesas.abrir');
    Route::post('mesas/{mesa}/liberar', [Mesero\MesaController::class, 'liberar'])->name('mesas.liberar');

    Route::get('ordenes/{orden}', [Mesero\OrdenController::class, 'show'])->name('ordenes.show');
    Route::post('ordenes/{orden}/productos', [Mesero\OrdenController::class, 'agregarProductos'])->name('ordenes.productos.store');
    Route::patch('ordenes/{orden}/productos/{detalle}', [Mesero\OrdenController::class, 'actualizarCantidad'])->name('ordenes.productos.update');
    Route::delete('ordenes/{orden}/productos/{detalle}', [Mesero\OrdenController::class, 'quitarProducto'])->name('ordenes.productos.destroy');
    Route::post('ordenes/{orden}/cuenta', [Mesero\OrdenController::class, 'pedirCuenta'])->name('ordenes.cuenta');
    Route::post('ordenes/{orden}/cancelar', [Mesero\OrdenController::class, 'cancelar'])->name('ordenes.cancelar');
});

Route::middleware(['auth', 'auth.session', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categorias', CategoriaController::class)->except('show');

    Route::resource('productos', ProductoController::class)->except('show');
    Route::patch('productos/{producto}/activar', [ProductoController::class, 'activar'])->name('productos.activar');

    Route::resource('mesas', MesaController::class)->except('show');

    Route::resource('usuarios', UsuarioController::class)->except('show');

    Route::get('ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::post('ventas/corte', [VentaController::class, 'generarCorte'])->name('ventas.corte');

    Route::get('cobros', [CobroController::class, 'index'])->name('cobros.index');
    Route::get('cobros/{orden}', [CobroController::class, 'show'])->name('cobros.show');
    Route::post('cobros/{orden}', [CobroController::class, 'store'])->name('cobros.store');
    Route::post('cobros/mesas/{mesa}/liberar', [CobroController::class, 'liberar'])->name('cobros.liberar');

    Route::get('tickets/ordenes/{orden}', [TicketController::class, 'orden'])->name('tickets.orden');

    Route::get('cortes', [CorteCajaController::class, 'index'])->name('cortes.index');
    Route::get('cortes/{corte}', [CorteCajaController::class, 'show'])->name('cortes.show');

    Route::middleware('admin.general')->group(function () {
        Route::post('sucursal-activa', SucursalActivaController::class)->name('sucursal-activa.update');

        Route::resource('sucursales', SucursalController::class)
            ->parameters(['sucursales' => 'sucursal'])
            ->except(['show', 'destroy']);
    });
});
