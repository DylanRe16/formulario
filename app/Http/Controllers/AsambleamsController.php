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

class AsambleamsController extends Controller{

    public function index(){
        $estado = Auth::user()->personaRol->first()->estado->sdescripcion ?? "Sin estado asignado";

        $entidadMotores = EntidadMotor::where('nusuario_creacion', Auth::user()->cedula)
            ->get();
        // return $municipioMotores;
        return view('modulos.asambleams.index', compact('entidadMotores', 'estado'));
    }

    public function create(){
        $estados = Estado::where('nenabled', 1)
            ->where('nentidad', Auth::user()->personaRol->first()->estado->nentidad)
            ->get();
        $municipios = Municipio::where('nenabled', 1)->get();
        $parroquias = Parroquia::where('nenabled', 1)->get();
        // $motores = Motor::where('nenabled', 1)
        // ->get();  //27 19
        $motores = Motor::where('nenabled', 1)
            ->whereNotIn('id', [27, 19])
            ->orderBy('sdescripcion', 'asc')
            ->get();

        return view('modulos.asambleams.create', compact('estados', 'municipios', 'parroquias', 'motores'));
    }


    public function store(Request $request){
        DB::beginTransaction();
    
        try {
            // Validación con manejo de errores JSON
            $validated = $request->validate([
                'id_estado' => 'required',
                'motor' => 'required',
                'srespuesta1' => 'required',
                'srespuesta2' => 'required',
                'srespuesta3' => 'required',
            ], [], [
                'id_estado' => 'Estado',
                'motor' => 'Motor',
                'srespuesta1' => 'Primer Punto',
                'srespuesta2' => 'Segundo Punto',
                'srespuesta3' => 'Tercer Punto',
            ]);
    
            $personas = json_decode($request->personas, true);
    
            // Validar que personas sea un array válido
            // if (empty($personas) || !is_array($personas)) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Debe registrar al menos un delegado.',
            //         'errors' => ['personas' => ['Debe registrar al menos un delegado.']]
            //     ], 422);
            // }
    
            if($request->motor == 37 && $request->id_estado == 70000){
                if (count($personas) > 22) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Solo puedes cargar máximo 22 delegados para este estado y motor seleccionado.',
                        'errors' => ['personas' => ['Solo puedes cargar máximo 22 delegados para este estado y motor seleccionado.']]
                    ], 422);
                }
            } else if (count($personas) < 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Se deben registrar 3 delegados.',
                    'errors' => ['personas' => ['Se deben registrar 3 delegados.']]
                ], 422); 
            } else if (count($personas) > 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo se puede registrar un máximo de 3 delegados.',
                    'errors' => ['personas' => ['Solo se puede registrar un máximo de 3 delegados.']]
                ], 422); 
            }
    
            // Validar que no exista un EntidadMotor con el mismo Estado y Motor
            $existe = EntidadMotor::where('nentidad', $request->id_estado)
                ->where('id_motor', $request->motor)
                ->exists();
    
            if ($existe) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ya existe un registro para este Estado con el mismo Motor.',
                    'errors' => ['motor' => ['Ya existe un registro para este Estado con el mismo Motor.']]
                ], 422);
            }
    
            // Validar que los delegados registrados no estén en la base de datos
            $documentos = collect($personas)->pluck('documento');
            $existen = Delegado::whereIn('ndocumento', $documentos)->pluck('ndocumento');
    
            if ($existen->isNotEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'El/Los siguientes delegados ya están registrados: ' . $existen->join(', '),
                    'errors' => ['personas' => ['El/Los siguientes delegados ya están registrados: ' . $existen->join(', ')]]
                ], 422);
            }
    
            // Crear EntidadMotor
            $entidadMotor = EntidadMotor::create([
                'nentidad' => $request->id_estado,
                'id_motor' => $request->motor,
                'nusuario_creacion' => Auth::user()->cedula,
                'dfecha_creacion' => now(),
            ]);
    
            // Crear Delegados
            foreach ($personas as $p) {
                $entidadMotor->delegados()->create([
                    'ndocumento' => $p['documento'],
                    'sprimer_nombre' => $p['primer_nombre'],
                    'ssegundo_nombre' => $p['segundo_nombre'],
                    'sprimer_apellido' => $p['primer_apellido'],
                    'ssegundo_apellido' => $p['segundo_apellido'],
                    'ssexo' => $p['sexo'],
                    'dfecha_nacimiento' => $p['fechanac'] ? $p['fechanac'] : null,
                    'nusuario_creacion' => Auth::user()->cedula,
                    'dfecha_creacion' => now(),
                ]);
            }
    
            // Crear Propuesta
            $entidadMotor->propuesta()->create([
                'srespuesta1' => $request->srespuesta1,
                'srespuesta2' => $request->srespuesta2,
                'srespuesta3' => $request->srespuesta3,
                'nusuario_creacion' => Auth::user()->cedula,
                'dfecha_creacion' => now(),
            ]);
    
            DB::commit();
    
            return response()->json([
                'success'  => true,
                'message'  => 'Datos guardados con éxito.',
                'redirect' => route('inicio')
            ], 201);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
            
        } catch (Exception $e) {
            DB::rollBack();
    
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }


    public function getVocero(Request $request)
    {
        try {
            // Validar los datos de entrada
            $request->validate([
                // 'snacionalidad' => 'required|in:V,E,P',
                'ndocumento' => 'required|numeric|digits_between:6,9',
            ], [], [
                // 'snacionalidad' => 'Tipo de Documento',
                'ndocumento' => 'Nro. de Documento',
            ]);

            $persona = Saime::where('numcedula', $request->ndocumento)
                // ->where('snacionalidad', $request->snacionalidad)
                ->first();

            if ($persona) {
                return response()->json([
                    'success' => true,
                    'persona' => $persona
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Persona no encontrada'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

        public function report()
    {
        // 1. PRIMER REPORTE: Agrupado por Ubicación, Motor y Fecha
        $datos_ubicacion = DB::connection('bd4')
            ->table('constituyente_obrera.tb_propuestas as p')
            ->select(
                'e.sdescripcion as estado',
                'mun.sdescripcion as municipio',
                'mo.sdescripcion as motor',
                DB::raw('DATE(p.dfecha_creacion) as fecha'),
                DB::raw('COUNT(p.id_propuestas) as cantidad_propuestas')
            )
            ->join('constituyente_obrera.tb_municipio_motor as mm', 'p.id_municipio_motor', '=', 'mm.id_municipio_motor')
            ->join('public.municipio as mun', 'mun.nmunicipio', '=', 'mm.nmunicipio')
            ->join('public.entidad as e', 'e.nentidad', '=', 'mun.nentidad')
            ->join('rncpt.motor as mo', 'mo.id', '=', 'mm.id_motor')
            ->groupBy(
                'e.sdescripcion', 
                'mun.sdescripcion', 
                'mo.sdescripcion', 
                DB::raw('DATE(p.dfecha_creacion)')
            )
            ->orderBy('e.sdescripcion')
            ->orderBy('mun.sdescripcion')
            ->orderBy('mo.sdescripcion')
            ->orderBy('fecha')
            ->get();
            
        // 2. SEGUNDO REPORTE: Agrupado solo por Motor (excluyendo IDs 19 y 27)
        $datos_motor = DB::connection('bd4')
            ->table('constituyente_obrera.tb_propuestas as p')
            ->select(
                'mo.sdescripcion AS motor',
                DB::raw('COUNT(p.id_propuestas) AS cantidad_propuestas')
            )
            ->join('constituyente_obrera.tb_municipio_motor as mm', 'p.id_municipio_motor', '=', 'mm.id_municipio_motor')
            ->join('rncpt.motor as mo', function ($join) {
                $join->on('mm.id_motor', '=', 'mo.id')
                    ->where('mo.nenabled', '1');
            })
            ->whereNotIn('mm.id_motor', [19, 27])
            ->groupBy('mo.sdescripcion')
            ->orderBy('mo.sdescripcion')
            ->get();


        // Se pasan ambas colecciones a la vista
        return view('modulos.asambleams.reporte', compact('datos_ubicacion', 'datos_motor')); 
    }
}
