@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'D.I.I')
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
    <form method="post" id="form-ams">
        @csrf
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
                <h3 class="card-title font-weight-bold">Datos de la Sala </h3>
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
                        <select class="form-control link-secondary" name="id_sala" id="sala">
                            <option value="-1" disabled selected>Seleccione...</option>
                            <option value="6">Archivo y Correspondencia</option>
                            <option value="3">Fuero</option>
                            <option value="2">Negociación Colectiva</option>
                            <option value="1">Reclamos</option>
                            <option value="4">Registro de Organizaciones Sindicales</option>
                            <option value="7">Unidad Administrativa</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Cantidad de trabajadores activos<span class="requerido">*</span></div>
                        <input type="number" class="form-control link-secondary" placeholder="Ingrese..." name="cantidad_trabajadores" id="cantidad_trabajadores" value="">
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Promedio diario de usuarios atendidos<span class="requerido">*</span></div>
                        <input type="number" class="form-control link-secondary" placeholder="Ingrese..." name="promedio_usuarios" id="promedio_usuarios" value="">
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Tipo de tramites o servicios que presta<span class="requerido">*</span></div>
                        <select class="form-control link-secondary" name="" id="">
                            <option value="-1" disabled selected>Seleccione...</option>
                            <option value="6">Archivo y Correspondencia</option>
                            <option value="3">Inamovilidad</option>
                        </select>
                    </div>
                </div>
                <!--  <div class="row d-flex align-items-end mb-5 fs-6">
                    <div class="col-md-12">
                        <div class="link-secondary">Especifique<span class="requerido">*</span></div>
                        <input type="text" class="form-control link-secondary" placeholder="Ingrese..." name="" id="" value="">
                    </div>
                </div> -->
            </div>
            <!-- /.card-body -->
        </div>


        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Talento Humano</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                </div>
            </div>

            <div class="card-body p-4">

                <!-- SECCIÓN 1: Preguntas iniciales en dos columnas -->
                <div class="row row-cols-2 g-4 mb-4">
                    <!-- Personal suficiente -->
                    <div class="col d-flex justify-content-end align-items-center">
                        <div class="link-secondary text-end">Personal suficiente para la carga de trabajo<span class="requerido">*</span></div>
                    </div>
                    <div class="col d-flex align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="personal_suficiente" id="persSi" value="option1">
                            <label class="form-check-label link-secondary" for="persSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="personal_suficiente" id="persNo" value="option2">
                            <label class="form-check-label link-secondary" for="persNo">No</label>
                        </div>
                    </div>

                    <!-- Necesidad de contratación -->
                    <div class="col d-flex justify-content-end align-items-center">
                        <div class="link-secondary text-end">Necesidad de contratación adicional<span class="requerido">*</span></div>
                    </div>
                    <div class="col d-flex align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="necesidad_contratacion" id="contSi" value="option1">
                            <label class="form-check-label link-secondary" for="contSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="necesidad_contratacion" id="contNo" value="option2">
                            <label class="form-check-label link-secondary" for="contNo">No</label>
                        </div>
                    </div>
                </div>

                <!-- SECCIÓN 2: Bloque central de agregar cargo (Destacado) -->
                <div class="row py-4 mb-4">
                    <div class="col-md-8">
                        <div class="text-secondary">¿Qué cargo?</div>
                        <select name="cargo_temp" class="form-control link-secondary">
                            <option value="">Seleccione un cargo...</option>
                            <option value="1">Analista de Sistemas</option>
                            <option value="2">Desarrollador</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="text-secondary">¿Cuántos?</div>
                        <input class="form-control link-secondary" type="number" placeholder="0">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary mt-3">Agregar</button>
                    </div>
                </div>

                <!-- SECCIÓN 3: Tabla de visualización normal -->
                <div class="table-responsive" style="min-width: 325px;">
                    <table class="table table-bordered table-striped table-hover p-2" id="myTable" style="min-width: 320px">
                        <thead class="table-primary">
                            <tr>
                                <th>Cargo Requerido</th>
                                <th class="text-center" style="width: 100px;">Cantidad</th>
                                <th class="text-center" style="width: 200px;">Acción</th>
                            </tr>
                        </thead>
                        <tbody class="link-secondary">
                            <tr>
                                <td class="align-middle px-4">Analista de Sistemas</td>
                                <td class="text-center">2</td>
                                <td class="text-center">
                                    <button class="btn btn-danger">Eliminar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <!-- SECCIÓN 4: Resto del formulario en dos columnas -->
                <div class="row row-cols-2 g-4">
                    <!-- Capacitación -->
                    <div class="col d-flex justify-content-end align-items-start">
                        <div class="link-secondary text-end mt-1">Necesidad de capacitación<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="necesidad_capacitacion" id="radioSi" value="Si" onclick="toggleCapacitacion()">
                            <label class="form-check-label link-secondary" for="radioSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="necesidad_capacitacion" id="radioNo" value="No" onclick="toggleCapacitacion()" checked>
                            <label class="form-check-label link-secondary" for="radioNo">No</label>
                        </div>
                        <div id="contenedor-nivel" class="mt-2" style="display: none;">
                            <select name="nivel_capacitacion" id="nivel_capacitacion" class="form-select link-secondary w-75">
                                <option value="">Seleccione Nivel...</option>
                                <option value="tecnico">Técnico</option>
                                <option value="universitario">Universitario</option>
                            </select>
                        </div>
                    </div>

                    <!-- Formación -->
                    <!-- <div class="col d-flex justify-content-end align-items-start">
                        <div class="link-secondary text-end mt-1">Áreas donde se requiere formación<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="formacion" id="formSi" value="option1">
                            <label class="form-check-label link-secondary" for="formSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="formacion" id="formNo" value="option2">
                            <label class="form-check-label link-secondary" for="formNo">No</label>
                        </div>
                        <input class="form-control link-secondary mt-2 w-75" type="text" placeholder="¿Cuáles áreas?">
                    </div> -->

                    <!-- Sobrecarga -->
                    <div class="col d-flex justify-content-end align-items-center">
                        <div class="link-secondary text-end">Sobrecarga laboral<span class="requerido">*</span></div>
                    </div>
                    <div class="col d-flex align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sobrecarga" id="sobreSi" value="option1">
                            <label class="form-check-label link-secondary" for="sobreSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sobrecarga" id="sobreNo" value="option2">
                            <label class="form-check-label link-secondary" for="sobreNo">No</label>
                        </div>
                    </div>

                    <!-- Ausencias -->
                    <div class="col d-flex justify-content-end align-items-center">
                        <div class="link-secondary text-end">Ausencias frecuentes por falta de personal<span class="requerido">*</span></div>
                    </div>
                    <div class="col d-flex align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ausencias" id="ausSi" value="option1">
                            <label class="form-check-label link-secondary" for="ausSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ausencias" id="ausNo" value="option2">
                            <label class="form-check-label link-secondary" for="ausNo">No</label>
                        </div>
                    </div>
                </div>

                <!-- Botón Enviar -->
                <div class="row justify-content-center mt-5">
                    <div class="col-md-2 text-center">
                        <a href="{{route('vista-inicio')}}" class="btn btn-primary">Enviar</a>
                    </div>
                </div>
            </div>
        </div>

        <script src="{{asset('js/loadDatatable.js')}}"></script>

        <div id="toast-container" class="position-fixed bottom-0 end-0 p-3 fw-bold" style="z-index: 1100"></div>


        <script>
            // const urlBaseEmpresa = "{{ url('cnconstituyente/getCompany') }}";
            const urlBasePersona = "{{ url('aes/getVocero') }}";
            const urlBaseEntidadMotor = "{{ url('/aes/guardarRegistro') }}";

            function toggleCapacitacion() {
                // Obtenemos el elemento del radio "Si" y el contenedor del select
                const radioSi = document.getElementById("radioSi");
                const contenedorNivel = document.getElementById("contenedor-nivel");

                // Si el radio "Si" está marcado, mostramos el div, si no, lo ocultamos
                if (radioSi.checked) {
                    contenedorNivel.style.display = "inline-block";
                } else {
                    contenedorNivel.style.display = "none";
                }
            }
        </script>

        <script src="{{ asset('js/cnc/main.js') }}"></script>

        @endsection



        @section('footer')
        @include('layouts.footer')
        @endsection