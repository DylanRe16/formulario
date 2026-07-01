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
use Illuminate\Support\Facades\Validator;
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
        $estatus =  DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', $nro_unidad_sustantiva) // Buscamos por ID de inspectoría
            ->get() ?? null;
//return $estatus;
        if ($estatus->first() ==null || $estatus->first()->benabled == true){
        //return $tipo_inpectoria;
        return view('modulos.asambleams.index', compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 'cod_moviles', 'tipologia'));
        }else{
            return redirect()->route('index-inicio');
            
        }
    }

    public function index2()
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
        //return $servicios_guardados;
        return view('modulos.asambleams.index-2', compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 'cod_moviles', 'tipologia', 'servic', 'servicios_guardados'));
    }
    public function index3()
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
        return view('modulos.asambleams.index-3', compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 'cod_moviles', 'tipologia'));
    }
    public function index4()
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
        return view('modulos.asambleams.index-4', compact('inspectoria', 'tipo_inpectoria', 'region_inspectoria', 'entidad_inspectoria', 'cod_moviles', 'tipologia'));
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
    ->join('diagnostico_inspectoria.tb_sala as s', 'ds.sala_id', '=', 's.id_sala')
    ->select(
        'ds.id_diagnostico_sala', // Ajusta este nombre al ID real de tu tabla tb_diagnostico_sala
        's.*'                    // Trae toda la info de la tabla tb_sala
    )
    ->where('ds.benabled', true)
    ->where('s.benabled', true)
    ->where('ds.diagnostico_id', $id_diagnostico)
    ->get();
            //return $tipo_salas;
        return view('modulos.asambleams.vista', compact('inspectoria', 'tipo_inpectoria', 'entidad_inspectoria', 'region_inspectoria', 'tipologia','tipo_salas'));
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
                'cantidad_aire' => 'required_if:airesACondicionados,1',
                'tip_sistema' => 'required_if:airesACondicionados,1',
                'especifique_tip_sistema' => 'required_if:tip_sistema,4',
                'cant_mantenimiento' => 'required_if:airesACondicionados,1',
                'cant_inoperativos' => 'required_if:airesACondicionados,1',
                'det_aus' => 'required',
                'sig_in' => 'required',
                'sal_op' => 'required',
                'ext' => 'required',
                'accesibilidad_universal' => 'required',
                'espacioFisico' => 'required',

                // 'resma_papel' => 'required_without:boligrafos,block,carpetas,contenedor_material_oficina',
            ],
            [
                // Datos Personales
                'snacionalidad.required'       => 'El tipo de documento es obligatorio.',
                'ndocumento.required'         => 'El número de documento es obligatorio.',
                'primer_nombre.required'        => 'El primer nombre es obligatorio.',
                'segundo_nombre.required'       => 'El segundo nombre es obligatorio.',
                'primer_apellido.required'      => 'El primer apellido es obligatorio.',
                'segundo_apellido.required'     => 'El segundo apellido es obligatorio.',
                'ncodigo_telfmovil.required'    => 'El código telefónico es obligatorio.',
                'nnumero_telfmovil.required'    => 'El número de teléfono es obligatorio.',
                'correo_electronico.required'   => 'El correo electrónico es obligatorio.',
                'correo_electronico.email'      => 'El correo debe ser una dirección válida.',
                'confirmar_correo_electronico.required' => 'La confirmación del correo es obligatoria.',
                'confirmar_correo_electronico.same'     => 'El correo de confirmación no coincide.',
                'direccion.required'            => 'La dirección es obligatoria.',

                // Información del Área
                'condicion.required'            => 'La condición del área es obligatoria.',
                'tipologia.required'            => 'La tipología es obligatoria.',
                'especifique_tipologia.required_if' => 'La especificación de la tipología es obligatoria.',
                'area_cubica.required'          => 'El área estimada es obligatoria.',
                'estado_area.required'          => 'El estado del área es obligatorio.',
                'especifique_area.required_if'  => 'La especificación del estado del área es obligatoria.',

                // Checkboxes (Selección)
                'patologia1.required_without_all'            => 'Seleccionar al menos una patología es obligatorio.',
                'techo1.required_without_all'                => 'Seleccionar el estado del techo es obligatorio.',
                'instalacion_electrica1.required_without_all' => 'Seleccionar una instalación eléctrica es obligatorio.',
                'resma_papel.required_without'               => 'Seleccionar un material de oficina es obligatorio.',

                // Planta y Ventilación
                'plantaElectrica.required' => 'Indicar si posee planta eléctrica es obligatorio.',
                'ventilacion.required'     => 'Indicar el tipo de ventilación es obligatorio.',

                // Aires Acondicionados
                'airesACondicionados.required' => 'Indicar si hay aires acondicionados es obligatorio.',
                'cantidad_aire.required_if'      => 'La cantidad de aires es obligatoria.',
                'tip_sistema.required_if'        => 'El tipo de sistema es obligatorio.',
                'especifique_tip_sistema.required_if' => 'Especificar el tipo de sistema es obligatorio.',
                'cant_mantenimiento.required_if' => 'La cantidad de equipos con mantenimiento es obligatoria.',
                'cant_inoperativos.required_if'  => 'La cantidad de equipos inoperativos es obligatoria.',

                // Seguridad y Otros
                'det_aus.required'         => 'El campo de detectores de humo es obligatorio.',
                'sig_in.required'          => 'El campo de señalización es obligatorio.',
                'sal_op.required'          => 'El campo de salidas operativas es obligatorio.',
                'ext.required'             => 'El campo de extintores es obligatorio.',
                'accesibilidad_universal.required' => 'El campo de accesibilidad es obligatorio.',
                'espacioFisico.required'   => 'El campo de espacio físico es obligatorio.',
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
                    'ncond_esp_fisi' => $request->condicion_espacio_fisico ?? null,


                ], 'id_diagnostico');

            //return $this->index2();
            return redirect()->action([AsambleamsController::class, 'index2']);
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
    function store2(Request $request)
    {
        $request->validate([
            // 'not_in:-1' asegura que el usuario haya seleccionado algo distinto al valor por defecto
            'servicios'         => 'required|not_in:-1',
            'condicion'         => 'required|not_in:-1',
            'tiempo_servicio'   => 'required|not_in:-1',
            'tiempo_disposicion' => 'required|not_in:-1',

            // 'especifique' es opcional, por eso usamos 'nullable'
            'especifique'       => 'nullable|string|max:255',
        ], [
            'servicios.not_in'          => 'Debe seleccionar un tipo de servicio.',
            'condicion.not_in'          => 'Debe seleccionar una condición.',
            'tiempo_servicio.not_in'    => 'Debe seleccionar la regularidad de uso.',
            'tiempo_disposicion.not_in' => 'Debe seleccionar el tiempo de disposición.',
        ]);
        $id_diagnostico = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->latest('dfecha_creacion')
            ->value('id_diagnostico');
        //return $id_diagnostico;
        $insert = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico_serv')
            ->insert([
                'diagnostico_id' => $id_diagnostico,
                'servicios_id' => $request->servicios,
                'benabled' => true,
                'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                'dfecha_creacion' => now(),
                'ncond_serv' => $request->condicion,
                'nregularidad_serv' => $request->tiempodisposicion,
                'ntiempo_servi' => $request->tiempo_servicio,
                'sespecifique' => $request->especifique,
            ]);
        if ($insert) {
            // Esto llama al controlador y al método index2
            return redirect()->action([AsambleamsController::class, 'index2'])
                ->with('success', '¡Se ha registrado exitosamente!');
        }
    }
    function view2(){
        return redirect()->action([AsambleamsController::class, 'index3']);
    }
 public function store3(Request $request)
{
    // Validación con mensajes personalizados para cada campo
    $request->validate([
        'espacio_suficiente'      => 'required',
        'areas_comunes_estado'    => 'required',
        'agua_potable'            => 'required',
        'sanitarios_higiene'      => 'required',
        'sanitarios_operativos'   => 'required',
        'estado_hacimiento'            => 'required|not_in:-1',
    ], [
        'espacio_suficiente.required'      => 'El campo de espacio físico es obligatorio.',
        'areas_comunes_estado.required'    => 'Debe indicar el estado de las áreas comunes.',
        'agua_potable.required'            => 'Debe indicar si existe disponibilidad de agua.',
        'sanitarios_higiene.required'      => 'El estado de higiene de los sanitarios es obligatorio.',
        'sanitarios_operativos.required'   => 'Debe indicar si los sanitarios están operativos.',
        'estado_hacimiento.required'            => 'El nivel de hacinamiento es obligatorio.',
        'estado_hacimiento.not_in'              => 'Por favor, seleccione un nivel de hacinamiento válido.',
    ]);

    try {
        // Ejecutar el update

        $afectados = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodre)
            ->update([
                'bespacio_sufic'     => $request->espacio_suficiente,
                'sespacio_sufic'     => $request->porque_suficiente,
                'bareas_com'         => $request->estado_hacimiento,
                'bdisponib_aguap'    => $request->agua_potable,
                'nsanitarios_cond'   => $request->sanitarios_higiene,
                'bsanitarios_oper'   => $request->sanitarios_operativos,
                'ncondic_sanit_oper' => $request->estado_sanitarios_operativos,
                'ncant_sanit_oper'   => $request->cuantos_sanitarios
            ]);

        return redirect()->action([AsambleamsController::class, 'index4'])
            ->with('success', '¡Se ha registrado exitosamente!');

    } catch (\Exception $e) {
        \Log::error("Error al actualizar diagnóstico: " . $e->getMessage());
        return redirect()->back()
            ->withInput()
            ->with('error', 'Ocurrió un error al guardar los datos. Intente nuevamente.');
    }
}
    function store4(Request $request)
    {


        $request->validate([
'mobiliario'    => 'required',
    'buen_mobiliario' => 'required_if:mobiliario,1', // Nombre corregido para evitar conflicto
    'internet'      => 'required|boolean',
    'condicion_internet'   => 'required_if:internet,1',
    'impresoras'    => 'required|boolean',
    'cuanta_impresora'     => 'required_if:impresoras,1',
    'condicion_impresora'  => 'required_if:impresoras,1',
    'escaneres'     => 'required|boolean',
    'cuantos_escaneres'    => 'required_if:escaneres,1',
    'telefonos'     => 'required|boolean',
    'cuantos_telefonos'    => 'required_if:telefonos,1',
    'computacion'   => 'required|boolean',
    'condicion_computacion'=> 'required_if:computacion,1',
    'cuantos_computacion'  => 'required_if:computacion,1',

            'material_oficina1' => 'required_without_all:material_oficina2,material_oficina3,material_oficina4,material_oficina5',
            'cantidad_oficina1' => 'required_if:material_oficina1,1',
            'cantidad_oficina2' => 'required_if:material_oficina2,2',
            'cantidad_oficina3' => 'required_if:material_oficina3,3',
            'cantidad_oficina4' => 'required_if:material_oficina4,4',
            'material_oficina_json' => 'required_if:material_oficina5,17',
            'equipamiento_oficina1' => 'required_without_all:equipamiento_oficina2,equipamiento_oficina3,equipamiento_oficina4,equipamiento_oficina5,equipamiento_oficina6',
            'cantidad_equipamiento_oficina1' => 'required_if:equipamiento_oficina1,5',
            'cantidad_equipamiento_oficina2' => 'required_if:equipamiento_oficina2,6',
            'cantidad_equipamiento_oficina3' => 'required_if:equipamiento_oficina3,7',
            'cantidad_equipamiento_oficina4' => 'required_if:equipamiento_oficina4,8',
            'cantidad_equipamiento_oficina5' => 'required_if:equipamiento_oficina5,9',
            'equipamiento_oficina_json' => 'required_if:equipamiento_oficina6,18',
            'electrodomestico1' => 'required_without_all:electrodomestico2,electrodomestico3',
            'cantidad_electrodomestico1' => 'required_if:electrodomestico1,10',
            'cantidad_electrodomestico2' => 'required_if:electrodomestico2,11',
            'electrodomestico_json' => 'required_if:electrodomestico3,19',
            'equipo_tecnologico1' => 'required_without_all:equipo_tecnologico2,equipo_tecnologico3,equipo_tecnologico4,equipo_tecnologico5,equipo_tecnologico6',
            'cantidad_equipo_tecnologico1' => 'required_if:equipo_tecnologico1,12',
            'cantidad_equipo_tecnologico2' => 'required_if:equipo_tecnologico2,13',
            'cantidad_equipo_tecnologico3' => 'required_if:equipo_tecnologico3,14',
            'cantidad_equipo_tecnologico4' => 'required_if:equipo_tecnologico4,15',
            'cantidad_equipo_tecnologico5' => 'required_if:equipo_tecnologico5,16',
            // 'cantidad_equipo_tecnologico6' => 'required_if:equipo_tecnologico6,20',
            'equipos_json' => 'required_if:equipo_tecnologico6,20',

            // Validaciones de cantidad (solo obligatorias si su respectivo campo está presente)
        ], [


        'mobiliario.required'             => 'Debe indicar si el mobiliario es suficiente.',
    'buen_mobiliario.required_if'   => 'Debe indicar si el mobiliario está en buen estado.',
    'internet.required'               => 'Debe indicar si posee acceso a internet.',
    'condicion_internet.required_if'  => 'Debe seleccionar la condición del internet.',
    'impresoras.required'             => 'Debe indicar si posee impresoras.',
    'cuanta_impresora.required_if'    => 'Debe especificar cuántas impresoras tiene.',
    'condicion_impresora.required_if' => 'Debe seleccionar la condición de las impresoras.',
    'escaneres.required'              => 'Debe indicar si posee escáneres.',
    'cuantos_escaneres.required_if'   => 'Debe especificar cuántos escáneres tiene.',
    'telefonos.required'              => 'Debe indicar si posee teléfonos.',
    'cuantos_telefonos.required_if'   => 'Debe especificar cuántos teléfonos tiene.',
    'computacion.required'            => 'Debe indicar si cuenta con equipos de computación.',
    'condicion_computacion.required_if'=> 'Debe seleccionar la condición de los equipos.',
    'cuantos_computacion.required_if'  => 'Debe especificar cuántos equipos tiene.',
            // Mensaje personalizado
            'material_oficina1.required_without_all' => 'Seleccionar al menos un material de oficina es obligatorio.',
            'cantidad_oficina1.required_if' => 'La cantidad de resmas de papel es obligatoria.',
            'cantidad_oficina2.required_if' => 'La cantidad de bolígrafos es obligatoria.',
            'cantidad_oficina3.required_if' => 'La cantidad de block de notas es obligatoria.',
            'cantidad_oficina4.required_if' => 'La cantidad de carpetas es obligatoria.',
            'material_oficina_json.required_if' => 'Especificar el material de oficina es obligatorio.',
            'equipamiento_oficina1.required_without_all' => 'Seleccionar al menos un equipamiento de oficina es obligatorio.',
            'cantidad_equipamiento_oficina1.required_if' => 'La cantidad de equipamiento de oficina 1 es obligatoria.',
            'cantidad_equipamiento_oficina2.required_if' => 'La cantidad de equipamiento de oficina 2 es obligatoria.',
            'cantidad_equipamiento_oficina3.required_if' => 'La cantidad de equipamiento de oficina 3 es obligatoria.',
            'cantidad_equipamiento_oficina4.required_if' => 'La cantidad de equipamiento de oficina 4 es obligatoria.',
            'cantidad_equipamiento_oficina5.required_if' => 'La cantidad de equipamiento de oficina 5 es obligatoria.',
            'equipamiento_oficina_json.required_if' => 'Especificar el equipamiento de oficina es obligatorio.',
            'electrodomestico1.required_without_all' => 'Seleccionar al menos un electrodoméstico es obligatorio.',
            'cantidad_electrodomestico1.required_if' => 'La cantidad de electrodoméstico 1 es obligatoria.',
            'cantidad_electrodomestico2.required_if' => 'La cantidad de electrodoméstico 2 es obligatoria.',
            'electrodomestico_json.required_if' => 'Especificar el electrodoméstico es obligatorio.',
            'equipo_tecnologico1.required_without_all' => 'Seleccionar al menos un equipo tecnológico es obligatorio.',
            'cantidad_equipo_tecnologico1.required_if' => 'La cantidad de equipo tecnológico 1 es obligatoria.',
            'cantidad_equipo_tecnologico2.required_if' => 'La cantidad de equipo tecnológico 2 es obligatoria.',
            'cantidad_equipo_tecnologico3.required_if' => 'La cantidad de equipo tecnológico 3 es obligatoria.',
            'cantidad_equipo_tecnologico4.required_if' => 'La cantidad de equipo tecnológico 4 es obligatoria.',
            'cantidad_equipo_tecnologico5.required_if' => 'La cantidad de equipo tecnológico 5 es obligatoria.',
            // 'cantidad_equipo_tecnologico6.required_if' => 'La cantidad de equipo tecnológico 6 es obligatoria.',
            'equipos_json.required_if' => 'Especificar el equipo tecnológico es obligatorio.',
        ]);
        // return $request;
        $material_oficina1 = $request->material_oficina1;
        $material_oficina2 = $request->material_oficina2;
        $material_oficina3 = $request->material_oficina3;
        $material_oficina4 = $request->material_oficina4;
        $material_oficina5 = $request->material_oficina5;
        $cantidad_oficina1 = $request->cantidad_oficina1;
        $cantidad_oficina2 = $request->cantidad_oficina2;
        $cantidad_oficina3 = $request->cantidad_oficina3;
        $cantidad_oficina4 = $request->cantidad_oficina4;
        $cantidad_oficina5 = $request->cantidad_oficina5;
        $id_diagnostico = DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
            ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->latest('dfecha_creacion')
            ->value('id_diagnostico');

$update= DB::connection('bd4')
            ->table('diagnostico_inspectoria.tb_diagnostico')
 ->where('unidad_sustant_id', Auth::user()->unidad_sust_scodreg)
            ->update([
                'bmobiliario_suf'     => $request->mobiliario,
                'bbuen_estado'     => $request->buen_mobiliario,
                'ncuanto_buen_est'         => $request->buen_cuantos_mobiliario,
                'bacceso_internet'    => $request->internet,
                'ncondicion_acceso_int'   => $request->condicion_internet,
                'bimpresora_oper'   => $request->impresoras,
                'ncant_imp_ope' => $request->cuanta_impresora,
                'ncond_imp_ope' => $request->condicion_impresora,
                'bescaneres'   => $request->escaneres,
                'ncant_escaneres'   => $request->cuantos_escaneres,
                'btelf_inst_ext'   => $request->telefonos,
                'ncant_telf_inst_ext'   => $request->cuantos_telefonos,
                'bequipos_comp'   => $request->computacion,
                'ncondicion_equip_comp'   => $request->condicion_computacion,
                'ncuantos_equip_comp'   => $request->cuantos_computacion,
                'benabled' => false
                ]);
           //return Auth::user()->unidad_sust_scodreg;
                

//return $request;
        $materiales = compact('material_oficina1', 'material_oficina2', 'material_oficina3', 'material_oficina4', 'material_oficina5');
        $cantidad_materiales = compact('cantidad_oficina1', 'cantidad_oficina2', 'cantidad_oficina3', 'cantidad_oficina4', 'cantidad_oficina5');
        $cont = 1;
        foreach ($materiales as $material) {
            if ($material && $material != 17) { // Verificar que el material esté presente y no sea "Otros"
                DB::connection('bd4')
                    ->table('diagnostico_inspectoria.tb_diagnostico_requer')
                    ->insert([
                        'diagnostico_id' => $id_diagnostico,
                        'requerimientos_id' => $material,
                        'ncantidad' => $cantidad_materiales['cantidad_oficina' . $cont],
                        'benabled' => true,
                        'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                        'dfecha_creacion' => now(),
                    ]);
            }
            $cont++;
        }
        $materiales_json = json_decode($request->material_oficina_json);
        if ($material_oficina5 == 17 && $materiales_json) { // Verificar que "Otros" esté seleccionado y que haya datos en el campo JSON
            foreach ($materiales_json as $material_json) {
                DB::connection('bd4')
                    ->table('diagnostico_inspectoria.tb_diag_req_otros')
                    ->insert([
                        'diagnostico_id' => $id_diagnostico,
                        'req_otros_id' => 17, // ID para "Otros"
                        'sespecifique' => $material_json->desc, // Guardar la descripción del material de oficina
                        'ncantidad' => $material_json->cant, // Cantidad no aplicable para "Otros"
                        'benabled' => true,
                        'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                        'dfecha_creacion' => now(),
                    ]);
            }
        }
        /////// Equipamiento de oficina
        $equipamiento_oficina1 = $request->equipamiento_oficina1;
        $equipamiento_oficina2 = $request->equipamiento_oficina2;
        $equipamiento_oficina3 = $request->equipamiento_oficina3;
        $equipamiento_oficina4 = $request->equipamiento_oficina4;
        $equipamiento_oficina5 = $request->equipamiento_oficina5;
        $equipamiento_oficina6 = $request->equipamiento_oficina6;

        $cantidad_equipamiento1 = $request->cantidad_equipamiento_oficina1;
        $cantidad_equipamiento2 = $request->cantidad_equipamiento_oficina2;
        $cantidad_equipamiento3 = $request->cantidad_equipamiento_oficina3;
        $cantidad_equipamiento4 = $request->cantidad_equipamiento_oficina4;
        $cantidad_equipamiento5 = $request->cantidad_equipamiento_oficina5;



        $equipamiento_oficina = compact('equipamiento_oficina1', 'equipamiento_oficina2', 'equipamiento_oficina3', 'equipamiento_oficina4', 'equipamiento_oficina5', 'equipamiento_oficina6');
        $cantidad_equipamiento = compact('cantidad_equipamiento1', 'cantidad_equipamiento2', 'cantidad_equipamiento3', 'cantidad_equipamiento4', 'cantidad_equipamiento5');
        $cont = 1;

        foreach ($equipamiento_oficina as $equipamiento) {
            if ($equipamiento && $equipamiento != 18) { // Verificar que el equipamiento esté presente y no sea "Otros"
                DB::connection('bd4')
                    ->table('diagnostico_inspectoria.tb_diagnostico_requer')
                    ->insert([
                        'diagnostico_id' => $id_diagnostico,
                        'requerimientos_id' => $equipamiento,
                        'ncantidad' => $cantidad_equipamiento['cantidad_equipamiento' . $cont],
                        'benabled' => true,
                        'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                        'dfecha_creacion' => now(),
                    ]);
            }
            $cont++;
        }
        $equipamiento_json = json_decode($request->equipamiento_oficina_json);
        if ($equipamiento_oficina6 == 18 && $equipamiento_json) { // Verificar que "Otros" esté seleccionado y que haya datos en el campo JSON
            foreach ($equipamiento_json as $equipamiento_json_item) {
                DB::connection('bd4')
                    ->table('diagnostico_inspectoria.tb_diag_req_otros')
                    ->insert([
                        'diagnostico_id' => $id_diagnostico,
                        'req_otros_id' => 18, // ID para "Otros"
                        'sespecifique' => $equipamiento_json_item->desc, // Guardar la descripción del equipamiento de oficina
                        'ncantidad' => $equipamiento_json_item->cant, // Cantidad no aplicable para "Otros"
                        'benabled' => true,
                        'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                        'dfecha_creacion' => now(),
                    ]);
            }
        }
        $electrodomestico1 = $request->electrodomestico1;
        $electrodomestico2 = $request->electrodomestico2;
        $electrodomestico3 = $request->electrodomestico3;
        $cantidad_electrodomestico1 = $request->cantidad_electrodomestico1;
        $cantidad_electrodomestico2 = $request->cantidad_electrodomestico2;

        $electrodomesticos = compact('electrodomestico1', 'electrodomestico2', 'electrodomestico3');
        $cantidad_electrodomestico = compact('cantidad_electrodomestico1', 'cantidad_electrodomestico2');
        $cont = 1;

        foreach ($electrodomesticos as $electrodomestico) {
            if ($electrodomestico && $electrodomestico != 19) { // Verificar que el electrodoméstico esté presente y no sea "Otros"
                DB::connection('bd4')
                    ->table('diagnostico_inspectoria.tb_diagnostico_requer')
                    ->insert([
                        'diagnostico_id' => $id_diagnostico,
                        'requerimientos_id' => $electrodomestico,
                        'ncantidad' => $cantidad_electrodomestico['cantidad_electrodomestico' . $cont],
                        'benabled' => true,
                        'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                        'dfecha_creacion' => now(),
                    ]);
            }
            $cont++;
        }
        $electrodomestico_json = json_decode($request->electrodomestico_json);
        if ($electrodomestico3 == 19 && $electrodomestico_json) { // Verificar que "Otros" esté seleccionado y que haya datos en el campo JSON
            foreach ($electrodomestico_json as $electrodomestico_json_item) {
                DB::connection('bd4')
                    ->table('diagnostico_inspectoria.tb_diag_req_otros')
                    ->insert([
                        'diagnostico_id' => $id_diagnostico,
                        'req_otros_id' => 19, // ID para "Otros"
                        'sespecifique' => $electrodomestico_json_item->desc, // Guardar la descripción del electrodoméstico
                        'ncantidad' => $electrodomestico_json_item->cant, // Cantidad no aplicable para "Otros"
                        'benabled' => true,
                        'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                        'dfecha_creacion' => now(),
                    ]);
            }
        }

        $equipamiento_tecnologico1 = $request->equipo_tecnologico1;
        $equipamiento_tecnologico2 = $request->equipo_tecnologico2;
        $equipamiento_tecnologico3 = $request->equipo_tecnologico3;
        $equipamiento_tecnologico4 = $request->equipo_tecnologico4;
        $equipamiento_tecnologico5 = $request->equipo_tecnologico5;
        $equipamiento_tecnologico6 = $request->equipo_tecnologico6;
        $cantidad_equipo_tecnologico1 = $request->cantidad_equipo_tecnologico1;
        $cantidad_equipo_tecnologico2 = $request->cantidad_equipo_tecnologico2;
        $cantidad_equipo_tecnologico3 = $request->cantidad_equipo_tecnologico3;
        $cantidad_equipo_tecnologico4 = $request->cantidad_equipo_tecnologico4;
        $cantidad_equipo_tecnologico5 = $request->cantidad_equipo_tecnologico5;

        $equipamiento_tecnologico = compact('equipamiento_tecnologico1', 'equipamiento_tecnologico2', 'equipamiento_tecnologico3', 'equipamiento_tecnologico4', 'equipamiento_tecnologico5', 'equipamiento_tecnologico6');
        $cantidad_equipamiento = compact('cantidad_equipo_tecnologico1', 'cantidad_equipo_tecnologico2', 'cantidad_equipo_tecnologico3', 'cantidad_equipo_tecnologico4', 'cantidad_equipo_tecnologico5');
        $cont = 1;
        foreach ($equipamiento_tecnologico as $equipamiento) {
            if ($equipamiento && $equipamiento != 20) { // Verificar que el equipo tecnológico esté presente y no sea "Otros"
                DB::connection('bd4')
                    ->table('diagnostico_inspectoria.tb_diagnostico_requer')
                    ->insert([
                        'diagnostico_id' => $id_diagnostico,
                        'requerimientos_id' => $equipamiento,
                        'ncantidad' => $cantidad_equipamiento['cantidad_equipo_tecnologico' . $cont],
                        'benabled' => true,
                        'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                        'dfecha_creacion' => now(),
                    ]);
            }
            $cont++;
        }
        $equipos_json = json_decode($request->equipos_json);
        if ($equipamiento_tecnologico6 == 20 && $equipos_json) { // Verificar que "Otros" esté seleccionado y que haya datos en el campo JSON
            foreach ($equipos_json as $equipos_json_item) {
                DB::connection('bd4')
                    ->table('diagnostico_inspectoria.tb_diag_req_otros')
                    ->insert([
                        'diagnostico_id' => $id_diagnostico,
                        'req_otros_id' => 20, // ID para "Otros"
                        'sespecifique' => $equipos_json_item->desc, // Guardar la descripción del equipo tecnológico
                        'ncantidad' => $equipos_json_item->cant, // Cantidad no aplicable para "Otros"
                        'benabled' => true,
                        'nusuario_creacion' => Auth::user()->unidad_sust_scodreg,
                        'dfecha_creacion' => now(),
                    ]);
            }
        }

        return $this->view();
    }
}
