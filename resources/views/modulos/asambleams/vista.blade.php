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
                <div class="col-sm-4 text-start p-0">
                    <b>Zona:</b> <span class="text-muted">{{ $region_inspectoria->sdescripcion}}</span>
                </div>
                <div class="col-sm-4 text-center p-0">
                    <b>Estado:</b> <span class="text-muted">{{ $entidad_inspectoria->sdescripcion}}</span>
                </div>
                <div class="col-sm-4 text-end p-0">
                    <b>{{ $tipo_inpectoria->sdenominacion}}:</b> <span class="text-muted">{{ $inspectoria->sregnombre }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container d-flex justify-content-center align-items-stretch flex-column p-4">
        <div class="card card-light">
            <div class="card-header">
                <h3 class="card-title font-weight-bold mt-1" style="color: #004B9D;">Diagnósticos por Inspectoría</h3>
                <div class="card-tools">
                    <!-- This will cause the card to maximize when clicked -->
                    <!--  <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>-->
                    <!-- This will cause the card to collapse when clicked -->
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button> -->
                    <a href="{{route('asambleaes.sala')}}" class="btn btn-success text-white"><i class="bi bi-plus-circle-fill mr-1"></i> Diagnóstico de Sala</a>

                    <!-- This will cause the card to be removed when clicked -->
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>-->
                </div>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">


                <div class="text-end my-1 p-2">
                </div>
                <br>
                <div class="table-responsive" style="min-width: 325px;">
                    <table class="table table-bordered table-striped table-hover p-2" id="myTable">
                        <thead class="table-primary">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th>Sala</th>
                                <th style="width: 25%; text-align: center">Fecha de registro</th>
                                <th style="width: 25%; text-align: center">Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                          @foreach($tipo_salas as $sala)
    <tr>
        <td>{{ $loop->iteration }}</td>
        
        <td>{{ $sala->sdescripcion }}</td>
        
        <td style="width: 25%; text-align: center">
            {{ \Carbon\Carbon::parse($sala->fechas_sala)->format('d/m/Y H:i') }}
        </td>
        <td style="width: 25%; text-align: center">
            <form action="{{route('sala.ver')}}" method="POST">
                @csrf
            <input type="hidden" name="id_sala" value="{{ $sala->id_diagnostico_sala}}">
            <button class="btn btn-success" type="submit"><i class="bi bi-eye-fill"></i></button>
            </form>
        </td>
    </tr>
@endforeach

                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.card-body -->
        </div>
    </div>

</main>


<script src="{{asset('js/loadDatatable.js')}}"></script>

@endsection
@section('footer')
@include('layouts.footer')
@endsection