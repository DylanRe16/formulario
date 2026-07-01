<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ContraseñaController;
use App\Http\Controllers\PreguntasController;
use App\Http\Controllers\AsambleamsController;
use App\Http\Controllers\PDFController;

// Rutas públicas
Route::get('/', function () {
    return redirect()->route('ingresar');
});

Route::get('/ingresar', [InicioController::class, 'create'])->name('ingresar');
Route::post('/ingresar', [InicioController::class, 'store'])->name('ingresar');

Route::get('/salir', [InicioController::class, 'destroy'])->name('salir');
Route::get('/perfil', function () {
    return view('modulos.users.mis-datos');
})->name('perfil');

// Rutas protegidas para usuarios autenticados
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::get('/vistas', function () {
    return view('modulos.users.inicio');
})->name('index-inicio');
    // Página inicio
    Route::get('/inicio', [AsambleamsController::class, 'index'])->name('inicio');
    Route::get('/inicio-2', [AsambleamsController::class, 'index2'])->name('inicio-2');
    Route::get('/inicio-3', [AsambleamsController::class, 'index3'])->name('inicio-3');
    Route::get('/inicio-4', [AsambleamsController::class, 'index4'])->name('inicio-4');
    Route::post('/inicio-4/enviar', [AsambleamsController::class, 'store4'])->name('inicio-4-formulario');
    Route::get('/vista-inicio', [AsambleamsController::class, 'view'])->name('vista-inicio');
    // Cambia esto:
    // Route::post('inicio/busqueda', [AsambleamsController::class, 'store']);

    // Por esto:
    Route::match(['get', 'post'], 'inicio/busqueda', [AsambleamsController::class, 'store'])->name('inicio-buscar-responsable');

    Route::post('/inicio/guardar', [AsambleamsController::class, 'create'])->name('inicio-guardar');

    // Contraseña

    Route::get('/contrasena-3', [ContraseñaController::class, 'clave_edit'])->name('contrasena-3');
    Route::post('/contrasena-3', [ContraseñaController::class, 'clave_update'])->name('clave-update');

    // Preguntas seguridad
    Route::get('/preguntas-seguridad', [PreguntasController::class, 'edit'])->name('preguntaSeg-edit');
    Route::post('/preguntas-seguridad', [PreguntasController::class, 'update'])->name('preguntaSeg-update');
});


// Route::match(['get', 'post'], '/contrasena', [ContraseñaController::class, 'manejarContrasena'])->name('contrasena');
//     Route::get('/contrasena2', [ContraseñaController::class, 'mostrarContrasena2'])->name('contrasena2');
//     Route::post('/contrasena2', [ContraseñaController::class, 'procesarContrasena2'])->name('contrasena2');
//     Route::match(['get', 'post'], '/contrasena-2', [ContraseñaController::class, 'cambiarContraseña'])->name('contrasena-2');

// Rutas públicas o sin middleware auth
Route::get('/test-db', function () {
    return view('modulos.users.prueba2');
});


Route::get('/keepalive', function () {
    session(['last_activity' => time()]);
    return response()->json(['status' => 'ok']);
})->middleware('auth');


Route::middleware('auth')->group(function () {
    Route::get('/ayuda', [InicioController::class, 'help'])->name('help');
});



Route::get('/manual-usuario', function () {
    return view('modulos.ayuda-test.index');
})->name('manual-usuario');


// Incluye otros archivos de rutas
require __DIR__ . '/auth.php';
require __DIR__ . '/registro.php';
require __DIR__ . '/datos_personales.php';
require __DIR__ . '/clave.php';
require __DIR__ . '/solicitud.php';
require __DIR__ . '/prototipo.php';
require __DIR__ . '/almacen.php';
require __DIR__ . '/ccombatiente.php';
require __DIR__ . '/cnconstituyente/web.php';
require __DIR__ . '/asambleams.php';
require __DIR__ . '/expediente.php';
require __DIR__ . '/reinsercio_laboral.php';
