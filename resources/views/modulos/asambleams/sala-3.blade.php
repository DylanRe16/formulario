@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'D.I.I')


@section('content')
    <style>
        /* Un toque de estilo extra para igualar tu imagen */
        .table thead th {
            border-top: 0;
            border-top: none;
            font-weight: 500;
            color: #444;
            border-bottom: none;
        }

        .table tbody td {
            padding: 1.2rem 0.75rem;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
        }

        .form-check-input {
            width: 1.3em;
            height: 1.3em;
            cursor: pointer;
        }

        /* Color azul similar al de tu imagen */
        .form-check-input:checked {
            background-color: #3f51b5;
            border-color: #3f51b5;
        }
    </style>
    <main class="container d-flex justify-content-center align-items-stretch flex-column p-4">
        @include('layouts.alertas')
<div class="card">
            <div class="card-header">
                <div class="row w-100 m-0" style="color: #004B9D; font-size: 1.1rem;">
                    <div class="col-sm-3 text-start p-0">
                        <b>Zona:</b> <span class="text-muted">{{ $region_inspectoria->sdescripcion }}</span>
                    </div>
                    <div class="col-sm-3 text-center p-0">
                        <b>Estado:</b> <span class="text-muted">{{ $entidad_inspectoria->sdescripcion }}</span>
                    </div>
                    <div class="col-sm-3 text-center p-0">
                        <b>{{ $tipo_inpectoria->sdenominacion }}:</b> <span
                            class="text-muted">{{ $inspectoria->sregnombre }}</span>
                    </div>
                    <div class="col-sm-3 text-end p-0">
                        <b>Sala:</b> <span
                            class="text-muted">{{ $nombre_sala->sdescripcion }}</span>
                    </div>
                </div>
            </div>
        </div>
        

        <div class="row">
            <div class="col-md-12 d-flex justify-content-between">
                <div class="link-secondary">
                    <h4 class="font-weight-bold">Diagnóstico Institucional por Inspectoría</h4>
                </div>
                <div class="requerido fs-6 fw-normal">Campos obligatorios (*)</div>
            </div>
        </div>
        <div class="card card-primary ">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Servicios</h3>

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

                <form action="{{route('sala.store3')}}" method="post">
                    @csrf
                    <input type="hidden" name="id1" value="{{ $id }}">

                    <div class="row fs-6 d-flex align-items-end mb-4">
                        <div class="col-md-6 ">
                            <div class="link-secondary">Tipo de servicio que dispone<span class="requerido">*</span></div>
                         <select class="form-control link-secondary" name="servicios" id="agua">
    <option value="-1" disabled @selected(old('servicios') == null && !isset($servicio))>
        Seleccione...
    </option>
    
    @if(!empty($servic))
        @foreach($servic as $item)
            <option value="{{ $item->id_servicios }}" 
                {{-- La magia ocurre aquí --}}
                @selected(old('servicios', $servicio->id_servicios ?? null) == $item->id_servicios)>
                
                {{ $item->sdescripcion }}
            </option>
        @endforeach
    @endif
</select>
                            @error('servicios')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <div class="link-secondary">Condición<span class="requerido">*</span></div>
                        <select name="condicion" class="form-control link-secondary">
    @php
        // Determinamos el valor actual: primero base de datos, luego old, sino null
        $valorActual = $servicio->ncond_serv ?? old('condicion');
    @endphp

    <option value="-1" disabled {{ is_null($valorActual) ? 'selected' : '' }}>
        Seleccione...
    </option>
    
    <option value="1" {{ $valorActual == 1 ? 'selected' : '' }}>Bueno</option>
    <option value="2" {{ $valorActual == 2 ? 'selected' : '' }}>Regular</option>
    <option value="3" {{ $valorActual == 3 ? 'selected' : '' }}>Malo</option>
    <option value="4" {{ $valorActual == 4 ? 'selected' : '' }}>Crítica</option>
</select>
                            @error('condicion')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
<input type="hidden" name="id" value="{{ $servicio->id_diag_serv_sala ?? '' }}">
                    </div>

                    <div class="row fs-6 d-flex align-items-end mb-4">
                        <div class="col-md-6">
                            <div class="link-secondary">¿Con que regularidad hace uso del servicio?</div>
                            <select class="form-control link-secondary" name="tiempo_servicio" id="tiempo_disposicion">
                                <option value="-1" disabled selected>Seleccione...</option>
                                <option value="1" @selected(($servicio->nregularidad_serv ?? old('tiempo_servicio')) == 1)>Diario</option>
                                <option value="2" @selected(($servicio->nregularidad_serv ?? old('tiempo_servicio')) == 2)>Semanal</option>
                                <option value="3" @selected(($servicio->nregularidad_serv ?? old('tiempo_servicio')) == 3)>Mensual</option>
                            </select>
                            @error('tiempo_servicio')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <!-- SI ES POR DIAS VAN A SER HORAS Y SI VA A SER SEMANAL O MENSUAL VAN A SER DIAS -->
                        <div class="col-md-6">
                            <div class="link-secondary">¿Tiempo de disposición del servicio?</div>
                            <select class="form-control link-secondary" name="tiempo_disposicion" id="Tiempo_disposicion">
                                <option value="-1" disabled selected>Seleccione...</option>
                                <option value="1" @selected(($servicio->ntiempo_serv ?? old('tiempo_disposicion')) == 1)>24 horas</option>
                                <option value="2" @selected(($servicio->ntiempo_serv ?? old('tiempo_disposicion')) == 2)>12 horas</option>
                                <option value="3" @selected(($servicio->ntiempo_serv ?? old('tiempo_disposicion')) == 3)>6 horas</option>
                            </select>
                            @error('tiempo_disposicion')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                    <div class="row fs-6 d-flex align-items-end mb-4">

                        <div class="col-md-12">
                            <div class="link-secondary">Especifique</div>
                            <input type="text" class="form-control link-secondary" placeholder="Ingrese..."
                                name="especifique" id="Especifique" value="{{ $servicio->sespecifique ?? old('especifique') }}">
                            @error('especifique')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="row fs-6 d-flex mb-4 justify-content-center">
                        <div class="col-md-2 text-center"> <button type="submit" class="btn btn-primary"
                                id="agregarServicio">Agregar</button></div>
                    </div>
                </form>
                <div class="table-responsive" style="min-width: 325px;">
                    <table class="table table-bordered table-striped table-hover p-2" id="myTable"
                        style="min-width: 320px">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th>Servicio</th>
                                <th>Condición</th>
                                <th>Regularidad de uso</th>
                                <th>Tiempo de uso</th>
                                <th>Especifique</th>
                                <th class="text-center" style="width: 200px;">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($servicios_guardados as $item)
                                <tr>
                                    <td>{{ $item->servicios_id }}</td>
                                    <td>
                                       {{ $item->sdescripcion }}
                                    </td>
                                    <td>
                                          @switch($item->ncond_serv)
                                            @case(1)
                                                Bueno
                                            @break

                                            @case(2)
                                                Malo
                                            @break

                                            @case(3)
                                                Regular
                                            @break

                                            @case(4)
                                                Crítica
                                            @break

                                            @default
                                                N/A
                                        @endswitch
                                    </td>
                                    <td>
                                        @if ($item->nregularidad_serv == 1)
                                            Diario
                                        @elseif($item->nregularidad_serv == 2)
                                            Semanal
                                        @else
                                            Mensual
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->ntiempo_servi == 1)
                                            24 horas
                                        @elseif($item->ntiempo_servi == 2)
                                            12 horas
                                        @else
                                            6 horas
                                        @endif
                                    </td>
                                    <td>{{ $item->sespecifique ?? 'N/A' }}</td>
                                    <td>
   

<form action="{{ route('sala.destroy', ['id' => $item->id_diag_serv_sala, 'id_diagnostico' => $id]) }}" method="POST" style="display:inline;">        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro?')">
            <i class="fa fa-trash"></i> Eliminar
        </button>
    </form>
</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Campo oculto para las personas -->
                <input type="hidden" name="personas" id="personasInput">

            </div>
            <!-- /.card-body -->
        </div>


        <!--  <div class="row d-flex align-items-end mb-4 fs-6">
                                                        <div class="col-md-12">
                                                            <div class="link-secondary">¿Cuál considera usted la solución al problema de electricidad?<span class="requerido">*</span></div>

                                                            <input type="text" class="form-control" placeholder="Ingrese...">
                                                        </div>

                                                    </div> -->
            <form action="{{ route('sala.index4',$id) }}" method="get">
        @csrf
                    <input type="hidden" name="id" value="{{ $id }}">
                                                    
        <div class="row d-flex justify-content-center mb-3 mt-5 fs-6">
            <div class="col-md-2 text-center">
                <!-- Quitamos el <a> y agregamos los atributos del modal -->
                <button type="button" 
        class="btn btn-primary" 
        data-bs-toggle="modal" 
        data-bs-target="#modalConfirmacion" 
        @disabled($servicios_guardados->isEmpty())>
    Siguiente
</button>
            </div>
        </div>
        </div>
        <!-- /.card-body -->
        </div>
        <div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-labelledby="modalConfirmacionLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="modalConfirmacionLabel">Confirmación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <i class="bi bi-exclamation-triangle text-warning fs-1 d-block mb-3"></i>
                        <p class="fs-5">¿Estás seguro de enviar el diagnóstico?</p>
                        <p class="text-secondary small">Esta información <strong>no se puede editar</strong> luego de
                            enviar.</p>
                    </div>
                    <div class="modal-footer border-0 d-flex justify-content-center pb-4">
                        <!-- Botón para cancelar -->
                        <button type="button" class="btn btn-light px-4 me-2" data-bs-dismiss="modal">Cancelar</button>

                        <!-- Botón que realiza la acción y redirecciona -->
                        <button type="submit" class="btn btn-primary px-4">Confirmar</button>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </main>
    <!-- Modal de Confirmación -->

    <script>
        // 1. Tu lógica actual para el evento change (Ya funciona bien)
        document.addEventListener('change', (e) => {
            if (!e.target.classList.contains('toggle-trigger')) return;

            const targetId = e.target.getAttribute('data-target');
            const container = document.getElementById(targetId);
            if (!container) return;

            if (e.target.checked) {
                container.classList.remove('d-none');
                container.offsetHeight;
                container.style.transition = "opacity 0.3s ease";
                container.style.opacity = "1";
            } else {
                container.style.opacity = "0";
                const inputs = container.querySelectorAll('input, select');
                inputs.forEach(i => i.value = "");

                const tbody = container.querySelector('tbody');
                if (tbody) tbody.innerHTML = "";

                setTimeout(() => {
                    container.classList.add('d-none');
                }, 300);
            }
        });

        // 2. NUEVO: Lógica para restaurar estado tras la recarga (Validación fallida)
        document.addEventListener('DOMContentLoaded', () => {
            // Buscamos todos los checkboxes que tengan la clase 'toggle-trigger'
            const triggers = document.querySelectorAll('.toggle-trigger');

            triggers.forEach(checkbox => {
                if (checkbox.checked) {
                    const targetId = checkbox.getAttribute('data-target');
                    const container = document.getElementById(targetId);
                    if (container) {
                        container.classList.remove('d-none');
                        container.style.opacity = "1";
                    }
                }
            });
        });
    </script>
    <script>
        document.addEventListener('change', (e) => {
            // 1. Verificamos si es parte del sistema
            if (!e.target.classList.contains('control-toggle')) return;

            const targetId = e.target.getAttribute('data-target');
            const container = document.getElementById(targetId);
            if (!container) return;

            // 2. BUSCAR EL INPUT DENTRO DEL CONTENEDOR ESPECÍFICO
            // Esto asegura que solo se limpie el input de este contenedor y no otros
            const inputInterno = container.querySelector('select, input, textarea');

            const valorAbrir = '1';

            if (e.target.value === valorAbrir && e.target.checked) {
                // Mostrar
                container.classList.remove('d-none');
                container.offsetHeight;
                container.style.transition = "opacity 0.3s";
                container.style.opacity = "1";
            } else {
                // Limpiar solo el input de este contenedor
                if (inputInterno) {
                    inputInterno.value = "";
                }

                // Ocultar
                container.style.opacity = "0";
                setTimeout(() => {
                    container.classList.add('d-none');
                }, 300);
            }
        });
    </script>
    <script>
        document.addEventListener('change', (e) => {
            // 1. Verificamos que sea un select de nuestro sistema
            if (!e.target.classList.contains('control-toggle-select')) return;

            const targetId = e.target.getAttribute('data-target');
            const container = document.getElementById(targetId);
            if (!container) return;

            const input = container.querySelector('input');

            // 2. Si el valor es '4' (que corresponde a "Otro")
            if (e.target.value === '4') {
                container.classList.remove('d-none');
                container.offsetHeight; // Forzar reflow
                container.style.transition = "opacity 0.3s ease";
                container.style.opacity = "1";
            } else {
                // Si elige otra cosa, limpiamos el input y ocultamos
                if (input) input.value = "";

                container.style.opacity = "0";
                setTimeout(() => {
                    container.classList.add('d-none');
                }, 300);
            }
        });
    </script>
    <script src="{{ asset('js/loadDatatable.js') }}"></script>

@endsection
@section('footer')
    @include('layouts.footer')
@endsection
