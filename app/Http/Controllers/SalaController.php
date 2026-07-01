<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Exception;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalaController extends Controller
{
    public function ver(Request $request){
          $nro_unidad_sustantiva = Auth::user()->unidad_sust_scodreg;

        $inspectoria = DB::connection('bd4')
            ->table('public.unidad_sustantiva')
            ->where('scodreg', $nro_unidad_sustantiva) // Buscamos por ID de inspectoría
            ->first();
        $entidad_inspectoria = DB::connection('bd4')
            ->table('public.entidad')
            ->where('nentidad', $inspectoria->nentidad)
            ->first();
        $region_inspectoria = DB::connection('bd4')
            ->table('public.region')
            ->where('id', $entidad_inspectoria->nregion)
            ->first();
        // return $inspectoria;
        $tipo_inpectoria = DB::connection('bd4')
            ->table('public.tipo_unidad_sustantiva')
            ->where('id', $inspectoria->tipo_unid_sust_id)
            ->first();  
        $busqueda_sala = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico_sala')
            ->where('id_diagnostico_sala', $request->id_sala)
            ->first();
        // $busqueda_servicio = DB::connection('bd4')
        //     ->table('diagnostico_inspectoria.tb_diagnostico_serv_sala')
        //     ->where('diagnostico_id',$busqueda_sala->id_diagnostico_sala)
        //     ->get();
             $salas = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_sala')
            ->where('benabled', true) 
            ->get();
            // dd(gettype($salas), $salas);
            //return $salas;
            $tipo_tramites = DB::connection('bd4')
             ->table('diagnostico_inspectoria.tb_tipo_tramite')
             ->where('benabled', true)
             ->get();
               $busqueda_servicio = DB::connection('bd4')
    ->table('diagnostico_inspectoria.tb_diagnostico_serv_sala as dss')
    // Cambiamos a 'id_servicios' para que coincida con la tabla tb_servicios
    ->join('diagnostico_inspectoria.tb_servicios as s', 'dss.servicios_id', '=', 's.id_servicios')
    ->select('dss.*', 's.sdescripcion')
    ->where('dss.diagnostico_id', $request->id_sala)
    ->where('dss.benabled', true)
    ->get();
    //return $busqueda_sala;
            return view('modulos.diagnostico.vista-sala',compact('inspectoria','entidad_inspectoria','region_inspectoria','tipo_inpectoria','busqueda_sala','busqueda_servicio','salas','tipo_tramites'));
    }
    public function index(){
        $nro_unidad_sustantiva = Auth::user()->unidad_sust_scodreg;

        $inspectoria = DB::connection('bd4')
            ->table('public.unidad_sustantiva')
            ->where('scodreg', $nro_unidad_sustantiva) // Buscamos por ID de inspectoría
            ->first();
        $entidad_inspectoria = DB::connection('bd4')
            ->table('public.entidad')
            ->where('nentidad', $inspectoria->nentidad)
            ->first();
        $region_inspectoria = DB::connection('bd4')
            ->table('public.region')
            ->where('id', $entidad_inspectoria->nregion)
            ->first();
        // return $inspectoria;
        $tipo_inpectoria = DB::connection('bd4')
            ->table('public.tipo_unidad_sustantiva')
            ->where('id', $inspectoria->tipo_unid_sust_id)
            ->first();
        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();
          $id_diagnostico = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->latest('dfecha_creacion')
            ->value('id_diagnostico');
// 1. Obtenemos los IDs de las salas relacionadas con el diagnóstico
$tipo_salas = DB::connection('bd4')
    ->table('diagnostico_inspectoria.tb_diagnostico_sala as ds')
   
    ->where('ds.benabled', true)
    ->where('ds.diagnostico_id', $id_diagnostico)
    ->pluck('sala_id');
   // return $tipo_salas;
        $salas = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_sala')
            ->where('benabled', true) 
            ->whereNotIn('id_sala', $tipo_salas)
            ->get();
            // dd(gettype($salas), $salas);
           //return $salas;
             $tipo_tramites = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipo_tramite')
            ->where('benabled', true)
            ->get();

            
        return view('modulos.asambleams.sala', compact('inspectoria', 'tipo_inpectoria', 'entidad_inspectoria', 'region_inspectoria', 'tipologia','salas','tipo_tramites'));

    }
    public function index2($id){
        if (!$id) {
        return "El ID no fue recibido"; // Esto confirmará si el problema es la ruta
    }
        $nro_unidad_sustantiva = Auth::user()->unidad_sust_scodreg;

        $inspectoria = DB::connection('bd4')
            ->table('public.unidad_sustantiva')
            ->where('scodreg', $nro_unidad_sustantiva) // Buscamos por ID de inspectoría
            ->first();
        $entidad_inspectoria = DB::connection('bd4')
            ->table('public.entidad')
            ->where('nentidad', $inspectoria->nentidad)
            ->first();
        $region_inspectoria = DB::connection('bd4')
            ->table('public.region')
            ->where('id', $entidad_inspectoria->nregion)
            ->first();
        // return $inspectoria;
        $tipo_inpectoria = DB::connection('bd4')
            ->table('public.tipo_unidad_sustantiva')
            ->where('id', $inspectoria->tipo_unid_sust_id)
            ->first();
        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();
      

        return view('modulos.asambleams.sala-2', compact('inspectoria', 'tipo_inpectoria', 'entidad_inspectoria', 'region_inspectoria', 'tipologia','id'));

    }
      public function index3($id)
{
    if (!$id) {
        return "El ID no fue recibido";
    }

    // 1. OBTENER EL DIAGNOSTICO_ID REAL ASOCIADO A LA SALA ($id)
    $sala = DB::connection('bd4')
        ->table('diagnostico_inspectoria.tb_diagnostico_sala')
        ->where('id_diagnostico_sala', $id)
        ->first();

    if (!$sala) {
        return "No se encontró la sala vinculada al diagnóstico.";
    }

    $diagnostico_id_real = $sala->diagnostico_id;

    // --- El resto de tus variables originales ---
    $nro_unidad_sustantiva = Auth::user()->unidad_sust_scodreg;
    $servic = DB::connection('bd4')->table('diagnostico_inspectoria.tb_servicios')->get();
    $inspectoria = DB::connection('bd4')->table('public.unidad_sustantiva')->where('scodreg', $nro_unidad_sustantiva)->first();
    $entidad_inspectoria = DB::connection('bd4')->table('public.entidad')->where('nentidad', $inspectoria->nentidad)->first();
    $region_inspectoria = DB::connection('bd4')->table('public.region')->where('id', $entidad_inspectoria->nregion)->first();
    $tipo_inpectoria = DB::connection('bd4')->table('public.tipo_unidad_sustantiva')->where('id', $inspectoria->tipo_unid_sust_id)->first();
    $cod_moviles = DB::connection('bd4')->table('tb_codigos_telefonicos')->where('btipo', false)->get();
    $tipologia = DB::connection('bd4')->table('diagnostico_inspectoria.tb_tipologia')->get();

    // 2. BUSCAR LOS SERVICIOS USANDO EL DIAGNOSTICO_ID REAL
    $servicios_guardados = DB::connection('bd4')
        ->table('diagnostico_inspectoria.tb_diagnostico_serv_sala as dss')
        ->join('diagnostico_inspectoria.tb_servicios as s', 'dss.servicios_id', '=', 's.id_servicios')
        ->select('dss.*', 's.sdescripcion')
        ->where('dss.diagnostico_id', $diagnostico_id_real) // AQUÍ ESTABA EL ERROR
        ->where('dss.benabled', true)
        ->get();

    return view('modulos.asambleams.sala-3', compact(
        'inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 
        'cod_moviles', 'tipologia', 'servic', 'servicios_guardados', 'id'
    ));
}
       public function index4($id){
        if (!$id) {
        return "El ID no fue recibido"; // Esto confirmará si el problema es la ruta
    }
        $nro_unidad_sustantiva = Auth::user()->unidad_sust_scodreg;

        $inspectoria = DB::connection('bd4')
            ->table('public.unidad_sustantiva')
            ->where('scodreg', $nro_unidad_sustantiva) // Buscamos por ID de inspectoría
            ->first();
        $entidad_inspectoria = DB::connection('bd4')
            ->table('public.entidad')
            ->where('nentidad', $inspectoria->nentidad)
            ->first();
        $region_inspectoria = DB::connection('bd4')
            ->table('public.region')
            ->where('id', $entidad_inspectoria->nregion)
            ->first();
        // return $inspectoria;
        $tipo_inpectoria = DB::connection('bd4')
            ->table('public.tipo_unidad_sustantiva')
            ->where('id', $inspectoria->tipo_unid_sust_id)
            ->first();
        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();
      

        return view('modulos.asambleams.sala-4', compact('inspectoria', 'tipo_inpectoria', 'entidad_inspectoria', 'region_inspectoria', 'tipologia','id'));

    }
    function store(Request $request){
        $request->validate([
    'id_sala'        => 'required|not_in:-1',
    'cantidad_trabajadores'  => 'required',
    'promedio_usuarios'      => 'required',
    'id_tipo_tramite'       => 'required|not_in:-1', // Asumiendo que cambiaste el nombre del segundo select
    'especifique'            => 'required',
], [
    'id_sala.required'        => 'El campo Sala es obligatorio.',
    'id_sala.not_in'          => 'Debe seleccionar una sala válida.',
    'cantidad_trabajadores.required'  => 'La cantidad de trabajadores activos es obligatoria.',
    'promedio_usuarios.required'      => 'El promedio diario de usuarios es obligatorio.',
    'id_tipo_tramite.required'       => 'El tipo de trámite o servicio es obligatorio.',
    'id_tipo_tramite.not_in'         => 'Debe seleccionar un tipo de trámite válido.',
    'especifique.required'            => 'El campo Especifique es obligatorio.',
]);
$id_diagnostico = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->latest('dfecha_creacion')
            ->value('id_diagnostico');
    $insert_sala = DB::connection('bd4')
        ->table('diagnostico_inspectoria.tb_diagnostico_sala')
        ->insertGetId([
            'diagnostico_id'=>$id_diagnostico,
            'sala_id' => $request->id_sala,
            'tipo_tramite_id' => $request->id_tipo_tramite,
            'nprom_dusuat' => $request->promedio_usuarios,
            'sespecifique' => $request->especifique,
            'ncant_trabact'=> $request->cantidad_trabajadores,
            'nusuario_creacion' => Auth::user()->unidad_sust_scodreg


        ], 'id_diagnostico_sala');
        if($insert_sala){
// Forma correcta:
// En lugar de action(), usa route():

return redirect()->route('sala.index2', ['id' => $insert_sala]);
   }
    }
    public function store2( Request $request ){
$request->validate([
    'personal_suficiente'      => 'required',
    'necesidad_contratacion'   => 'required',
    'necesidad_capacitacion'   => 'required',
    'areas_formacion'          => 'required',
    'sobrecarga_laboral'       => 'required',
    'ausencias_frecuentes'     => 'required',
], [
    'personal_suficiente.required'    => 'Seleccione una opción.',
    'necesidad_contratacion.required' => 'Seleccione una opción.',
    'necesidad_capacitacion.required' => 'Seleccione una opción.',
    'areas_formacion.required'        => 'Seleccione una opción.',
    'sobrecarga_laboral.required'     => 'Seleccione una opción.',
    'ausencias_frecuentes.required'   => 'Seleccione una opción.',
]);
$id_diagnostico = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->latest('dfecha_creacion')
            ->value('id_diagnostico');

            $update = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico_sala')
            ->where('id_diagnostico_sala', $request->id)
            ->update([
                    'bper_suf' => $request->personal_suficiente,
                    'bnec_cpers' => $request->necesidad_contratacion,
                    'bnec_cap' => $request->necesidad_capacitacion,
                    'bareas_req_form' => $request->areas_formacion,
                    'bsobre_carga' => $request->sobrecarga_laboral,
                    'bausencias_fper' => $request->ausencias_frecuentes,
                                ]);
            if($update){
                return redirect()->route('sala.index3', ['id'=>$request->id]);
            }
    }
    function store3(Request $request)
{
    $request->validate([
        'servicios'         => 'required|not_in:-1',
        'condicion'         => 'required|not_in:-1',
        'tiempo_servicio'   => 'required|not_in:-1',
        'tiempo_disposicion' => 'required|not_in:-1',
        'especifique'       => 'nullable|string|max:255',
    ], [
        'servicios.not_in'          => 'Debe seleccionar un tipo de servicio.',
        'condicion.not_in'          => 'Debe seleccionar una condición.',
        'tiempo_servicio.not_in'    => 'Debe seleccionar la regularidad de uso.',
        'tiempo_disposicion.not_in' => 'Debe seleccionar el tiempo de disposición.',
    ]);

    // Buscamos la fila en la tabla de sala para obtener el diagnostico_id correcto
    // Esto evita el error de violación de llave foránea al asegurar que 
    // usamos un ID existente en la tabla padre (tb_diagnostico).
    $salaActual = DB::connection('bd4')
        ->table('diagnostico_inspectoria.tb_diagnostico_sala')
        ->where('id_diagnostico_sala', $request->id1)
        ->first();

    if (!$salaActual) {
        return back()->withErrors(['error' => 'No se pudo encontrar la referencia del diagnóstico para esta sala.']);
    }

    $insert = DB::connection('bd4')
        ->table('diagnostico_inspectoria.tb_diagnostico_serv_sala')
        ->insert([
            'diagnostico_id'    => $salaActual->diagnostico_id, // Usamos el ID recuperado
            'servicios_id'      => $request->servicios,
            'benabled'          => true,
            'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
            'dfecha_creacion'   => now(),
            'ncond_serv'        => $request->condicion,
            'nregularidad_serv' => $request->tiempo_disposicion,
            'ntiempo_servi'     => $request->tiempo_servicio,
            'sespecifique'      => $request->especifique,
        ]);

    if ($insert) {
        return redirect()->route('sala.index3', ['id' => $request->id1])
            ->with('success', '¡Se ha registrado exitosamente!');
    }
}
    function store4(Request $request){
        $request->validate([
    'principal_necesidad'    => 'required|string|max:255',
    'recurso_urgente'        => 'required|string|max:255',
    'proceso_mejorar'        => 'required|string|max:255',
    'propuesta_optimizacion' => 'required|string|max:255',
], [
    'principal_necesidad.required'    => 'El campo es obligatorio.',
    'recurso_urgente.required'        => 'El campo es obligatorio.',
    'proceso_mejorar.required'        => 'El campo es obligatorio.',
    'propuesta_optimizacion.required' => 'El campo es obligatorio.',
]);
  $id_diagnostico = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->latest('dfecha_creacion')
            ->value('id_diagnostico');
$insert = DB::connection('bd4')
->table('diagnostico_inspectoria.tb_diagnostico_sala')
            ->where('id_diagnostico_sala', $request->id)

->update([
    'snecesidad_oficina' => $request->principal_necesidad,
    'srecurso' => $request->recurso_urgente,
    'sproceso_mejora' => $request->proceso_mejorar,
    'spropuesta_opt' => $request->propuesta_optimizacion,

]);
if($insert){
    return redirect()->route('vista-inicio')->with('success', 'Registro culminado correctamente.');
}
    }
      public function destroy($id, $id_diagnostico)
{
    // Lógica para eliminar o desactivar (benabled = false)
    DB::connection('bd4')
        ->table('diagnostico_inspectoria.tb_diagnostico_serv_sala')
        ->where('id_diag_serv_sala', $id)
        ->update(['benabled' => false]);

  
    return redirect()->route('sala.index3',['id'=>$id_diagnostico])
                ->with('success', 'Registro eliminado correctamente.');
} 
}
