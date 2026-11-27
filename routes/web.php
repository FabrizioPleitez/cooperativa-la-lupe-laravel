<?php

use App\Http\Controllers\AfiliadoController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\TransaccionController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::prefix('empleados')->name('empleados.')->group(function (): void {
    Route::get('/', [EmpleadoController::class, 'index'])->name('index');
    Route::get('/crear', [EmpleadoController::class, 'create'])->name('create');
    Route::post('/', [EmpleadoController::class, 'store'])->name('store');
});

Route::prefix('afiliados')->name('afiliados.')->group(function (): void {
    Route::get('/', [AfiliadoController::class, 'index'])->name('index');
    Route::get('/crear', [AfiliadoController::class, 'create'])->name('create');
    Route::post('/', [AfiliadoController::class, 'store'])->name('store');
});

Route::prefix('transacciones')->name('transacciones.')->group(function (): void {
    Route::get('/deposito', [TransaccionController::class, 'deposito'])->name('deposito');
    Route::post('/deposito', [TransaccionController::class, 'guardarDeposito'])->name('deposito.store');
    Route::get('/retiro', [TransaccionController::class, 'retiro'])->name('retiro');
    Route::post('/retiro', [TransaccionController::class, 'guardarRetiro'])->name('retiro.store');
    Route::get('/historial', [TransaccionController::class, 'historial'])->name('historial');
});
