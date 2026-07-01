<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use App\Models\Siglas;
use App\Models\Tb_sesion;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class InicioController extends Controller
{
    protected $sessionKey = 'usuario_autenticado_id';

    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function create(): View
    {
        return view('modulos.users.ingresar');
    }

    /**
     * Intenta autenticar al usuario CON CONEXIÓN DIRECTA A BD2 Y EXTRAE LOS NOMBRES.
     */
    /**
     * Intenta autenticar al usuario CON CONEXIÓN DIRECTA A BD2 Y EXTRAE LOS NOMBRES.
     */
    public function store(Request $request)
    {
        // 1. Validaciones de entrada
        $request->validate([
            'num_inspectoria' => 'required',
            'password'        => 'required'
        ]);

        $num_inspectoria = $request->input('num_inspectoria');
        $password = $request->input('password');

        // 2. Buscamos al inspector vinculando su Inspectoría y el Estado
        $inspectorData = Tb_sesion::where('unidad_sust_scodreg', $num_inspectoria)
            ->first();

        if (!$inspectorData) {
            return redirect()->back()->with('error', 'ID de Inspectoría no encontrado o no tiene datos asociados');
        }

        // 3. Validar contraseña MD5 contra tb_inspectores
        if (!Hash::check($password, $inspectorData->sclave)) {
            return redirect()->back()->with('error', 'Contraseña incorrecta');
        }

        // 4. Validar si está habilitado
        if (isset($inspectorData->benabled) && !$inspectorData->benabled) {
            return redirect()->back()->with('error', 'El inspector está deshabilitado');
        }

        // 6. Autenticación oficial de Laravel
        Auth::login($inspectorData);

        // --- MODIFICACIÓN: GUARDAMOS EL CÓDIGO EN SESIÓN ---
        // Esto es lo que permite que tu ExpedienteController lo recupere
        Session::put('codigo_inspectoria', $num_inspectoria);
        // ----------------------------------------------------

        $request->session()->regenerate();

        // 8. Redirigir al inicio oficial
        return redirect()->route('inicio');
    }
    /**
     * Cierra la sesión del usuario.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Log::info("Cerrando sesión para usuario ID: " . Auth::id());

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info("Sesión invalidada correctamente");

        return redirect('/ingresar');
    }


    public function help()
    {

        return view('modulos.manual.index');
    }
}
