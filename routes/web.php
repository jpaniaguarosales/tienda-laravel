<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarifasController;
use App\Http\Controllers\EncargoController;

Route::get('/', function () {
    return redirect()->route('tarifas');
});

// Redirige automáticamente a la ruta tarifas en lugar de devolver el view
Route::get('/tarifas', [TarifasController::class, 'index'])->name('tarifas');

Route::get('/tarifas/crear', [TarifasController::class, 'create'])->name('tarifas.create');
Route::post('/tarifas', [TarifasController::class, 'store'])->name('tarifas.store');

// Edición y borrado
Route::get('/tarifas/{tarifa}/editar', [TarifasController::class, 'edit'])->name('tarifas.edit');
Route::put('/tarifas/{tarifa}', [TarifasController::class, 'update'])->name('tarifas.update');
Route::delete('/tarifas/{tarifa}', [TarifasController::class, 'destroy'])->name('tarifas.destroy');

Route::get('/encargo', [EncargoController::class, 'create'])->name('encargo.crear');
Route::post('/encargo', [EncargoController::class, 'store'])->name('encargo.guardar');
Route::get('/encargo/ok', [EncargoController::class, 'ok'])->name('encargo.ok');
