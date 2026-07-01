<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

use App\Models\Minpptrassi\ConstituyenteObrera\Delegado;
use App\Models\Minpptrassi\ConstituyenteObrera\EntidadMotor;
use App\Models\Minpptrassi\ConstituyenteObrera\MunicipioMotor;
use App\Models\Minpptrassi\ConstituyenteObrera\Propuestas;
use App\Models\Minpptrassi\Public\Estado;
use App\Models\Minpptrassi\Public\Municipio;
use App\Models\Minpptrassi\Public\Parroquia;
use App\Models\Minpptrassi\Rncpt\Motor;
use App\Models\Saime;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsambleamsController extends Controller
{
    function inspectoria()
    {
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
        return compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria');
    }
    public function index()
    {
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
        $cod_moviles = DB::connection('bd4')->table('tb_codigos_telefonicos')->where('btipo', false)->get();
        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();
        //return $tipo_inpectoria;
        return view('modulos.asambleams.index', compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 'cod_moviles', 'tipologia'));
    }

    public function index2()
    {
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
        $cod_moviles = DB::connection('bd4')->table('tb_codigos_telefonicos')->where('btipo', false)->get();
        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();
        //return $tipo_inpectoria;
        return view('modulos.asambleams.index-2', compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 'cod_moviles', 'tipologia'));
    }
    public function view()
    {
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
        $cod_moviles = DB::connection('bd4')->table('tb_codigos_telefonicos')->where('btipo', false)->get();

        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();


        return view('modulos.asambleams.vista', compact('inspectoria', 'tipo_inpectoria', 'entidad_inspectoria', 'region_inspectoria', 'cod_moviles', 'tipologia'));
    }
    public function create(Request $request)
    {
        // return $request;
        $request->validate(
            [
                //'snacionalidad' => 'required',
                //'ndocumento' => 'required',
                'primer_nombre' => 'required',
                'segundo_nombre' => 'required',
                'primer_apellido' => 'required',
                'segundo_apellido' => 'required',
                'ncodigo_telfmovil' => 'required',
                'nnumero_telfmovil' => 'required',
                'correo_electronico' => 'required|email',
                'confirmar_correo_electronico' => 'required|email|same:correo_electronico',
                'direccion' => 'required',
                'condicion' => 'required',
                'tipologia' => 'required',
                'especifique_tipologia' => 'nullable',
                'area_cubica' => 'required',
                'estado_area' => 'required',
                'especifique_area' => 'nullable',
                'patologia1' => 'required_without_all:patologia2,patologia3,patologia4,patologia5',
                'techo1' => 'required_without_all:techo2,techo3,techo4,techo5',
                'instalacion_electrica1' => 'required_without_all:instalacion_electrica2,instalacion_electrica3,instalacion_electrica4,instalacion_electrica5',
                'plantaElectrica' => 'required',
                // 'condicion_planta_electrica' => 'required_if:plantaElectrica,1',
                //'conficion_electrica' => 'nullable',
                'ventilacion' => 'required',
                'condicion_ventilacion' => 'nullable',
                'airesACondicionados' => 'required',
                'cantidad_aire' => 'required_if:airesACondiciónados,1',
                'tip_sistema' => 'required_if:airesACondiciónados,1',
                'especifique_tip_sistema' => 'required_if:tip_sistema,4',
                'cant_mantenimiento' => 'required_if:airesACondiciónados,1',
                'cant_inoperativos' => 'required_if:airesACondiciónados,1',
                'det_aus' => 'required',
                'sig_in' => 'required',
                'sal_op' => 'required',
                'ext' => 'required',
                'accesibilidad_universal' => 'required',
                'espacioFisico' => 'required',

                'resma_papel' => 'required_without:boligrafos,block,carpetas,contenedor_material_oficina',
            ],
            [
                'confirmar_correo_electronico.same' => 'El correo electrónico de confirmación debe coincidir con el correo principal.',
                'confirmar_correo_electronico.required' => 'La confirmación del correo es obligatoria.',
                'patologia1' => 'Debes seleccionar al menos una opción de patología.',
                'techo1' => 'Debes seleccionar al menos una opción de Estado de la Cubierta/Techo.',
                'instalacion_electrica1' => 'Debes seleccionar al menos una opción de Instalaciones Eléctricas.',
                'resma_papel' => 'Debes seleccionar al menos una opción de Material de Oficina.',
            ]
        );


        $agg_responsable = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_responsable')
            ->insertGetId([
                'ncedula' => $request->cedula,
                'sprimer_apellido' => $request->primer_nombre,
                'ssegundo_apellido' => $request->segundo_nombre,
                'sprimer_nombre' => $request->primer_apellido,
                'ssegundo_nombre' => $request->segundo_apellido,
                'ncodigo_telefono' => $request->ncodigo_telfmovil,
                'nnumero_telefono' => $request->nnumero_telfmovil,
                'semail' => $request->correo_electronico,
                'benabled' => 1,
                'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                'dfecha_creacion' => now()

            ], 'id_responsable');

        if ($agg_responsable) {
            $agg_diagnostico = DB::connection('bd4')
                ->table('diagnostico_inspectoria.tb_diagnostico')
                ->insertGetId([
                    'responsable_id' => $agg_responsable,
                    'unidad_sustant_id' => Auth::user()->unidad_sust_scodreg,
                    'sdireccion' => $request->direccion,
                    'ncondicion' => $request->condicion,
                    'tipologia_id' => $request->tipologia,
                    'stipologia_espec' => $request->especifique_tipologia,
                    'narea_estimada' => $request->area_cubica,
                    'estado_act_id' => $request->estado_area,
                    'sestado_act_especif' => $request->especifique_area,
                    'benabled' => 1,
                    'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                    'dfecha_creacion' => now(),
                    'bpat_fisuras' => $request->patologia1 ?? false,
                    'bpat_asentamientos' => $request->patologia2 ?? false,
                    'bpat_corrosion' => $request->patologia3 ?? false,
                    'bpat_ninguna' => $request->patologia4 ?? false,
                    'bpat_otros' => $request->patologia5 ?? false,
                    'spat_otros_esp' => $request->especificar_estructura_otro_input ?? null,
                    'bestado_filtrac' => $request->techo1 ?? false,
                    'bestado_imperea' => $request->techo2 ?? false,
                    'bestado_laminas' => $request->techo3 ?? false,
                    'bestado_limpieza' => $request->techo4 ?? false,
                    'bestado_buen_est' => $request->techo5 ?? false,
                    'bestado_otros' => $request->techo6 ?? false,
                    'sestado_otros_esp' => $request->sestado_otros_esp ?? null,
                    'bestado_tab_princ' => $request->instalacion_electrica1 ?? false,
                    'bestado_tab_funcio' => $request->instalacion_electrica2 ?? false,
                    'bestado_tab_defic' => $request->instalacion_electrica3 ?? false,
                    'bestado_tab_critico' => $request->instalacion_electrica4 ?? false,
                    'bestado_tab_buen' => $request->instalacion_electrica5 ?? false,
                    'bestado_tab_otros' => $request->instalacion_electrica6 ?? false,
                    'sestado_tab_otros_esp' => $request->sestado_tab_otros_esp ?? null,
                    'bplanta_propia_emerg' => $request->plantaElectrica,
                    'ncondicion_planta_eletemer' => $request->conficion_electrica ?? null,
                    'btiene_ventilacion' => $request->ventilacion ?? false,
                    'ncondicion_ventil' => $request->condicion_ventilacion ?? null,
                    'baire_acond' => $request->airesACondicionados ?? false,
                    'ncant_aire_acond' => $request->cantidad_aire ?? null,
                    'ntipo_sist_clima' => $request->tip_sistema ?? null,
                    'stipo_sist_climat_esp' => $request->especifique_tip_sistema ?? null,
                    'ncant_requie_mant' => $request->cant_mantenimiento ?? null,
                    'ncant_equip_inop_clm' => $request->cant_inoperativos ?? null,
                    'nextintores_vig' => $request->det_aus ?? null,
                    'ndetec_humo' => $request->sig_in ?? null,
                    'nsenaliz_segur' => $request->sig_in ?? null,
                    'nsalidas_emerg_acces' => $request->sal_op ?? null,
                    'naccesibilidad_univrsal' => $request->accesibilidad_universal ?? null,
                    'bespacio_fisico' => $request->espacioFisico ?? null,
                    'ncondicon_esp_fisico' => $request->condicion_espacio_fisico ?? null,


                ], 'id_diagnostico');

            return $this->index2();
        }
    }
    public function store(Request $request)
    {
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
        $cod_moviles = DB::connection('bd4')->table('tb_codigos_telefonicos')->where('btipo', false)->get();
        $tipologia = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_tipologia')->get();

        if ($request->isMethod('get')) {
            return view('modulos.asambleams.index', [
                'inspectoria'        => $inspectoria,
                'tipo_inpectoria'    => $tipo_inpectoria,
                'entidad_inspectoria' => $entidad_inspectoria,
                'region_inspectoria' => $region_inspectoria,
                'cod_moviles' => $cod_moviles,
                'tipologia' => $tipologia
            ]);
        }
        // Validación con manejo de errores JSON
        $request->validate([
            'ndocumento' => 'required|numeric|digits_between:6,9',
            'snacionalidad' => 'required|in:V,E'
        ], [
            'ndocumento.required' => 'El nro de documento es obligatorio y debe tener entre 6 y 9 dígitos.',
            'ndocumento.numeric' => 'El nro de documento debe ser un valor númerico.',
            'ndocumento.digits_between' => 'El nro de documento debe tener entre 6 y 9 digitos.',
            'snacionalidad.required' => 'El tipo de documento es obligatorio y debe ser V o E.',
            'snacionalidad.in' => 'El tipo de documento debe ser V o E.',
        ]);
        $data = $this->inspectoria();
        $nro_unidad_sustantiva = Auth::user()->unidad_sust_scodreg;


        $cedula = $request->ndocumento;
        $nacionalidad = $request->snacionalidad;
        $persona = DB::connection('sigefirrhh')->table('personal')
            ->join('trabajador', 'trabajador.id_personal', '=', 'personal.id_personal')
            ->where('personal.nacionalidad', $nacionalidad)
            ->where('personal.cedula', $cedula)
            ->where('trabajador.estatus', 'A')
            ->select('personal.*')
            ->first();
        if ($persona) {
            return view('modulos.asambleams.index', [
                'persona'            => $persona,
                'inspectoria'        => $inspectoria,
                'tipo_inpectoria'    => $tipo_inpectoria,
                'entidad_inspectoria' => $entidad_inspectoria,
                'region_inspectoria' => $region_inspectoria,
                'cod_moviles' => $cod_moviles,
                'tipologia' => $tipologia
            ]);
        } else {

            return back()->withInput()->with('error', 'Persona no encontrada en SIGEFIRRHH.')->with('nacionalidad', $nacionalidad)->with('cedula', $cedula);
        }
        //return $persona;
    }
}
