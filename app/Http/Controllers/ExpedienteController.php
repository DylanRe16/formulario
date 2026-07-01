<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpedienteController extends Controller
{
    public function index(){

        $codigoInspectoria = session('codigo_inspectoria', '000');
        // Obtener estatus
        $estatus = \DB::connection('bd4')
                    ->table('inventario_expedientes.tb_estatus')
                    ->where('benabled', true)
                    ->get();

        // Obtener motivos
        $motivos = \DB::connection('bd4')
                    ->table('inventario_expedientes.tb_motivos')
                    ->where('benabled', true)
                    ->orderBy('sdescripcion', 'asc')
                    ->get();

        // Obtener salas
        $salas = \DB::connection('bd4')
                    ->table('inventario_expedientes.tb_sala')
                    ->where('benabled', true)
                    ->get();
            
        // Pasamos las tres variables a la vista
        return view('modulos.expediente.expediente', compact('estatus', 'motivos', 'salas', 'codigoInspectoria'));
    }

   public function store(Request $request)
    {
        // 1. Validaciones
        $request->validate([
        'codigoInspectoria'     => 'required|string',
        'año'                   => 'required|integer',
        'ssala'                 => 'required|integer',
        'n_numero'              => 'required|integer',
        'fecha_ingreso'         => 'required|date',
        'estatus'               => 'required|integer',
        'id_motivos'            => 'required|integer',
        'fecha_ult_activacion'  => 'required|date',
        'cantidad_trabajadores' => 'required|integer|min:0',
        'piezas'                => 'required|integer|min:0',
        'nro_folios'            => 'required|integer|min:0',
    ], [], [
        'codigoInspectoria'     => 'Código de Inspectoría',
        'año'                   => 'Año',
        'ssala'                 => 'Sala',
        'n_numero'              => 'Número de expediente',
        'fecha_ingreso'         => 'Fecha de ingreso',
        'estatus'               => 'Estatus',
        'id_motivos'            => 'Motivo',
        'fecha_ult_activacion'  => 'Fecha última actuación',
        'cantidad_trabajadores' => 'Cantidad de trabajadores',
        'piezas'                => 'Piezas',
        'nro_folios'            => 'Nro de folios',
    ]);

    try {
        $codReg = trim($request->input('codigoInspectoria'));

        DB::connection('bd4')->beginTransaction();

        // 2. Insertar en tb_expediente
        $idExpediente = DB::connection('bd4')->table('inventario_expedientes.tb_expediente')
            ->insertGetId([
                'unidad_sustan_scodreg'   => $codReg,
                'nannio'                  => (int) $request->input('año'),
                'sala_id'                 => (int) $request->input('ssala'),
                'nro_expediente'          => (int) $request->input('n_numero'),
                'dfecha_registro'         => $request->input('fecha_ingreso'),
                'motivo_id'               => (int) $request->input('id_motivos'),
                'ncant_trabajador'        => (int) $request->input('cantidad_trabajadores'),
                'npiezas'                 => (int) $request->input('piezas'),
                'nnro_folio'              => (int) $request->input('nro_folios'),
                'sobservacion'            => $request->input('observaciones'),
                'nusuario_creacion'       => (int) Auth::id(),
                'dfecha_creacion'         => now(),
            ], 'id_expediente'); 

        // 3. Insertar en tb_expediente_estatus
        DB::connection('bd4')->table('inventario_expedientes.tb_expediente_estatus')->insert([
            'expediente_id'     => $idExpediente,
            'estatus_id'        => (int) $request->input('estatus'),
            'sultima_actuacion' => $request->input('fecha_ult_activacion'),
            'sobservacion'      => $request->input('observaciones'),
            'benabled'          => true,
            'nusuario_creacion' => (int) Auth::id(),
            'dfecha_creacion'   => now(),
        ]);

        DB::connection('bd4')->commit();

        return redirect()->back()->with('success', 'Expediente registrado con éxito.');

    } catch (\Exception $e) {
        DB::connection('bd4')->rollBack();
        \Log::error("Error al guardar expediente: " . $e->getMessage());
        return redirect()->back()->with('error', 'Error al guardar: ' . $e->getMessage());
    }
}

    public function buscar(Request $request)
{
    // Obtenemos los valores desde el query string
    $nacionalidad = $request->query('nacionalidad');
    $documento = $request->query('documento');

    $persona = DB::connection('third_pgsql')
                ->table('saime')
                ->where('letra', $nacionalidad)
                ->where('numcedula', $documento)
                ->first();

    // 1. Concatenamos todos los campos
    $nombreBruto = $persona 
        ? $persona->primer_nombre . ' ' . $persona->segundo_nombre . ' ' . $persona->primer_apellido . ' ' . $persona->segundo_apellido 
        : '';

    // 2. Limpiamos espacios: trim quita los extremos, preg_replace reduce múltiples espacios a uno
    $nombreEncontrado = $persona 
        ? preg_replace('/\s+/', ' ', trim($nombreBruto)) 
        : 'Persona no encontrada';

    // Para mantener los datos que ya tenías en index, volvemos a llamarlos:
    $codigoInspectoria = session('codigo_inspectoria', '000');
    $estatus = DB::connection('bd4')->table('inventario_expedientes.tb_estatus')->where('benabled', true)->get();
    $motivos = DB::connection('bd4')->table('inventario_expedientes.tb_motivos')->where('benabled', true)->get();
    $salas = DB::connection('bd4')->table('inventario_expedientes.tb_sala')->where('benabled', true)->get();

    return view('modulos.expediente.expediente', compact(
        'estatus', 'motivos', 'salas', 'codigoInspectoria', 'nombreEncontrado'
    ));
}

 public function buscarAjax(Request $request)
{
    // Obtenemos los valores. Nota: 'nacionalidad' es el parámetro en el JS
    $nacionalidad = $request->query('nacionalidad');
    $cedula = $request->query('cedula');

    $persona = DB::connection('third_pgsql')
                ->table('saime')
                ->where('letra', $nacionalidad)
                ->where('numcedula', $cedula)
                ->first();

    if ($persona) {
        $nombreCompleto = trim(
            ($persona->primer_nombre ?? '') . ' ' . 
            ($persona->segundo_nombre ?? '') . ' ' . 
            ($persona->primer_apellido ?? '') . ' ' . 
            ($persona->segundo_apellido ?? '')
        );
        
        // Limpiamos los espacios extras con una expresión regular
        $nombreLimpio = preg_replace('/\s+/', ' ', $nombreCompleto);
        
        return response()->json(['nombre' => $nombreLimpio]);
    }

    return response()->json(['nombre' => null]);
}

public function buscarRifAjax(Request $request)
{
    $tipo = $request->query('tipo');
    $rif = $request->query('rif');

    $rifCompletoConGuion = $tipo . '-' . $rif;
    $rifCompletoSinGuion = $tipo . $rif;

    // 1. Intentar buscar en RNEE (bd7)
    $empresa = DB::connection('bd7')
                ->table('rnee_empresa')
                ->where(function($query) use ($rifCompletoConGuion, $rifCompletoSinGuion) {
                    $query->where('srif', $rifCompletoConGuion)
                          ->orWhere('srif', $rifCompletoSinGuion);
                })
                ->first();

    if ($empresa) {
        return response()->json([
            'razon_social' => $empresa->srazon_social ?? '',
            'denominacion' => $empresa->sdenominacion_comercial ?? ''
        ]);
    }

    // 2. Si no se encontró, buscar en SENIAT (third_pgsql)
    $seniat = DB::connection('third_pgsql')
                ->table('seniat')
                ->where(function($query) use ($rifCompletoConGuion, $rifCompletoSinGuion) {
                    $query->where('srif', $rifCompletoConGuion)
                          ->orWhere('srif', $rifCompletoSinGuion);
                })
                ->first();

    if ($seniat) {
        return response()->json([
            'razon_social' => $seniat->srazon_social ?? '',
            'denominacion' => $seniat->sdenominacion_comercial ?? ''
        ]);
    }

    // 3. Si no existe en ninguno
    return response()->json(['razon_social' => null, 'denominacion' => null]);
}
   
}