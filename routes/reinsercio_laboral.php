<?php

use Illuminate\Support\Facades\Route;


Route::get('/ReinsercionLaboral/Ingresar', function () {
    return view('modulos.reinsercion.ingresar');
})->name('reinsercion-laboral-ingresar');

Route::get('/ReinsercionLaboral/Vista', function () {
   return view('modulos.reinsercion.index');
})->name('reinsercion-laboral-Vista');
Route::get('/ReinsercionLaboral/Registra', function () {
   return view('modulos.reinsercion.register');
})->name('reinsercion-laboral-Registra');
Route::middleware('auth')->group(function () {
    Route::get('/almacen', function () {
        return view('modulos.almacen.index');
    })->name('almacen-inventario');


   
});
