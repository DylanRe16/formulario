@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'R.L')


@section('content')
    <main class="container d-flex justify-content-center align-items-stretch flex-column p-4">
        @include('layouts.alertas')
        <div class="row">
            <div class="col-md-12 d-flex justify-content-between">
                <div class="link-secondary">
                    <h4 class="font-weight-bold">Registro del Ciudadano</h4>
                </div>
                <div class="requerido fs-6 fw-normal">Campos obligatorios (*)</div>
            </div>
        </div>

          <div class="card card-primary ">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Datos Básicos</h3>

                <div class="card-tools">
                    <!-- This will cause the card to maximize when clicked -->
                    <!--  <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>-->
                    <!-- This will cause the card to collapse when clicked -->
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                            class="fas fa-minus"></i></button>
                    <!-- This will cause the card to be removed when clicked -->
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>-->
                </div>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
               <div class="row g-3 p-1 justify-content-center">
            <!-- Tipo y Nro. de documento -->
            <div class="col-md-4">
              <label class="form-label link-secondary">Tipo y nro. de documento <span class="text-danger">*</span></label>
              <div class="input-group">
                <select class="form-select" name="tipo_documento" style="max-width: 80px;" required>
                  <option value="V">V</option>
                  <option value="E">E</option>
                  <option value="P">P</option>
                  <option value="J">J</option>
                </select>
                <input type="text" class="form-control" name="documento_identidad" placeholder="Ej: 12345678" required>
              </div>
            </div>

            <div class="col-md-1 justify-content-center">
                <button class="btn btn-primary mt-4" type="button">Buscar</button>
            </div>
            </div>
               <div class="row g-3 p-1 justify-content-center">
<div class="col-md-8">
            <hr>
            </div></div>
                 <div class="row g-3 p-2">
        
        <!-- C.I. (Más pequeño) -->
        <!-- <div class="col-md-2">
            <label class="form-label link-secondary">C.I.</label>
            <input type="text" class="form-control" name="ci" placeholder="00.000.000">
        </div> -->

        <!-- Nombre(s) -->
        <div class="col-md-6">
            <label class="form-label link-secondary">Nombre(s)</label>
            <input type="text" class="form-control" name="nombres" placeholder="" disabled>
        </div>

        <!-- Apellido(s) -->
        <div class="col-md-6">
            <label class="form-label link-secondary">Apellido(s)</label>
            <input type="text" class="form-control" name="apellidos" placeholder="" disabled>
        </div>

        <!-- Sexo (Lista de selección) -->
        <div class="col-md-2">
            <label class="form-label link-secondary">Sexo</label>
            <select class="form-select" name="sexo" disabled>
                <option value="" selected disabled>Seleccione...</option>
                <option value="femenino">Femenino</option>
                <option value="masculino">Masculino</option>
                <option value="otro">Otro</option>
            </select>
        </div>

        <!-- Fecha de nacimiento -->
        <div class="col-md-2">
            <label class="form-label link-secondary">Fecha de nacimiento</label>
            <input type="date" class="form-control" name="fecha_nacimiento" disabled>
        </div>

        <!-- Teléfonos -->
        <!-- Nro. teléfono personal -->
<div class="col-md-4">
    <label class="form-label link-secondary">Nro. teléfono personal</label>
    <div class="input-group">
        <select class="form-select" name="codigo_telefono_personal" style="max-width: 100px;">
            <option value="0412">0412</option>
            <option value="0414">0414</option>
            <option value="0424">0424</option>
            <option value="0416">0416</option>
            <option value="0426">0426</option>
        </select>
        <input type="tel" class="form-control" name="telefono_personal" placeholder="0000000">
    </div>
</div>

<!-- Nro. teléfono alternativo -->
<div class="col-md-4">
    <label class="form-label link-secondary">Nro. teléfono alternativo</label>
    <div class="input-group">
        <select class="form-select" name="codigo_telefono_alternativo" style="max-width: 100px;">
            <option value="0412">0412</option>
            <option value="0414">0414</option>
            <option value="0424">0424</option>
            <option value="0416">0416</option>
            <option value="0426">0426</option>
        </select>
        <input type="tel" class="form-control" name="telefono_alternativo" placeholder="0000000">
    </div>
</div>

        <!-- Correos -->
        <div class="col-md-6">
            <label class="form-label link-secondary">Correo electrónico</label>
            <input type="email" class="form-control" name="email" placeholder="ejemplo@correo.com">
        </div>

        <div class="col-md-6">
            <label class="form-label link-secondary">Confirmación correo electrónico</label>
            <input type="email" class="form-control" name="email_confirmation" placeholder="Ingrese...">
        </div>

       
    </div>
            </div>
            </div>

            <div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">Datos Académicos</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    
    <div class="card-body">
    <div class="row g-3 p-2">
        <!-- Nivel de educación alcanzado -->
        <div class="col-md-12">
            <label class="form-label link-secondary d-block mb-2">Nivel de educación alcanzado <span class="text-danger">*</span></label>
            
            <div class="d-flex justify-content-center flex-wrap gap-4">
                @foreach(['primaria' => 'Primaria', 'bachillerato' => 'Bachillerato', 'tecnico_medio' => 'Técnico medio', 'universitario' => 'Universitario', 'ninguno' => 'Ninguno'] as $valor => $etiqueta)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="nivel_educativo" id="edu_{{ $valor }}" value="{{ $valor }}">
                        <label class="form-check-label link-secondary" for="edu_{{ $valor }}">
                            {{ $etiqueta }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">Datos ubicación actual</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row g-3 p-2">
            <!-- Nombre del refugio -->
            <div class="col-md-12">
                <label class="form-label link-secondary">Nombre del refugio</label>
                <input type="text" class="form-control" name="nombre_refugio" placeholder="" disabled>
            </div>

            <!-- Estado, Municipio y Parroquia -->
            <div class="col-md-4">
                <label class="form-label link-secondary">Estado</label>
                <input type="text" class="form-control" name="estado" placeholder="Estado" disabled>
            </div>

            <div class="col-md-4">
                <label class="form-label link-secondary">Municipio</label>
                <input type="text" class="form-control" name="municipio" placeholder="Municipio" disabled>
            </div>

            <div class="col-md-4">
                <label class="form-label link-secondary">Parroquia</label>
                <input type="text" class="form-control" name="parroquia" placeholder="Parroquia" disabled>
            </div>

            <!-- Dirección -->
            <div class="col-md-8">
                <label class="form-label link-secondary">Dirección</label>
                <input type="text" class="form-control" name="direccion" placeholder="Dirección detallada" disabled>
            </div>

            <!-- Número de Habitación, Toldo o Espacio Asignado -->
            <div class="col-md-4">
                <label class="form-label link-secondary">Nro. de Habitación/Toldo/Espacio <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="nro_espacio" placeholder="Ej: A-102">
            </div>
        </div>
    </div>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">Datos Adicionales</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
            </button>
        </div>
    </div>
    
    <div class="card-body">
    <div class="row g-3 p-2">
        <!-- En Caso de Emergencia -->
        <div class="col-12">
            <h6 class="text-primary">En Caso de Emergencia</h6>
            <hr>
        </div>
        
        <!-- Contacto 1 -->
        <div class="col-md-5">
            <label class="form-label link-secondary">Nombre(s) y apellido(s)</label>
            <input type="text" class="form-control" name="emergencia_nombre" placeholder="Ingrese...">
        </div>
        <div class="col-md-3">
            <label class="form-label link-secondary">Nro. de teléfono</label>
               <div class="input-group">
        <select class="form-select" name="codigo_telefono_alternativo" style="max-width: 100px;">
            <option value="0412">0412</option>
            <option value="0414">0414</option>
            <option value="0424">0424</option>
            <option value="0416">0416</option>
            <option value="0426">0426</option>
        </select>
        <input type="tel" class="form-control" name="telefono_alternativo" placeholder="0000000">
    </div>
        </div>
        <div class="col-md-4">
            <label class="form-label link-secondary">Parentesco</label>
            <select name="emergencia_parentesco" id="emergencia_parentesco" class="form-select">
                <option value="" selected disabled>Seleccione...</option>
                <option value="padre">Padre</option>
                <option value="madre">Madre</option>
                <option value="hermano">Hermano(a)</option>
                <option value="primo">Primo(a)</option>
                <option value="otro">Otro</option>
            </select>
        </div>

        <!-- Contacto 2 -->
        <div class="col-md-5">
            <label class="form-label link-secondary">Nombre(s) y apellido(s)</label>
            <input type="text" class="form-control" name="emergencia_nombre2" placeholder="Ingrese...">
        </div>
        <div class="col-md-3">
            <label class="form-label link-secondary">Nro. de teléfono</label>
               <div class="input-group">
        <select class="form-select" name="codigo_telefono_alternativo" style="max-width: 100px;">
            <option value="0412">0412</option>
            <option value="0414">0414</option>
            <option value="0424">0424</option>
            <option value="0416">0416</option>
            <option value="0426">0426</option>
        </select>
        <input type="tel" class="form-control" name="telefono_alternativo" placeholder="0000000">
    </div>
        </div>
        <div class="col-md-4">
            <label class="form-label link-secondary">Parentesco</label>
 <select name="emergencia_parentesco" id="emergencia_parentesco" class="form-select">
                <option value="" selected disabled>Seleccione...</option>
                <option value="padre">Padre</option>
                <option value="madre">Madre</option>
                <option value="hermano">Hermano(a)</option>
                <option value="primo">Primo(a)</option>
                <option value="otro">Otro</option>
            </select>
        </div>

        <hr class="my-3">

        <!-- Preguntas de Radio Buttons (Sí/No) -->
        <div class="col-md-6">
            <label class="form-label link-secondary d-block">¿Es usted la principal fuente de ingresos?</label>
            <div class="d-flex gap-4 mt-2">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="fuente_ingresos" id="ingresos_si" value="si">
                    <label class="form-check-label" for="ingresos_si">Sí</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="fuente_ingresos" id="ingresos_no" value="no">
                    <label class="form-check-label" for="ingresos_no">No</label>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label link-secondary d-block">¿Tiene menores o adultos mayores a su cuidado?</label>
            <div class="d-flex gap-4 mt-2">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="personas_cuidado" id="cuidado_si" value="si">
                    <label class="form-check-label" for="cuidado_si">Sí</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="personas_cuidado" id="cuidado_no" value="no">
                    <label class="form-check-label" for="cuidado_no">No</label>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label link-secondary">Número de personas a su cargo en el refugio</label>
            <input type="number" class="form-control" name="cantidad_cargos" min="0">
        </div>

        <div class="col-md-6">
            <label class="form-label link-secondary d-block">Si se abren ofertas de empleo, ¿Necesitaría apoyo de guardería / cuidado comunitario en el refugio?</label>
            <div class="d-flex gap-4 mt-2">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="apoyo_guarderia" id="guarderia_si" value="si">
                    <label class="form-check-label" for="guarderia_si">Sí</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="apoyo_guarderia" id="guarderia_no" value="no">
                    <label class="form-check-label" for="guarderia_no">No</label>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title font-weight-bold">Datos Laborales</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
        </div>
    </div>
    
    <div class="card-body">
        <div class="row g-3 p-2">
            <!-- Entidad y Cargo -->
            <div class="col-md-12">
                <label class="form-label link-secondary">Nombre última entidad de trabajo</label>
                <input type="text" class="form-control" name="ultima_entidad">
            </div>
            <div class="col-md-6">
                <label class="form-label link-secondary">Cargo desempeñado</label>
                <input type="text" class="form-control" name="ultimo_cargo">
            </div>

            <!-- Motivo de egreso (Radio) -->
            <div class="col-md-6">
                <label class="form-label link-secondary d-block">Motivo de egreso</label>
                <div class="d-flex gap-4 mt-2">
                    <div class="form-check"><input class="form-check-input" type="radio" name="motivo_egreso" id="egreso_renuncia" value="renuncia"><label class="form-check-label" for="egreso_renuncia">Renuncia</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="motivo_egreso" id="egreso_despido" value="despido"><label class="form-check-label" for="egreso_despido">Despido</label></div>
                </div>
            </div>

            <!-- Sector (Este se mantiene como select por la cantidad de opciones) -->
    <div class="col-md-12">
    <label class="form-label link-secondary font-weight-bold">Sector donde desempeñó su último trabajo</label>
    
    <div class="mt-2">
        @php
            $sectores = [
                'primario' => ['nombre' => 'Sector Primario', 'desc' => 'Obtiene recursos directamente de la naturaleza. Incluye agricultura, ganadería, pesca, caza, silvicultura y minería.'],
                'secundario' => ['nombre' => 'Sector Secundario', 'desc' => 'Transforma las materias primas del sector primario en productos terminados o bienes de consumo. Abarca la industria, construcción, artesanía y energía.'],
                'terciario' => ['nombre' => 'Sector Terciario', 'desc' => 'No produce bienes materiales, sino que ofrece servicios a la población y a otras empresas. Incluye comercio, transporte, turismo, educación, salud y finanzas.'],
                'cuaternario' => ['nombre' => 'Sector Cuaternario', 'desc' => 'Basado en el conocimiento, la investigación y la tecnología. Incluye el desarrollo de software, investigación científica, tecnologías de la información y consultoría.'],
                'quinario' => ['nombre' => 'Sector Quinario', 'desc' => 'Relacionado con la toma de decisiones y servicios sin fines de lucro. Incluye al gobierno, cultura, educación superior y organizaciones no gubernamentales.']
            ];
        @endphp

        @foreach($sectores as $valor => $info)
        <div class="form-check mb-3">
            <input class="form-check-input" type="radio" name="sector_trabajo" id="sector_{{ $valor }}" value="{{ $valor }}">
            <label class="form-check-label link-secondary" for="sector_{{ $valor }}">
                <span class="font-weight-bold link-secondary">{{ $info['nombre'] }}:</span> {{ $info['desc'] }}
            </label>
        </div>
        @endforeach
    </div>
</div>

            <!-- Pre-sismo e Independiente (Radio) -->
            <div class="col-md-12">
                <label class="form-label link-secondary">Último oficio antes del sismo</label>
                <input type="text" class="form-control" name="oficio_antes">
            </div>
            <!-- <hr> -->
            <div class="col-md-6">
                <label class="form-label link-secondary d-block">¿Trabajaba por su cuenta (Independiente / Comerciante)?</label>
                <div class="d-flex gap-4 mt-2">
                    <div class="form-check"><input class="form-check-input" type="radio" name="trabajo_independiente" id="ind_si" value="si"><label class="form-check-label" for="ind_si">Sí</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="trabajo_independiente" id="ind_no" value="no"><label class="form-check-label" for="ind_no">No</label></div>
                </div>
            </div>

            <!-- Herramientas -->
            <div class="col-md-6">
    <label class="form-label link-secondary d-block">¿Perdió sus herramientas de trabajo, equipos o mercancía?</label>
    
    <div class="d-flex flex-wrap gap-3 mt-2">
        <div class="form-check">
            <input class="form-check-input toggle-trigger" data-target="info_herramientas" type="radio" name="perdio_herramientas" id="herramientas_no" value="no_usaba">
            <label class="form-check-label link-secondary" for="herramientas_no">NO USABA</label>
        </div>
        <div class="form-check">
            <input class="form-check-input toggle-trigger" data-target="info_herramientas" type="radio" name="perdio_herramientas" id="herramientas_total" value="si_total">
            <label class="form-check-label link-secondary" for="herramientas_total">SI, TOTALMENTE</label>
        </div>
        <div class="form-check">
            <input class="form-check-input toggle-trigger" data-target="info_herramientas" type="radio" name="perdio_herramientas" id="herramientas_parcial" value="si_parcial">
            <label class="form-check-label link-secondary" for="herramientas_parcial">SI, PARCIALMENTE</label>
        </div>
    </div>
</div>

<!-- Campo oculto que se mostrará -->
<div class="col-md-6 d-none" id="info_herramientas">
    <label class="form-label link-secondary">¿Qué herramientas o materiales específicos le hacían falta para reactivarse?</label>
    <input type="text" class="form-control" name="herramientas_faltantes" placeholder="Especifique...">
</div>
<div class="col-md-12">
    <label class="form-label link-secondary font-weight-bold">¿Cuál es su área de mayor experiencia? (Marque máximo 2 opciones)</label>
    <div class="row g-2 justify-content-center">
        @foreach([
            'CONSTRUCCIÓN' => 'CONSTRUCCIÓN / OFICIOS: (Albañilería, carpintería, electricidad, plomería, pintura)',
            'LOGÍSTICA' => 'LOGÍSTICA/MANTENIMIENTO: (Limpieza, cocina comunitaria, carga/descarga, almacén)',
            'COMERCIO' => 'COMERCIO/VENTAS: (Atención al cliente, cajero, conductor, despacho)',
            'ADMINISTRACIÓN' => 'ADMINISTRACIÓN/OFICINA: (Secretariado, contabilidad, archivo, computación)',
            'TEXTIL' => 'TEXTIL/MANUFACTURA: (Costura, confección, manualidades)',
            'EDUCACIÓN' => 'EDUCACIÓN/CUIDADO: (Maestro, recreador, cuidado de niños o abuelos)',
            'SIN_EXPERIENCIA' => 'SIN EXPERIENCIA PREVIA / Busco mi primer empleo.'
        ] as $valor => $texto)
            <div class="col-md-8">
                <div class="form-check">
                    <input class="form-check-input link-secondary" type="checkbox" name="experiencia[]" id="exp_{{ $valor }}" value="{{ $valor }}">
                    <label class="form-check-label link-secondary" for="exp_{{ $valor }}">{{ $texto }}</label>
                </div>
            </div>
        @endforeach
    </div>
</div>
            <!-- Disponibilidad y Capacitación (Radios) -->
            <div class="col-md-12">
                <label class="form-label link-secondary d-block">¿Tiene disonibilidad para integrarse a los equipos de trabajo dentro o en las adyacencias del refugio (en áreas como limpieza, cocina, logística o remoción de escombros) a través de la modalidad de incentivos o apoyo económico?</label>
                <div class="d-flex flex-wrap gap-3 mt-2 {{--justify-content-center--}}">
                    <div class="form-check"><input class="form-check-input" type="radio" name="disponibilidad" id="disp_inm" value="inmediato"><label class="form-check-label" for="disp_inm">Sí, con disponibilidad inmediata</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="disponibilidad" id="disp_medio" value="medio_tiempo"><label class="form-check-label" for="disp_medio">Sí, pero con únicamente bajo la modalidad de medio tiempo (jornada parcial)</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="disponibilidad" id="disp_no" value="no"><label class="form-check-label" for="disp_no">No, no tengo disponibilidad por el momento</label></div>
                </div>
            </div>

            <div class="col-md-8">
                <label class="form-label link-secondary d-block">¿Estaría dispuesto/a a participar en un programa de formación intensiva (con una duración de 2 a 4 semanas) orientado al desarrollo de nuevas competencias laborales?</label>
                <div class="d-flex gap-4 mt-2">
                    <div class="form-check"><input class="form-check-input toggle-trigger" data-target="area_capacitacion" type="radio" name="interes_capacitacion" id="cap_si" value="si"><label class="form-check-label" for="cap_si">Sí</label></div>
                    <div class="form-check"><input class="form-check-input toggle-trigger" data-target="area_capacitacion" type="radio" name="interes_capacitacion" id="cap_no" value="no"><label class="form-check-label" for="cap_no">No</label></div>
                </div>
            </div>
            <div class="col-md-4 d-none" id="area_capacitacion">
                <label class="form-label link-secondary">¿En qué área?</label>
                <input type="text" class="form-control" name="area_capacitacion">
            </div>

            <!-- Estado Psicológico (Radio) -->
            <div class="col-md-12">
                <label class="form-label link-secondary d-block">Debido al impacto de lo sucedido, ¿Considera que todavía no se siente listo/a emocionalmente para volver a trabajar?</label>
                <div class="d-flex flex-wrap gap-3 mt-2">
                    <div class="form-check"><input class="form-check-input toggle-trigger" data-target="otro_psicologico" type="radio" name="estado_psicologico" id="psic_si" value="si"><label class="form-check-label" for="psic_si">Sí, todavía necesito tiempo para recuperarme.</label></div>
                    <div class="form-check"><input class="form-check-input toggle-trigger" data-target="otro_psicologico" type="radio" name="estado_psicologico" id="psic_no" value="no"><label class="form-check-label" for="psic_no">No, ya me siento listo/a para trabajar.</label></div>
                    <div class="form-check"><input class="form-check-input toggle-trigger" data-target="otro_psicologico" type="radio" name="estado_psicologico" id="psic_otro" value="otro"><label class="form-check-label" for="psic_otro">Otro / Prefiero no responder</label></div>
                </div>
            </div>
            <!-- <div class="col-md-12 d-none" id="otro_psicologico">
                <label class="form-label link-secondary">Especifique</label>
                <input type="text" class="form-control" name="estado_psicologico_otro">
            </div> -->
        </div>
    </div>
</div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    
    // 1. LÓGICA PARA MOSTRAR/OCULTAR CAMPOS (data-target)
    document.addEventListener('change', (e) => {
        // Buscamos elementos que tengan la clase 'toggle-trigger'
        if (e.target.classList.contains('toggle-trigger')) {
            const targetId = e.target.getAttribute('data-target');
            const container = document.getElementById(targetId);
            
            if (!container) return;

            // Definimos qué valores disparan la aparición (puedes ajustar según tus necesidades)
            const valoresAparicion = ['si_total', 'si_parcial', 'si', 'otro'];
            
            if (valoresAparicion.includes(e.target.value)) {
                container.classList.remove('d-none');
            } else {
                container.classList.add('d-none');
                // Limpiamos el input interno al ocultarlo
                const input = container.querySelector('input');
                if (input) input.value = "";
            }
        }
    });

    // 2. LÓGICA PARA LIMITAR A MÁXIMO 2 CHECKBOXES EN EXPERIENCIA
    const expCheckboxes = document.querySelectorAll('input[name="experiencia[]"]');
    
    expCheckboxes.forEach(chk => {
        chk.addEventListener('change', () => {
            const marcados = document.querySelectorAll('input[name="experiencia[]"]:checked');
            if (marcados.length > 2) {
                chk.checked = false;
                alert('Solo puede seleccionar máximo 2 áreas de experiencia.');
            }
        });
    });
});
</script>
@endsection
@section('footer')
    @include('layouts.footer')
@endsection
