@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'AES - Registrar')
@section('body_class', 'page-cnconstituyente')

{{-- @section('plugins.Datatables', true)
@section('plugins.DatatablesPlugins', true) opcional: Buttons/Responsive/etc. --}}


@section('content')

    <style>
        .dataTables_length, .dataTables_info, #myTable_filter, .pagination, .dataTables_empty {
            display: none;
        }
    </style>

    @include('layouts.alertas')

    <div class="container d-flex justify-content-center align-items-stretch flex-column p-4">
    <form method="post" id="form-ams">
        @csrf
        <div class="row">
            <div class="col-md-12 d-flex justify-content-between">
                <div class="link-secondary">
                    <h4 class="font-weight-bold">Asamblea Estadal Sectorial > Registrar </h4>
                </div>
                <div class="requerido fs-6 fw-normal">Campos obligatorios (*)</div>
            </div>
        </div>

        <div class="card card-primary ">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Datos de la Instancia de Elección</h3>
    
                <div class="card-tools">
                    <!-- This will cause the card to maximize when clicked -->
                    <!--  <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>-->
                    <!-- This will cause the card to collapse when clicked -->
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    <!-- This will cause the card to be removed when clicked -->
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>-->
                </div>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                    <div class="row d-flex align-items-end mb-5 fs-6">
                        <div class="col-md-4">
                            <div class="link-secondary">Estado<span class="requerido">*</span></div>

                            <select class="form-control" name="id_estado" id="estado" data-municipios-url="{{ url('municipios') }}">
                                <option value="-1" disabled {{ old('id_estado', $entidad->id ?? null) ? 'selected' : '' }}>
                                    Seleccione el estado
                                </option>

                                @foreach ($estados as $estado)
                                <option value="{{ $estado->nentidad }}"
                                    {{ old('id_estado', $persona->nentidad_entidad ?? null) == $estado->nentidad ? 'selected' : '' }}>
                                    {{ $estado->sdescripcion }}
                                </option>
                                @endforeach
                            </select>

                        </div>

                        <div class="col-md-4" style="display: none;">
                            <div class="link-secondary">Municipio<span class="requerido">*</span></div>
                            <select class="form-control" name="id_municipio" id="municipio" data-parroquias-url="{{ url('parroquias') }}" data-selected="{{ old('id_municipio', $entidad->municipio ?? '') }}">
                                <option value="-1" disabled selected>Seleccione el municipio</option>

                            </select>
                        </div>
                        
                        <div class="col-md-3" style="display: none;">
                            <div class="link-secondary">Parroquia<span class="requerido">*</span></div>
                            <select class="form-control" name="id_parroquia" id="parroquia" data-selected="{{ old('id_parroquia', $entidad->id_parroquia ?? '') }}">
                                <option value="-1" disabled selected>Seleccione la parroquia</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <div class="link-secondary">Motor <span class="requerido">*</span></div>
                            <select name="motor" id="motor" class="form-select">
                                <option value="">
                                    Seleccione el Motor
                                </option>
    
                                @foreach ($motores as $motor)
                                <option value="{{ $motor->id }}"
                                    {{ old('motor') == $motor->id ? 'selected' : '' }}
                                    >
                                    {{ $motor->sdescripcion }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
            </div>
            <!-- /.card-body -->
        </div>


        <div class="card card-primary ">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Datos de Voceros y Voceras Estadales Sectoriales</h3>
    
                <div class="card-tools">
                    <!-- This will cause the card to maximize when clicked -->
                    <!--  <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>-->
                    <!-- This will cause the card to collapse when clicked -->
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    <!-- This will cause the card to be removed when clicked -->
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>-->
                </div>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                
                    <p class="text-danger fw-bold mb-3">Se deben registrar 3 delegados.</p>
                    <div>
                        <div class="row fs-6 d-flex align-items-end mb-4">
                            <div class="col-sm-4 ">
                                <div class="link-secondary" style="width: 300px;">Nro. de documento <span class="requerido">*</span></div>
                                <input type="number" class="form-control" placeholder="Nro. de documento" name="ndocumento" id="ndocumento" value="">
                            </div>
                            <div class="col-sm-3 mt-2">
                                <div class=" text-center ms-3">
                                    <button type="button" class=" btn btn-guardar rounded-pill" id="btnGetPerson">Buscar</button>
                                </div>
                            </div>
                        </div>


                    </div>

                    <hr>

                    

                    <div id="container_persona" style="display: none;">
                        <div class="row d-flex align-items-end mb-5 fs-6">
                            <div class="col-md-3">
                                <div class="link-secondary">Primer Nombre<span class="requerido">*</span></div>
                                <input type="text" class="form-control" placeholder="Primer Nombre" name="primer_nombre" id="primer_nombre" value="" readonly>
                                
                            </div>

                            <div class="col-md-3">
                                <div class="link-secondary">Segundo Nombre<span class="requerido">*</span></div>
                                <input type="text" class="form-control" placeholder="Primer Nombre" name="segundo_nombre" id="segundo_nombre" value="" readonly>
                                
                            </div>

                            <div class="col-md-3">
                                <div class="link-secondary">Primer Apellido<span class="requerido">*</span></div>
                                <input type="text" class="form-control" placeholder="Primer Nombre" name="primer_apellido" id="primer_apellido" value="" readonly>
                                
                            </div>

                            <div class="col-md-3">
                                <div class="link-secondary">Segundo Apellido<span class="requerido">*</span></div>
                                <input type="text" class="form-control" placeholder="Primer Nombre" name="segundo_apellido" id="segundo_apellido" value="" readonly>
                                
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="link-secondary">Sexo<span class="requerido">*</span></div>
                                <select class="form-select" placeholder="Sexo" name="sexo" id="sexo" readonly>
                                    <option value="" disabled>Sexo</option>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                </select>
                                <input type="hidden" name="sexo" id="sexo_hidden">
                                {{-- <input type="text" class="form-control" placeholder="Sexo" name="sexo" id="sexo" value="" readonly> --}}
                                <input type="hidden" class="form-control" placeholder="fecha nacimiento" name="fechanac" id="fechanac" value="" readonly>
                            </div>
                            <div class="col-md-3" id="fechanacContainer" style="display: none;">
                                <div class="link-secondary">Fecha de Nacimiento<span class="requerido">*</span></div>
                                <input type="date" class="form-control" placeholder="Fecha de Nacimiento" name="fechanac" id="fechanac" value="" readonly>
                                {{-- <input type="text" class="form-control" placeholder="Sexo" name="sexo" id="sexo" value="" readonly> --}}
                                {{-- <input type="hidden" class="form-control" placeholder="fecha nacimiento" name="fechanac" id="fechanac" value="" readonly> --}}
                            </div>
                        </div>

                        <div class="text-center mb-3">
                            <button type="button" class=" btn btn-guardar rounded-pill" id="btn-cargar">Cargar</button>
                        </div>
                    </div>
                


                <div class="table-responsive" style="min-width: 325px;">
                    <table class="table table-bordered table-striped table-hover p-2" id="myTable" style="min-width: 320px">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th style="width: 120px;">Nro. de Documento</th>
                                <th>Nombre(s)</th>
                                <th>Apellido(s)</th>
                                <th class="text-center" style="width: 200px;">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            
                        </tbody>
                    </table>
                </div>

                <!-- Campo oculto para las personas -->
                <input type="hidden" name="personas" id="personasInput">

            </div>
            <!-- /.card-body -->
        </div>

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Datos de Propuestas Asambleas Estadales Sectoriales</h3>
                <div class="card-tools">
                    <!-- This will cause the card to maximize when clicked -->
                    <!--  <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>-->
                    <!-- This will cause the card to collapse when clicked -->
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    <!-- This will cause the card to be removed when clicked -->
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>-->
                </div>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                    <label class="form-label fw-normal" for="srespuesta1"><strong>Primer Punto:</strong> Organización y Renovación Profunda de la Clase Obrera</label>
                    <textarea class="form-control" placeholder="" id="srespuesta1" name="srespuesta1">{{ old('srespuesta1')}}</textarea>
                </div>

                <div class="row mt-3">
                    <label class="form-label fw-normal" for="srespuesta2"><strong>Segundo Punto:</strong> Plan Productivo de la Clase Obrera del sector</label>
                    <textarea class="form-control" placeholder="" id="srespuesta2" name="srespuesta2">{{ old('srespuesta2')}}</textarea>
                </div>

                <div class="row mt-3">
                    <label class="form-label fw-normal" for="srespuesta3"><strong>Tercer Punto:</strong> Defensa Integral de la Producción y la Patria</label>
                    <textarea class="form-control" placeholder="" id="srespuesta3" name="srespuesta3">{{ old('srespuesta3')}}</textarea>
                </div>

                <div class="text-center">
                    <button class="btn btn-primary w-25 my-4 rounded-pill" id="btnGuardarEM">Guardar</button>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
        </form>
    </div>


    <script src="{{asset('js/loadDatatable.js')}}"></script>
    
    <div id="toast-container" class="position-fixed bottom-0 end-0 p-3 fw-bold" style="z-index: 1100"></div>
    

    <script>
        // const urlBaseEmpresa = "{{ url('cnconstituyente/getCompany') }}";
        const urlBasePersona = "{{ url('aes/getVocero') }}";
        const urlBaseEntidadMotor = "{{ url('/aes/guardarRegistro') }}";
    </script>

    <script src="{{ asset('js/cnc/main.js') }}"></script>

@endsection



@section('footer')
    @include('layouts.footer')
@endsection