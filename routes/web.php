<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarifasController;
use App\Http\Controllers\EncargoController;

Route::get('/', function () {
    return redirect()->route('tarifas');
});

// Redirige automáticamente a la ruta tarifas en lugar de devolver el view
Route::get('/tarifas', [TarifasController::class, 'index'])->name('tarifas');

Route::get('/encargo', [EncargoController::class, 'create'])->name('encargo.crear');
Route::post('/encargo', [EncargoController::class, 'store'])->name('encargo.guardar');
Route::get('/encargo/ok', [EncargoController::class, 'ok'])->name('encargo.ok');
