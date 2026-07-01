@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'IRL - Registrar')
@section('body_class', 'page-cnconstituyente')

{{-- @section('plugins.Datatables', true)
@section('plugins.DatatablesPlugins', true) opcional: Buttons/Responsive/etc. --}}


@section('content')

<style>
    .dataTables_length,
    .dataTables_info,
    #myTable_filter,
    .pagination,
    .dataTables_empty {
        display: none;
    }
</style>

@include('layouts.alertas')

<div class="container d-flex justify-content-center align-items-stretch flex-column p-4">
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
    <form action="{{route('sala.store4')}}" method="post" id="form-ams">
        @csrf
                    <input type="hidden" name="id" value="{{ $id }}">

        <div class="row">
            <div class="col-md-12 d-flex justify-content-between">
                <div class="link-secondary">
                    <h4 class="font-weight-bold">Diagnóstico Institucional por Inspectoría</h4>
                </div>
                <div class="requerido fs-6 fw-normal">Campos obligatorios (*)</div>
            </div>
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
            <input type="text" class="form-control" name="principal_necesidad" value="{{ old('principal_necesidad') }}">
            @error('principal_necesidad') <small class="text-danger">{{$message}}</small> @enderror
        </div>
    </div>

    <div class="row d-flex align-items-end mb-3 fs-6">
        <div class="col-md-12">
            <div class="link-secondary">¿Qué recurso requiere con mayor urgencia?<span class="requerido">*</span></div>
            <input type="text" class="form-control" name="recurso_urgente" value="{{ old('recurso_urgente') }}">
            @error('recurso_urgente') <small class="text-danger">{{$message}}</small> @enderror
        </div>
    </div>

    <div class="row d-flex align-items-end mb-4 fs-6">
        <div class="col-md-12">
            <div class="link-secondary">¿Qué proceso necesita ser mejorado?<span class="requerido">*</span></div>
            <input type="text" class="form-control" name="proceso_mejorar" value="{{ old('proceso_mejorar') }}">
            @error('proceso_mejorar') <small class="text-danger">{{$message}}</small> @enderror
        </div>
    </div>

    <div class="row d-flex align-items-end mb-3 fs-6">
        <div class="col-md-12">
            <div class="link-secondary">¿Qué propuesta sugiere para optimizar la atención?<span class="requerido">*</span></div>
            <input type="text" class="form-control" name="propuesta_optimizacion" value="{{ old('propuesta_optimizacion') }}">
            @error('propuesta_optimizacion') <small class="text-danger">{{$message}}</small> @enderror
        </div>
    </div>

    <div class="row d-flex justify-content-center mb-5 fs-6">
        <div class="col-md-2 text-center"> 
            <button type="submit" class="btn btn-primary">Enviar</button>
        </div>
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