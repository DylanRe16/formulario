@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'Reporte AMS')

@section('content_header')
    <h1><i class="fas fa-chart-bar"></i> Reporte de Propuestas por Motor y Ubicación</h1>
@stop

@section('content')

<main class="container-fluid p-4">

    <div class="row">
        
        {{-- PRIMER REPORTE: Ubicación, Motor y Fecha (Tabla detallada: datos_ubicacion) --}}
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-map-marked-alt"></i> Detalle por Ubicación, Motor y Fecha</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                
                <div class="card-body">
                    @if ($datos_ubicacion->count() > 0)
                        <div class="table-responsive" style="min-width: 325px;">
                            <table id="reporte-ubicacion-table" class="table table-bordered table-striped table-hover p-2">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Estado</th>
                                        <th>Municipio</th>
                                        <th>Motor</th>
                                        <th>Fecha</th>
                                        <th>Cantidad de Propuestas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($datos_ubicacion as $item)
                                        <tr>
                                            <td>{{ $item->estado }}</td>
                                            <td>{{ $item->municipio }}</td>
                                            <td>{{ $item->motor }}</td>
                                            {{-- Formato de fecha para mejor lectura --}}
                                            <td>{{ \Carbon\Carbon::parse($item->fecha)->format('d/m/Y') }}</td> 
                                            <td><span class="badge bg-primary">{{ $item->cantidad_propuestas }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle"></i> No se encontraron datos detallados de propuestas.
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        {{-- Ocupa la mitad del ancho (col-md-6) --}}
        <div class="col-md-12">
            <div class="card card-info">
                <div class="card-header">
                    <h5 class="card-title font-weight-bold"><i class="fas fa-chart-pie"></i> Resumen por Motor</h5>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    </div>
                </div>
                
                <div class="card-body">
                    @if ($datos_motor->count() > 0)
                        {{-- Contenedor del Canvas --}}
                        <div class="chart-responsive">
                            <canvas id="motorPieChart" style="height: 300px;"></canvas>
                        </div>
                        
                        {{-- Botón de ejemplo para descargar --}}
                        <div class="text-end mt-3">
                            <button id="btnImprimir2" class="btn btn-primary">
                                <i class="fas fa-file-pdf"></i> Descargar Reporte PDF
                            </button>
                        </div>
                    @else
                        <div class="alert alert-warning" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> No se encontraron datos para generar la gráfica por motor.
                        </div>
                    @endif
                </div>
            </div>
        </div>
        

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



<script src="{{asset('js/loadDatatable.js')}}"></script>

@endsection

@section('footer')
@include('layouts.footer')
@endsection