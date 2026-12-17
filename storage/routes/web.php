<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/inicio');

// HU-01: inicio de sesion (solo para quien no ha ingresado)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'mostrar'])->name('login');
    Route::post('/login', [LoginController::class, 'ingresar'])
        ->middleware('throttle:5,1') // maximo 5 intentos por minuto
        ->name('login.ingresar');
});

// Rutas internas: requieren sesion y no se guardan en cache (HU-02)
Route::middleware(['auth', 'sin.cache'])->group(function () {
    Route::post('/logout', [LoginController::class, 'salir'])->name('logout');

    // HU-03: inicio segun rol
    Route::get('/inicio', InicioController::class)->name('inicio');

    // HU-04 a HU-08: solo Administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('productos', ProductoController::class)
            ->except(['show', 'destroy']); // no se eliminan productos
        Route::patch('productos/{producto}/precio', [ProductoController::class, 'actualizarPrecio'])
            ->name('productos.precio');
        Route::patch('productos/{producto}/estado', [ProductoController::class, 'cambiarEstado'])
            ->name('productos.estado');
    });
});
