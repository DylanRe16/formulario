<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

use App\Models\Minpptrassi\ConstituyenteObrera\Delegado;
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
    public function index()
    {
        // return Auth::user()->personaRol->first()->estado->sdescripcion;
        $estado = Auth::user()->personaRol->first()->estado->sdescripcion ?? "Sin estado asignado";
        
        $municipioMotores = MunicipioMotor::where('nusuario_creacion', Auth::user()->cedula)
            ->get();
        // return $municipioMotores;
        return view('modulos.asambleams.index', compact('municipioMotores', 'estado'));
    }

    public function create()
    {
        $estado = Auth::user()->personaRol->first()->estado->nentidad;   

        if($estado){
            $estados = Estado::where('nenabled', 1)
            ->where('nentidad', $estado)
            ->get();
        } else {
            $estados = Estado::where('nenabled', 1)
            ->get();
        }
        
        $municipios = Municipio::where('nenabled', 1)->get();
        $parroquias = Parroquia::where('nenabled', 1)->get();
        $motores = Motor::where('nenabled', 1)->get();  //27 19
        $motores = Motor::where('nenabled', 1)
            ->whereNotIn('id', [27, 19])
            ->get();

        return view('modulos.asambleams.create', compact('estados', 'municipios', 'parroquias', 'motores'));
    }


    public function store(Request $request)
    {
        // return $request;
        try {

            $request->validate([
                'id_munipio' => 'Municipio',
                'id_estado' => 'required',
                'ndocumento' => 'required',
                'motor' => 'required',
                'primer_nombre' => 'required',
                'primer_apellido' => 'required',
                // 'segundo_nombre' => 'required',
                // 'segundo_apellido' => 'required',
                'srespuesta1' => 'required',
                'srespuesta2' => 'required',
                'srespuesta3' => 'required',
                'sexo' => 'required',
            ], [], [
                'id_estado' => 'Estado',
                'id_munipio' => 'Municipio',
                'ndocumento' => 'Nro. de Documento',
                'motor' => 'Motor',
                'primer_nombre' => 'Primer Nombre',
                'primer_apellido' => 'Primer Apellido',
                'segundo_nombre' => 'Segundo Nombre',
                'segundo_apellido' => 'Segundo Apellido',
                'srespuesta1' => 'Respuesta 1',
                'srespuesta2' => 'Respuesta 2',
                'srespuesta3' => 'Respuesta 3',
                'sexo' => 'Sexo',
            ]);

            $personas = json_decode($request->personas, true);

            if (count($personas) < 3) {
                return redirect()->route('asambleams.create')->with('error', 'Se deben registrar 3 delegados');
            }


            $municipioMotor = new MunicipioMotor();
            $municipioMotor->nmunicipio = $request->id_municipio;
            $municipioMotor->id_motor = $request->motor;
            $municipioMotor->nusuario_creacion = Auth::user()->cedula;
            $municipioMotor->dfecha_creacion = now();
            $municipioMotor->save();

            // $delegado = new Delegado();
            // $delegado->ndocumento = $request->ndocumento;
            // $delegado->sprimer_nombre = $request->primer_nombre;
            // $delegado->sprimer_apellido = $request->primer_apellido;
            // $delegado->ssegundo_nombre = $request->ssegundo_nombre;
            // $delegado->ssegundo_apellido = $request->segundo_apellido;
            // $delegado->dfecha_nacimiento = $request->fechanac;
            // $delegado->ssexo = $request->sexo;
            // $delegado->nusuario_creacion = Auth::user()->cedula;
            // $delegado->dfecha_creacion = now();
            // $delegado->save();

            // 🔎 Decodificar las personas


            foreach ($personas as $p) {
                $delegado = new Delegado();
                $delegado->ndocumento = $p['documento'];
                $delegado->sprimer_nombre = $p['primer_nombre'];
                $delegado->ssegundo_nombre = $p['segundo_nombre'];
                $delegado->sprimer_apellido = $p['primer_apellido'];
                $delegado->ssegundo_apellido = $p['segundo_apellido'];
                $delegado->ssexo = $p['sexo'];
                $delegado->id_municipio_motor = $municipioMotor->id_municipio_motor;
                $delegado->nusuario_creacion = Auth::user()->cedula;
                $delegado->dfecha_creacion = now();
                $delegado->save();
            }


            $propuestas = new Propuestas();
            $propuestas->srespuesta1 = $request->srespuesta1;
            $propuestas->srespuesta2 = $request->srespuesta2;
            $propuestas->srespuesta3 = $request->srespuesta3;
            $propuestas->id_municipio_motor = $municipioMotor->id_municipio_motor;
            $propuestas->nusuario_creacion = Auth::user()->cedula;
            $propuestas->dfecha_creacion = now();
            $propuestas->save();

            return redirect()->route('inicio')->with('success', 'Datos guardados con éxito.');
        } catch (Exception $e) {
            return redirect()->route('asambleams.create')->with('error', 'Error: ' . $e->getMessage());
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
