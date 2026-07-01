<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistroRequest;
use App\Models\Persona;
use App\Models\PreguntaSeg;
use App\Models\Saime;
use App\Models\Siglas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ServicioController extends Controller
{
    public function index2()
    {
        $nro_unidad_sustantiva = Auth::user()->unidad_sust_scodreg;
        $id_diagnostico = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->latest('dfecha_creacion')
            ->value('id_diagnostico');
        $servicios = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_servicios')
            ->get();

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
        $cod_moviles = DB::connection('bd4')->table('tb_codigos_telefonicos')->where('btipo', false)->get();
        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();
        $servicios_guardados = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico_serv')
            ->where('diagnostico_id', $id_diagnostico)
            ->get() ?? collect();
        //return $tipo_inpectoria;
        return view('modulos.asambleams.index-2', compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 'cod_moviles', 'tipologia', 'servicios', 'servicios_guardados'));
    }
  public function edit($id)
{ 
     $nro_unidad_sustantiva = Auth::user()->unidad_sust_scodreg;
        $id_diagnostico = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->latest('dfecha_creacion')
            ->value('id_diagnostico');
        $servic = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_servicios')
            ->get();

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
        $cod_moviles = DB::connection('bd4')->table('tb_codigos_telefonicos')->where('btipo', false)->get();
        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();
        $servicios_guardados = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico_serv')
            ->where('diagnostico_id', $id_diagnostico)
            ->where('benabled', true)
            ->get() ?? collect();
            
    $servicio = DB::connection('bd4')->table('diagnostico_inspectoria.tb_diagnostico_serv')->where('id_diagnostico_serv', $id)->first();
    // Aquí retornarías una vista de edición con el servicio
    //dd($servicios_guardados->first());
           return view('modulos.asambleams.index-2', compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 'cod_moviles', 'tipologia', 'servic', 'servicio', 'servicios_guardados'));

}

public function destroy($id)
{
    // Lógica para eliminar o desactivar (benabled = false)
    DB::connection('bd4')
        ->table('diagnostico_inspectoria.tb_diagnostico_serv')
        ->where('id_diagnostico_serv', $id)
        ->update(['benabled' => false]);

  
    return redirect()->action([AsambleamsController::class, 'index2'])
                ->with('success', 'Registro eliminado correctamente.');
}
}
