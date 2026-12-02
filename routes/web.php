<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// auth.session cierra las sesiones abiertas de un usuario cuando cambia su contraseña.
Route::middleware(['auth', 'auth.session', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categorias', CategoriaController::class)->except('show');

    Route::resource('productos', ProductoController::class)->except('show');
    Route::patch('productos/{producto}/activar', [ProductoController::class, 'activar'])->name('productos.activar');

    Route::resource('mesas', MesaController::class)->except('show');

    Route::resource('usuarios', UsuarioController::class)->except('show');

    Route::get('ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::post('ventas/corte', [VentaController::class, 'generarCorte'])->name('ventas.corte');
});
