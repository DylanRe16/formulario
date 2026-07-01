<?php

use App\Http\Controllers\AsambleamsController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\CNConstituyente\CNCController;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\CcombatienteController;
// use App\Http\Controllers\DatoPersonalController;
use App\Http\Controllers\ServicioController;

Route::middleware('auth')->group(function () {
    // Route::get('/reportes', [AsambleamsController::class, 'report'])->name('asambleams.report');
    // Route::get('/cnconstituyente', function () {
    //     return view('modulos.cnconstituyente.index');
    // })->name('cnconstituyente-index');
// Ruta para el formulario de edición
Route::get('/servicios/{id}/editar', [ServicioController::class, 'edit'])->name('servicios.edit');

// Ruta para actualizar (se usa PUT o PATCH)
Route::put('/servicios/{id}', [ServicioController::class, 'update'])->name('servicios.update');

// Ruta para eliminar
Route::delete('/servicios/{id}', [ServicioController::class, 'destroy'])->name('servicios.destroy');
Route::delete('/sala/{id}/{id_diagnostico}', [SalaController::class, 'destroy'])->name('sala.destroy');

    Route::get('/registrar', [AsambleamsController::class, 'create'])->name('asambleaes.create');
    Route::get('/getVocero', [AsambleamsController::class, 'getVocero'])->name('asambleaes.getVocero');

    Route::post('/guardarRegistro', [AsambleamsController::class, 'store'])->name('asambleaes.store');
    Route::post('/guardarRegistro2', [AsambleamsController::class, 'store2'])->name('asambleaes.store2');
    Route::post('/guardarRegistro2-', [AsambleamsController::class, 'view2'])->name('asambleaes.view2');
    Route::post('/guardarRegistro3', [AsambleamsController::class, 'store3'])->name('asambleaes.store3');
    Route::post('/guardarRegistro4', [AsambleamsController::class, 'store4'])->name('asambleaes.store4');

    Route::post('/sala/ver', [SalaController::class, 'ver'])->name('sala.ver');
    Route::get('/sala', [SalaController::class, 'index'])->name('asambleaes.sala');
    Route::post('/sala/agregar-1', [SalaController::class, 'store'])->name('sala.store');
    Route::get('/sala-2/{id}', [SalaController::class, 'index2'])->name('sala.index2');
    Route::post('/sala/agregar-2', [SalaController::class, 'store2'])->name('sala.store2');
    Route::get('/sala-3/{id}', [SalaController::class, 'index3'])->name('sala.index3');
    Route::post('/sala/agregar-3', [SalaController::class, 'store3'])->name('sala.store3');
    Route::get('/sala-4/{id}', [SalaController::class, 'index4'])->name('sala.index4');
    Route::post('/sala/agregar-4', [SalaController::class, 'store4'])->name('sala.store4');



    route::get('/diagnostico/vista', function () {
        return view('modulos.diagnostico.index');
    })->name('diagnostico-index');

    // Route::get('/ccombatiente/registrar', [CcombatienteController::class, 'show'])->name('ccombatiente-registrar');
    // Route::post('/ccombatiente/registrar', [CcombatienteController::class, 'busqueda'])->name('busqueda-siggefirh');
    // Route::post('/ccombatiente/registrar/crear', [CcombatienteController::class, 'store'])->name('dato-personal-crear');
    // Route::get('municipios/{estadoId}', [CcombatienteController::class, 'getMunicipios'])->name('getMunicipios');
    // Route::get('parroquias/{municipioId}', [CcombatienteController::class, 'getParroquias'])->name('getParroquias');
});
