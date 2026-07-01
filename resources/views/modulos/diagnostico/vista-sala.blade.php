@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'EDI')


@section('content')

<main class="container d-flex justify-content-center align-items-stretch flex-column p-4">
    {{-- @include('layouts.menu') --}}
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
   <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Datos de la sala </h3>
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
                <div class="row d-flex align-items-end mb-3 fs-6">
                    <div class="col-md-3">
                        <div class="link-secondary">Sala<span class="requerido">*</span></div>
                       <select class="form-control link-secondary" name="id_sala" id="sala" disabled>
    <option value="-1" disabled selected>Seleccione...</option>
    @foreach($salas as $sala)
        <option value="{{ $sala->id_sala }}" 
            @selected(old('id_sala', $busqueda_sala->sala_id) == $sala->id_sala)>
            {{ $sala->sdescripcion }}
        </option>
    @endforeach
</select>
                        @error('id_sala')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Cantidad de trabajadores activos<span class="requerido">*</span></div>
                        <input type="number" class="form-control link-secondary" placeholder="Ingrese..." name="cantidad_trabajadores" id="cantidad_trabajadores" value="{{old('cantidad_trabajadores',$busqueda_sala->ncant_trabact)}}" disabled>
                        @error('cantidad_trabajadores')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Promedio diario de usuarios atendidos<span class="requerido">*</span></div>
                        <input type="number" class="form-control link-secondary" placeholder="Ingrese..." name="promedio_usuarios" id="promedio_usuarios" value="{{old('promedio_usuarios',$busqueda_sala->nprom_dusuat)}}" disabled>
                        @error('promedio_usuarios')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Tipo de trámites o servicios que presta<span class="requerido">*</span></div>
                        <select class="form-control link-secondary" name="id_tipo_tramite" id="" disabled>
                            <option value="-1" disabled selected>Seleccione...</option>
                             @foreach($tipo_tramites as $id_tipo_tramite)
                                    <option value="{{$id_tipo_tramite->id_tipo_tramite}}" @selected(old('id_tipo_tramite',$busqueda_sala->tipo_tramite_id==$id_tipo_tramite->id_tipo_tramite))>
                                        {{$id_tipo_tramite->sdescripcion}}
                                    </option>
                                    @endforeach
                        </select>
                        @error('id_tipo_tramite')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                </div>
                <div class="row d-flex align-items-end mb-5 fs-6">
                    <div class="col-md-12">
                        <div class="link-secondary">Especifique<span class="requerido">*</span></div>
                        <input type="text" class="form-control link-secondary" placeholder="Ingrese..." name="especifique" id="" value="{{old('especifique',$busqueda_sala->sespecifique)}}" disabled>
                         @error('especifique')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
         <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Recursos Humanos</h3>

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
                <div class="row d-flex align-items-end mb-3 fs-6">
                    <div class="col-md-4">
                        <div class="link-secondary">Personal suficiente para la carga de trabajo</div>
                        @error('personal_suficiente')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                        <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="personal_suficiente" id="inlineRadio1" value="1" disabled
           @checked(old('personal_suficiente', $busqueda_sala->bper_suf) == 1)>
    <label class="form-check-label" for="inlineRadio1">Si</label>
</div>

<div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="personal_suficiente" id="inlineRadio2" value="0" disabled
           @checked(old('personal_suficiente', $busqueda_sala->bper_suf) == 0)>
    <label class="form-check-label" for="inlineRadio2">No</label>
</div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Necesidad de contratación adicional</div>
                        @error('necesidad_contratacion')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                        <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="necesidad_contratacion" id="inlineRadio1" value="1" disabled
           @checked(old('necesidad_contratacion', $busqueda_sala->bnec_cpers) == 1)>
    <label class="form-check-label" for="inlineRadio1">Si</label>
</div>

<div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="necesidad_contratacion" id="inlineRadio2" value="0" disabled
           @checked(old('necesidad_contratacion', $busqueda_sala->bnec_cpers) == 0)>
    <label class="form-check-label" for="inlineRadio2">No</label>
</div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Necesidad de capacitación</div>
                        @error('necesidad_capacitacion')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                       <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="necesidad_capacitacion" id="inlineRadio1" value="1" disabled
           @checked(old('necesidad_capacitacion', $busqueda_sala->bnec_cap) == 1)>
    <label class="form-check-label" for="inlineRadio1">Si</label>
</div>

<div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="necesidad_capacitacion" id="inlineRadio2" value="0" disabled
           @checked(old('necesidad_capacitacion', $busqueda_sala->bnec_cap) == 0)>
    <label class="form-check-label" for="inlineRadio2">No</label>
</div>

                    </div>
                </div>
                <div class="row d-flex align-items-end mb-5 fs-6">
                    <div class="col-md-4">
                        <div class="link-secondary">Requiere formación en las áreas</div>
                        @error('areas_formacion')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                        <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="areas_formacion" id="inlineRadio1" value="1" disabled
           @checked(old('areas_formacion', $busqueda_sala->bareas_req_form) == 1)>
    <label class="form-check-label" for="inlineRadio1">Si</label>
</div>

<div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="areas_formacion" id="inlineRadio2" value="0" disabled
           @checked(old('areas_formacion', $busqueda_sala->bareas_req_form) == 0)>
    <label class="form-check-label" for="inlineRadio2">No</label>
</div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Sobrecarga laboral</div>
                        @error('sobrecarga_laboral')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                       <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="sobrecarga_laboral" id="inlineRadio1" value="1" disabled
           @checked(old('sobrecarga_laboral', $busqueda_sala->bsobre_carga) == 1)>
    <label class="form-check-label" for="inlineRadio1">Si</label>
</div>

<div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="sobrecarga_laboral" id="inlineRadio2" value="0" disabled
           @checked(old('sobrecarga_laboral', $busqueda_sala->bsobre_carga) == 0)>
    <label class="form-check-label" for="inlineRadio2">No</label>
</div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Ausencias frecuentes por falta de personal</div>
                        @error('ausencias_frecuentes')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                       <div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="ausencias_frecuentes" id="inlineRadio1" value="1" disabled
           @checked(old('ausencias_frecuentes', $busqueda_sala->bausencias_fper) == 1)>
    <label class="form-check-label" for="inlineRadio1">Si</label>
</div>

<div class="form-check form-check-inline">
    <input class="form-check-input" type="radio" name="ausencias_frecuentes" id="inlineRadio2" value="0" disabled
           @checked(old('ausencias_frecuentes', $busqueda_sala->bausencias_fper) == 0)>
    <label class="form-check-label" for="inlineRadio2">No</label>
</div>
                    </div>
                </div>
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
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($busqueda_servicio as $item)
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
       <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Necesidades Prioritarias</h3>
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
    <div class="row d-flex align-items-end mb-3 fs-6">
        <div class="col-md-12">
            <div class="link-secondary">¿Cuál considera la principal necesidad de su oficina?<span class="requerido">*</span></div>
            <input type="text" class="form-control" name="principal_necesidad" value="{{ old('principal_necesidad', $busqueda_sala->snecesidad_oficina) }}" disabled>
            @error('principal_necesidad') <small class="text-danger">{{$message}}</small> @enderror
        </div>
    </div>

    <div class="row d-flex align-items-end mb-3 fs-6">
        <div class="col-md-12">
            <div class="link-secondary">¿Qué recurso requiere con mayor urgencia?<span class="requerido">*</span></div>
            <input type="text" class="form-control" name="recurso_urgente" value="{{ old('recurso_urgente', $busqueda_sala->srecurso) }}" disabled>
            @error('recurso_urgente') <small class="text-danger">{{$message}}</small> @enderror
        </div>
    </div>

    <div class="row d-flex align-items-end mb-4 fs-6">
        <div class="col-md-12">
            <div class="link-secondary">¿Qué proceso necesita ser mejorado?<span class="requerido">*</span></div>
            <input type="text" class="form-control" name="proceso_mejorar" value="{{ old('proceso_mejorar',$busqueda_sala->sproceso_mejora) }}" disabled>
            @error('proceso_mejorar') <small class="text-danger">{{$message}}</small> @enderror
        </div>
    </div>

    <div class="row d-flex align-items-end mb-3 fs-6">
        <div class="col-md-12">
            <div class="link-secondary">¿Qué propuesta sugiere para optimizar la atención?<span class="requerido">*</span></div>
            <input type="text" class="form-control" name="propuesta_optimizacion" value="{{ old('propuesta_optimizacion',$busqueda_sala->spropuesta_opt) }}" disabled>
            @error('propuesta_optimizacion') <small class="text-danger">{{$message}}</small> @enderror
        </div>
    </div>

    
</div>
            <!-- /.card-body -->
        </div><a href=""></a>

        <div class="row d-flex justify-content-center mb-5 fs-6">
        <div class="col-md-2 text-center"> 
            <a href="{{route('vista-inicio')}}" type="button" class="btn btn-secondary">Regresar</a>
        </div>
    </div>
</main>


<script src="{{asset('js/loadDatatable.js')}}"></script>

@endsection
@section('footer')
@include('layouts.footer')
@endsection