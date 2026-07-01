<?php
namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    protected $sessionKey = 'usuario_autenticado_id';

    public function create(): View
    {
        return view('modulos.users.ingresar');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        // Capturamos el nuevo campo del formulario y la contraseña
        $num_inspectoria = $request->input('num_inspectoria');
        $password = $request->input('password');
        
        // Ajustado a la tabla diagnostico_inspectoria.tb_inspectoria
        $user = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_inspectoria')
            ->where('id_inspectoria', $num_inspectoria) // Buscamos por ID de inspectoría
            ->first();

        // Verificamos si existe, si está habilitado y la contraseña
        // Nota: Asegúrate de que el campo de la clave en tb_inspectoria se llame 'sclave' 
        // o cámbialo por el nombre correcto de esa tabla (ej. 'password')
        if ($user && $user->benabled && Hash::check($password, $user->sclave)) {
            
            // Autenticación exitosa - Guardamos el ID de la inspectoría en sesión
            Session::put($this->sessionKey, $user->id_inspectoria);

            $request->session()->regenerate();

            return response()->json([
                'success' => true,
                'redirect' => route('inicio')
            ]);

        } else {
            return response()->json([
                'success' => false,
                'message' => 'Número de inspectoría o credenciales inválidas'
            ], 401);
        }
    }

    public function destroy(Request $request): RedirectResponse
    {
        Session::forget($this->sessionKey);
        $request->session()->regenerateToken();
        return redirect('/ingresar');
    }

    /**
     * Muestra la vista de inicio.
     *
     * @return View
     */
    public function inicio(): View
    {
        $usuario = null;
        if (session()->has($this->sessionKey)) {
            $userId = session($this->sessionKey);
            $usuario = DB::connection('bd2')->table('public.tb_persona')->where('id_persona', $userId)->first();
        }

        return view('modulos.users.inicio', ['usuario' => $usuario]);
    }
}