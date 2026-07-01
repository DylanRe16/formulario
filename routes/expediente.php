<?php

use App\Http\Controllers\ExpedienteController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/expediente', [App\Http\Controllers\ExpedienteController::class, 'index'])->name('expediente.index');
    Route::post('/expediente/guardar', [App\Http\Controllers\ExpedienteController::class, 'store'])->name('expediente.store');
    
    // Rutas de búsqueda
    Route::get('/expediente/buscar', [App\Http\Controllers\ExpedienteController::class, 'buscar'])->name('expediente.buscar');
    Route::get('/expediente/buscar-ajax', [App\Http\Controllers\ExpedienteController::class, 'buscarAjax'])->name('expediente.buscarAjax');
    Route::get('/expediente/buscar-rif-ajax', [App\Http\Controllers\ExpedienteController::class, 'buscarRifAjax'])->name('expediente.buscarRifAjax');
});
