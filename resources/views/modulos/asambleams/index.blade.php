@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'AES')


@section('content')

<main class="container d-flex justify-content-center align-items-stretch flex-column p-4">
    {{-- @include('layouts.menu') --}}
    @include('layouts.alertas')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 tabindex="16" class="card-title" style="color: #004B9D; cursor: default; font-size: 1.5rem; margin-bottom: 10px;">Bienvenido(a) {{ Auth::user()->primer_nombre }} {{ Auth::user()->primer_apellido }}</h3>
            <div class="text-end text-secondary d-flex">{{ $estado }}</div>
        </div>
        <!-- /.card-header -->
        <!-- /.card-body -->
        <!-- /.card-footer -->
    </div>

    <div class="container d-flex justify-content-center align-items-stretch flex-column p-4">        
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Registros</h3>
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

                <div class="text-end my-1">
                    <a href="{{ route('asambleaes.create') }}" class="btn btn-primary">Agregar</a>
                </div>

                <div class="table-responsive" style="min-width: 325px;">
                    <table class="table table-bordered table-striped table-hover p-2" id="myTable">
                        <thead class="table-primary">
                            <tr>
                                <th>#</th>
                                <th style="width: 300px">Estado</th>
                                <th>Motor</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($entidadMotores as $eMotor)
                            <tr>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$eMotor->estado->sdescripcion}}</td>
                                <td>{{$eMotor->motor->sdescripcion}}</td>
                            </tr>
                        @empty
                            <tr class="odd">
                                <td style="display: none"></td>
                                <td valign="top" colspan="3" class="dataTables_empty">
                                    No hay asambleas registradas.
                                </td>
                                <td style="display: none"></td>
                            </tr>
                            
                        @endforelse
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