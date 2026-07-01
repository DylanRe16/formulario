@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'Inventario de Expedientes')

@section('content')

<main class="container d-flex justify-content-center align-items-stretch flex-column p-4">
    {{-- Mensajes de Error --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('layouts.alertas')

    {{-- ELIMINA O COMENTA ESTAS DOS LÍNEAS --}}
{{-- @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif --}}
{{-- @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif --}}

    <form method="post" action="{{ route('expediente.store') }}" id="form-ams">
        @csrf
            <div id="alert-container" class="mb-3" style="display:none;">
                <div class="alert" role="alert"></div>
            </div>

            <div class="row">
                <div class="col-md-12 d-flex justify-content-between">
                    <div class="link-secondary">
                        <h4 class="font-weight-bold">Inventario de Expedientes</h4>
                    </div>
                    <div class="requerido fs-6 fw-normal">Campos obligatorios (*)</div>
                </div>
            </div>

            <div class="card card-primary">

                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Datos de expediente</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row fs-6 d-flex align-items-end mb-4">

                        <div class="col-md-4 mb-4">
                            <div class="link-secondary mb-2">Sala</div>
                            <select name="ssala" id="ssala" class="form-select w-100" required>
                                <option value="">Seleccione...</option>
                                @foreach($salas as $s)
                                    <option value="{{ $s->id_sala }}" data-codigo="{{ $s->id_sala }}">
                                        {{ $s->sdescripcion }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ssala') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="link-secondary mb-2">Nro. expediente <span class="text-danger">*</span></div>
                            <div class="d-flex align-items-center flex-wrap" id="expediente-container">
                                <input type="text" class="form-control text-center exp-part px-1" name="codigoInspectoria" id="codigoInspectoria" maxlength="3" value="{{ $codigoInspectoria }}" readonly style="width: 50px; background-color: #e9ecef;">
                                <span class="px-1 font-weight-bold">-</span>
                                <input type="text" class="form-control text-center exp-part px-1" name="año" id="año" maxlength="4" placeholder="2025" style="width: 60px;">
                                <span class="px-1 font-weight-bold">-</span>
                                <input type="text" class="form-control text-center exp-part px-1" name="sala" id="sala" maxlength="2" readonly placeholder="01" style="width: 40px;">
                                <span class="px-1 font-weight-bold">-</span>
                                <input type="text" class="form-control text-center exp-part px-1" maxlength="5" name="n_numero" id="n_numero" placeholder="00031" style="width: 70px;">
                            </div>
                            <input type="hidden" name="nro_expediente" id="nro_expediente">
                        </div>

                        <div class="col-md-4 mb-4">
                            <div class="link-secondary mb-2">Fecha de ingreso</div>
                            <input type="date" class="form-control" name="fecha_ingreso" id="fecha_ingreso" required>
                            @error('fecha_ingreso') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3 mb-4">
                            <div class="link-secondary mb-2">¿Tiene tercero interesado?</div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tiene_tercero" id="tercero_si" value="si">
                                    <label class="form-check-label" for="tercero_si">Sí</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tiene_tercero" id="tercero_no" value="no" checked>
                                    <label class="form-check-label" for="tercero_no">No</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 mb-4">
                            <div class="link-secondary mb-2">Estatus</div>
                            <select name="estatus" id="estatus" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($estatus as $e)
                                    <option value="{{ $e->id_estatus }}">{{ $e->sdescripcion }}</option>
                                @endforeach
                            </select>
                            @error('estatus') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3 mb-4">
                            <div class="link-secondary mb-2">Motivo <span class="text-danger">*</span></div>
                            <select name="id_motivos" id="id_motivos" class="form-select" required>
                                <option value="">Seleccione...</option>
                                @foreach($motivos as $m)
                                    <option value="{{ $m->id_motivos }}">{{ $m->sdescripcion }}</option>
                                @endforeach
                            </select>
                            @error('id_motivos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3 mb-4">
    <div class="link-secondary mb-2">Fecha últ. actuación</div>
    <input type="date" class="form-control @error('fecha_ult_activacion') is-invalid @enderror" name="fecha_ult_activacion" required>
    @error('fecha_ult_activacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-4 mb-4">
    <div class="link-secondary mb-2">Cantidad de trabajadores</div>
    <input type="number" class="form-control @error('cantidad_trabajadores') is-invalid @enderror" name="cantidad_trabajadores" required min="0">
    @error('cantidad_trabajadores') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-4 mb-4">
    <div class="link-secondary mb-2">Piezas</div>
    <input type="number" class="form-control @error('piezas') is-invalid @enderror" name="piezas" required min="0">
    @error('piezas') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="col-md-4 mb-4">
    <div class="link-secondary mb-2">Nro de folios</div>
    <input type="number" class="form-control @error('nro_folios') is-invalid @enderror" name="nro_folios" required min="0">
    @error('nro_folios') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

                        <div class="col-md-12 mb-4">
                            <div class="link-secondary mb-2">Observación(es)</div>
                            <textarea class="form-control" name="observaciones" id="observaciones" rows="3" placeholder="Ingrese..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Datos del solicitante</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row align-items-end mb-4">
                        <div class="col-md-3">
                            <label class="form-label text-secondary font-weight-bold">Tipo de documento <span class="text-danger">*</span></label>
                            <select name="snacionalidad_solicitante" id="snacionalidad_solicitante_val" class="form-control">
                                <option value="">Seleccione...</option>
                                <option value="V" {{ request('nacionalidad') == 'V' ? 'selected' : '' }}>Venezolano</option>
                                <option value="E" {{ request('nacionalidad') == 'E' ? 'selected' : '' }}>Extranjero</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-secondary font-weight-bold">Nro. de documento <span class="text-danger">*</span></label>
                            <input class="form-control" id="ndocumento_solicitante_val" maxlength="11" onkeypress="return numbers(event);" placeholder="Ej: 12345678" value="{{ request('documento') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" 
                                onclick="buscarPersona('snacionalidad_solicitante_val', 'ndocumento_solicitante_val', 'nombre_solicitante')">
                                Buscar
                            </button>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label text-secondary font-weight-bold">Nombre(s) y apellido(s)</label>
                            {{-- Se agregó un estilo para asegurar que el texto sea legible y compacto --}}
                            <input type="text" class="form-control" name="nombre_solicitante" id="nombre_solicitante" readonly placeholder="Resultado de búsqueda..." value="{{ $nombreEncontrado ?? '' }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="link-secondary mb-2">¿Tiene abogado?</div>
                            <div class="d-flex align-items-center" style="height: 38px;">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tiene_abogado_solicitante" id="abogado_solicitante_si" value="si">
                                    <label class="form-check-label" for="abogado_solicitante_si">Sí</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tiene_abogado_solicitante" id="abogado_solicitante_no" value="no" checked>
                                    <label class="form-check-label" for="abogado_solicitante_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="contenedor-abogado-solicitante" class="d-none">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">Datos del abogado solicitante</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row align-items-end mb-4">
                            <div class="col-md-3">
                                <div class="link-secondary mb-2">Tipo de documento <span class="text-danger">*</span></div>
                                <select name="snacionalidad_abogado_sol" id="snacionalidad_abogado_sol" class="form-control">
                                    <option value="">Seleccione...</option>
                                    <option value="V">Venezolano</option>
                                    <option value="E">Extranjero</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="link-secondary mb-2">Nro. de documento <span class="text-danger">*</span></div>
                                <input class="form-control" name="ndocumento_abogado_sol" id="ndocumento_abogado_sol" maxlength="11" onkeypress="return numbers(event);" placeholder="Ej: 12345678">
                            </div>
                           <div class="col-md-2">
                                <button type="button" class="btn btn-primary" 
                                        onclick="buscarPersona('snacionalidad_abogado_sol', 'ndocumento_abogado_sol', 'nombre_abogado_sol')">
                                    Buscar
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="link-secondary mb-2">Nombre(s) y apellido(s) <span class="text-danger">*</span></div>
                                <input type="text" class="form-control" name="nombre_abogado_sol" id="nombre_abogado_sol" readonly placeholder="Resultado de búsqueda...">
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="link-secondary mb-2">Nro. IPSA <span class="text-danger">*</span></div>
                                <input type="text" class="form-control" name="nro_ipsa_sol" id="nro_ipsa_sol" placeholder="Ingrese...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold">Datos del solicitado</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row align-items-end mb-4">
                        <div class="col-md-4">
                            <div class="link-secondary mb-2">Tipo de rif <span class="text-danger">*</span></div>
                            <select name="snacionalidad_solicitado" id="snacionalidad_solicitado" class="form-control" >
                                <option value="">Seleccione...</option>
                                <option value="V">V</option>
                                <option value="J">J</option>
                                <option value="E">E</option>
                                <option value="G">G</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="P">P</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <div class="link-secondary mb-2">Nro. de rif <span class="text-danger">*</span></div>
                            <input class="form-control" name="ndocumento_solicitado" id="ndocumento_solicitado" maxlength="11" 
                                onkeypress="return numbers(event);" placeholder="Ej: 12345678-0">
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary" 
                                onclick="buscarRif('snacionalidad_solicitado', 'ndocumento_solicitado', 'nombre_solicitado', 'denominacion_comercial')">
                                <i class="fas fa-search"></i> Buscar
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="link-secondary mb-2">Nombre o razón social</div>
                            <input type="text" class="form-control" name="nombre_solicitado" id="nombre_solicitado" readonly placeholder="Resultado de búsqueda...">
                        </div>

                        <div class="col-md-8">
                            <div class="link-secondary mb-2">Denominación comercial</div>
                            <textarea class="form-control" name="denominacion_comercial" id="denominacion_comercial" rows="3" placeholder="Ingrese..."></textarea>
                        </div>

                        <div class="col-md-4">
                            <div class="link-secondary mb-2">¿Tiene abogado el solicitado?</div>
                            <div class="d-flex align-items-center mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tiene_abogado_solicitado" id="abogado_solicitado_si" value="si">
                                    <label class="form-check-label" for="abogado_solicitado_si">Sí</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="tiene_abogado_solicitado" id="abogado_solicitado_no" value="no" checked>
                                    <label class="form-check-label" for="abogado_solicitado_no">No</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="contenedor-abogado-solicitado" class="d-none">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title font-weight-bold">Datos del abogado solicitado</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row align-items-end mb-4">
                            <div class="col-md-3">
                                <div class="link-secondary mb-2">Tipo de documento <span class="text-danger">*</span></div>
                                <select name="snacionalidad_abogado_sdo" id="snacionalidad_abogado_sdo" class="form-control">
                                    <option value="">Seleccione...</option>
                                    <option value="V">Venezolano</option>
                                    <option value="E">Extranjero</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="link-secondary mb-2">Nro. de documento <span class="text-danger">*</span></div>
                                <input class="form-control" name="ndocumento_abogado_sdo" id="ndocumento_abogado_sdo" maxlength="11" onkeypress="return numbers(event);" placeholder="Ej: 12345678">
                            </div>
                            <div class="col-md-2">
                                <!-- El onclick invoca la función genérica con los IDs de este bloque específico -->
                                <button type="button" class="btn btn-primary" 
                                        onclick="buscarPersona('snacionalidad_abogado_sdo', 'ndocumento_abogado_sdo', 'nombre_abogado_sdo')">
                                    Buscar
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="link-secondary mb-2">Nombre(s) y apellido(s) <span class="text-danger">*</span></div>
                                <input type="text" class="form-control" name="nombre_abogado_sdo" id="nombre_abogado_sdo" readonly placeholder="Resultado de búsqueda...">
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="link-secondary mb-2">Nro. IPSA <span class="text-danger">*</span></div>
                                <input type="text" class="form-control" name="nro_ipsa_sdo" id="nro_ipsa_sdo" placeholder="Ingrese...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row d-flex justify-content-center mb-3 mt-5 fs-6">
                <div class="col-md-2 text-center">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </div>
    </form>
</main>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    // 1. --- Variables y Configuración Inicial ---
    const inputs = document.querySelectorAll('.exp-part');
    const hiddenInput = document.getElementById('nro_expediente');
    const form = document.getElementById('form-ams');

    // 2. --- Lógica de reseteo automático (Ajustada a Modal) ---
    const modalExito = document.getElementById('errorModal'); // ID definido en tu layout de alertas
    if (modalExito) {
        if (form) {
            form.reset();
            form.querySelectorAll('select').forEach(select => select.selectedIndex = 0);
            // Ocultar contenedores de abogados al resetear
            const contSol = document.getElementById('contenedor-abogado-solicitante');
            const contSdo = document.getElementById('contenedor-abogado-solicitado');
            if (contSol) contSol.classList.add('d-none');
            if (contSdo) contSdo.classList.add('d-none');
        }
    }

    // 3. --- Lógica de actualización de expediente ---
    const actualizarExpediente = () => {
        const values = Array.from(inputs).map(i => i.value || '0');
        hiddenInput.value = values.join('-');
    };

    inputs.forEach(input => {
        input.addEventListener('input', (e) => {
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
            actualizarExpediente();
            if (e.target.value.length === e.target.maxLength) {
                const next = e.target.nextElementSibling?.nextElementSibling;
                if (next) next.focus();
            }
        });
    });

    // 4. --- Lógica de Sala ---
    const selectSala = document.getElementById('ssala');
    if (selectSala) {
        selectSala.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const rawId = selectedOption.getAttribute('data-codigo') || '';
            const codigoSala = rawId.length > 0 ? rawId.toString().padStart(2, '0') : '';
            
            if (inputs.length >= 3) {
                inputs[2].value = codigoSala;
                actualizarExpediente();
            }
        });
    }

    // 5. --- Lógica de Abogados ---
    const setupAbogado = (radioSiId, radioNoId, contenedorId) => {
        const radioSi = document.getElementById(radioSiId);
        const radioNo = document.getElementById(radioNoId);
        const contenedor = document.getElementById(contenedorId);
        if (radioSi && radioNo && contenedor) {
            const toggle = () => contenedor.classList.toggle('d-none', !radioSi.checked);
            radioSi.addEventListener('change', toggle);
            radioNo.addEventListener('change', toggle);
            toggle();
        }
    };
    setupAbogado('abogado_solicitante_si', 'abogado_solicitante_no', 'contenedor-abogado-solicitante');
    setupAbogado('abogado_solicitado_si', 'abogado_solicitado_no', 'contenedor-abogado-solicitado');
});

// Función para permitir solo números en campos específicos
function numbers(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode;
    if (charCode > 31 && (charCode < 48 || charCode > 57)) return false;
    return true;
}

// Búsqueda AJAX de personas
function buscarPersona(nacionalidadId, cedulaId, resultadoId) {
    const nacionalidad = document.getElementById(nacionalidadId).value;
    const cedula = document.getElementById(cedulaId).value;

    if (!nacionalidad || !cedula) {
        alert('Por favor, seleccione tipo de documento y nro. de documento');
        return;
    }

    const url = "{{ route('expediente.buscarAjax') }}?nacionalidad=" + encodeURIComponent(nacionalidad) + "&cedula=" + encodeURIComponent(cedula);

    fetch(url)
    .then(response => response.json())
    .then(data => {
        if(data.nombre) {
            document.getElementById(resultadoId).value = data.nombre;
        } else {
            alert('Persona no encontrada');
        }
    })
    .catch(error => console.error('Error:', error));
}

// Búsqueda AJAX de RIF
function buscarRif(tipoRifId, nroRifId, nombreId, denominacionId) {
    const tipo = document.getElementById(tipoRifId).value;
    const rif = document.getElementById(nroRifId).value;

    if (!tipo || !rif) {
        alert('Por favor, seleccione el tipo y el número de RIF');
        return;
    }

    const url = "{{ route('expediente.buscarRifAjax') }}?tipo=" + encodeURIComponent(tipo) + "&rif=" + encodeURIComponent(rif);

    fetch(url)
    .then(response => response.json())
    .then(data => {
        if(data.razon_social) {
            document.getElementById(nombreId).value = data.razon_social;
            document.getElementById(denominacionId).value = data.denominacion || '';
        } else {
            alert('Empresa no encontrada en el RNEE');
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>

@endsection

@section('footer')
    @include('layouts.footer')
@endsection