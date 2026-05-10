<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\ImagenVehiculoController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\ResenaController;
use App\Http\Controllers\UbicacionController;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// ─── Rutas protegidas ──────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    // CRUDs
    Route::resource('usuarios',   UsuarioController::class);
    Route::resource('vehiculos',  VehiculoController::class);
    Route::resource('imagenes',   ImagenVehiculoController::class);
    Route::resource('compras',    CompraController::class);
    Route::resource('pagos',      PagoController::class);
    Route::resource('favoritos',  FavoritoController::class);
    Route::resource('resenas',    ResenaController::class);
    Route::resource('ubicaciones', UbicacionController::class);

    // Historial de transacciones
    Route::get('/historial', function () {
        $datos = \App\Models\Compra::with([
            'usuario',
            'vehiculo.vendedor',
            'vehiculo.ubicacion',
            'pagos',
            'vehiculo.resenas.usuario'
        ])->get();
        return view('historial', compact('datos'));
    })->name('historial');

});