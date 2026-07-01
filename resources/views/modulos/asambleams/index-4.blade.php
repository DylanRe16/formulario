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

    <div class="row">
        <div class="col-md-12 d-flex justify-content-between">
            <div class="link-secondary">
                <h4 class="font-weight-bold">Diagnóstico Institucional por Inspectoría</h4>
            </div>
            <div class="requerido fs-6 fw-normal">Campos obligatorios (*)</div>
        </div>
    </div>
    <form action="{{ route('inicio-4-formulario') }}" method="POST">
        @csrf


        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Requerimientos (Tecnología, Mobiliario, Material de Oficina...)</h3>
                <div class="card-tools">
                    <!-- This will cause the card to maximize when clicked -->
                    <!--  <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>-->
                    <!-- This wil8"l cause the card to collapse when clicked -->
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    <!-- This will cause the card to be removed when clicked -->
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>-->
                </div>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body p-3">

                <div class="row row-cols-2 fs-6">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Mobiliario suficiente<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="contenedor_estado" type="radio" name="mobiliario" id="mobSi" value="1" @checked(old('mobiliario')=='1' )>
                            <label class="form-check-label link-secondary" for="mobSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="contenedor_estado" type="radio" name="mobiliario" id="mobNo" value="0" @checked(old('mobiliario')=='0' )>
                            <label class="form-check-label link-secondary" for="mobNo">No</label>
                        </div>
                    </div>
                </div>

                <div id="contenedor_estado" class="d-none">
                    <div class="row row-cols-2 mb-2 fs-6">
                        <div class="col d-flex justify-content-end align-items-center">
                            <div class="link-secondary">¿En buen estado?<span class="requerido">*</span></div>
                        </div>
                        <div class="col d-flex align-items-center">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input control-toggle" data-target="contenedor_cuantos" type="radio" name="buen_mobiliario" id="estadoSi" value="1" @checked(old('mobiliario')=='1' )>
                                <label class="form-check-label link-secondary" for="estadoSi">Si</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input control-toggle" data-target="contenedor_cuantos" type="radio" name="buen_mobiliario" id="estadoNo" value="0" @checked(old('mobiliario')=='0' )>
                                <label class="form-check-label link-secondary" for="estadoNo">No</label>
                            </div>

                            <div id="contenedor_cuantos" class="d-none">
                                <input type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" class="form-control" style="width: 120px;" placeholder="¿Cuántos?" name="buen_cuantos_mobiliario">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-cols-2 fs-6">

                    <div class="col d-flex justify-content-end mb-2">
                        <div class="link-secondary">Acceso a internet<span class="requerido">*</span>
                        </div>
                    </div>

                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="condicion_internet" type="radio" name="internet" id="inlineRadio1" value="1" @checked(old('internet')=='1' )>
                            <label class="form-check-label link-secondary" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="condicion_internet" type="radio" name="internet" id="inlineRadio2" value="0" @checked(old('internet')=='0' )>
                            <label class="form-check-label link-secondary" for="inlineRadio2">No</label>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="condicion_internet" style="width: 37%; padding-left:0;">
                            <div class="col-md-12">
                                <!--   <div class="link-secondary">Velocidad<span class="requerido">*</span></div> -->
                                <select class="form-control link-secondary" name="condicion_internet" id="">
                                    <option value="">Condición...</option>
                                    <option value="1">Bueno</option>
                                    <option value="2">Regular</option>
                                    <option value="3">Malo</option>
                                </select>
                                @error('')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>



                    <div class="col d-flex justify-content-end align-items-center mb-2">
                        <div class="link-secondary">Impresoras operativas<span class="requerido">*</span></div>
                    </div>

                    <div class="col ">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="impresora" type="radio" name="impresoras" id="impSi" value="1" @checked(old('impresoras')=='1' )>
                            <label class="form-check-label link-secondary" for="impSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="impresora" type="radio" name="impresoras" id="impNo" value="0" @checked(old('impresoras')=='0' )>
                            <label class="form-check-label link-secondary" for="impNo">No</label>
                        </div>

                        <div id="impresora" class="form-check form-check-inline d-none d-flex align-items-center">
                            <div class="col-md-5">
                                <input type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" class="form-control" placeholder="¿Cuántos?" name="cuanta_impresora">
                            </div>
                            <div class="col-md-7">
                                <select class="form-select link-secondary" name="condicion_impresora">
                                    <option value="">Condición</option>
                                    <option value="1">Bueno</option>
                                    <option value="2">Regular</option>
                                    <option value="3">Malo</option>
                                </select>
                            </div>
                        </div>
                    </div>


                    <div class="col d-flex justify-content-end mb-2">
                        <div class="link-secondary">Escáneres<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="cont_escaner" type="radio" name="escaneres" id="inlineRadio1" value="1" @checked(old('escaneres')=='1' )>
                            <label class="form-check-label link-secondary" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="cont_escaner" type="radio" name="escaneres" id="inlineRadio2" value="0" @checked(old('escaneres')=='0' )>
                            <label class="form-check-label link-secondary" for="inlineRadio2">No</label>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="cont_escaner">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cuantos_escaneres" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end mb-2">
                        <div class="link-secondary">Teléfonos Institucionales de extensión<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="cont_telefono" type="radio" name="telefonos" id="inlineRadio1" value="1" @checked(old('telefonos')=='1' )>
                            <label class="form-check-label link-secondary" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="cont_telefono" type="radio" name="telefonos" id="inlineRadio2" value="0" @checked(old('telefonos')=='0' )>
                            <label class="form-check-label link-secondary" for="inlineRadio2">No</label>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="cont_telefono">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cuantos_telefonos" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row row-cols-2 mb-3 fs-6">
                    <div class="col d-flex justify-content-end align-items-center">
                        <div class="link-secondary">¿Cuenta con equipos de computación?<span class="requerido">*</span></div>
                    </div>

                    <div class="col d-flex align-items-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="contenedor_computacion" type="radio" name="computacion" id="compSi" value="1" @checked(old('computacion')=='1' )>
                            <label class="form-check-label link-secondary" for="compSi">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="contenedor_computacion" type="radio" name="computacion" id="compNo" value="0" @checked(old('computacion')=='0' )>
                            <label class="form-check-label link-secondary" for="compNo">No</label>
                        </div>
                    </div>
                </div>

                <div id="contenedor_computacion" class="d-none">
                    <div class="row mb-3 justify-content-end">
                        <div class="col-md-3">
                            <select class="form-select link-secondary" name="condicion_computacion">
                                <option value="">Condición...</option>
                                <option value="1">Bueno</option>
                                <option value="2">Regular</option>
                                <option value="3">Deficiente</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" class="form-control" placeholder="¿Cuántos?" name="cuantos_computacion">
                        </div>
                        
                    </div>

                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">

                <!-- <div class="link-secondary">¿Con que bienes cuenta su oficina?</div> -->
                <div class="row d-flex align-items-end mb-3 fs-6">
                    <div class="col-md-12">
                        <div class="link-secondary">¿Cuál considera usted es la principal necesidad de su oficina?<span class="requerido">*</span></div>
                        <hr>

                        <div class="link-secondary">Material de Oficina<spam class="requerido">*</span></div>
                        @error('material_oficina1')
                        <small class="text-danger">{{$message}}</small>
                        @enderror

                        <div class="row row-cols-2">

                            <div class="col d-flex justify-content-end">
                                <div class="link-secondary">Resma de papel</div>
                            </div>
                            <div class="col">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input toggle-trigger" data-target="resma_papel" type="checkbox" name="material_oficina1" value="1" id="defaultCheck1" @checked(old('material_oficina1'))>
                                </div>
                                <div class="row form-check form-check-inline d-none" id="resma_papel">
                                    <div class="col-md-8">
                                        <input class="form-control link-secondary" name="cantidad_oficina1" value="{{ old('cantidad_oficina1') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                        @error('cantidad_oficina1')
                                        <small class="text-danger">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <div class="link-secondary">Bolígrafos</div>
                            </div>
                            <div class="col">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input toggle-trigger" data-target="boligrafos" type="checkbox" name="material_oficina2" value="2" id="defaultCheck1" @checked(old('material_oficina2'))>
                                </div>
                                <div class="row form-check form-check-inline d-none" id="boligrafos">
                                    <div class="col-md-8">
                                        <input class="form-control link-secondary" name="cantidad_oficina2" value="{{ old('cantidad_oficina2') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                        @error('cantidad_oficina2')
                                        <small class="text-danger">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="col d-flex justify-content-end">
                                <div class="link-secondary">Block</div>
                            </div>
                            <div class="col">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input toggle-trigger" data-target="block" type="checkbox" name="material_oficina3" value="3" id="defaultCheck1" @checked(old('material_oficina3'))>
                                </div>
                                <div class="row form-check form-check-inline d-none" id="block">
                                    <div class="col-md-8">
                                        <input class="form-control link-secondary" name="cantidad_oficina3" value="{{ old('cantidad_oficina3') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                        @error('cantidad_oficina3')
                                        <small class="text-danger">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <div class="link-secondary">Carpetas</div>
                            </div>
                            <div class="col">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input toggle-trigger" data-target="carpetas" type="checkbox" name="material_oficina4" value="4" id="defaultCheck1" @checked(old('material_oficina4'))>
                                </div>
                                <div class="row form-check form-check-inline d-none" id="carpetas">
                                    <div class="col-md-8">
                                        <input class="form-control link-secondary" name="cantidad_oficina4" value="{{ old('cantidad_oficina4') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                        @error('cantidad_oficina4')
                                        <small class="text-danger">{{$message}}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col d-flex justify-content-end">
                                <div class="link-secondary">Otros</div>
                            </div>
                            <div class="col">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input toggle-trigger" data-target="contenedor_material_oficina" type="checkbox" name="material_oficina5" value="17" id="checkOtros" @checked(old('material_oficina5'))>
                                    @error('material_oficina_json')
                                    <small class="text-danger">{{$message}}</small>
                                    @enderror
                                </div>
                            </div>

                        </div>
                    </div>

                    <div id="contenedor_material_oficina" class="d-none contenedor-dinamico">
                        <div class="row justify-content-end mb-4">
                            <div class="col-md-3">
                                <div class="link-secondary">¿Cuáles?</div>
                                <input type="text" class="form-control input-desc" placeholder="Ingrese...">
                            </div>
                            <div class="col-md-2">
                                <div class="link-secondary">¿Cuántos?</div>
                                <input type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" class="form-control input-cant" placeholder="Cantidad">
                            </div>
                            <input type="hidden" class="json-storage" name="material_oficina_json" id="material_oficina_json" value="{{ old('material_oficina_json') }}">

                            <div class="col-md-1">
                                <button type="button" class="btn btn-primary mt-4 btn-agregar" data-target="contenedor_material_oficina">Agregar</button>
                            </div>
                        </div>

                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Descripción</th>
                                                <th>Cantidad</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody class="tbody-dinamico">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECCIÓN 3: Tabla de visualización normal -->

                </div> 
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="link-secondary">¿Cuál considera usted es la principal necesidad de su oficina?<span class="requerido">*</span></div>
                        <hr>
                <div class="link-secondary">Equipamiento de Oficina<spam class="requerido">*</span></div>
                @error('equipamiento_oficina1')
                <small class="text-danger">{{$message}}</small>
                @enderror
                <div class="row row-cols-2">

                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Sillas</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="sillas" type="checkbox" name="equipamiento_oficina1" value="5" id="defaultCheck1" @checked(old('equipamiento_oficina1'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="sillas">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipamiento_oficina1" value="{{ old('cantidad_equipamiento_oficina1') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipamiento_oficina1')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Escritorios</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="escritorios" type="checkbox" value="6" id="defaultCheck1" name="equipamiento_oficina2" @checked(old('equipamiento_oficina2'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="escritorios">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipamiento_oficina2" value="{{ old('cantidad_equipamiento_oficina2') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipamiento_oficina2')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Archivadores</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="archivadores" type="checkbox" value="7" id="defaultCheck1" name="equipamiento_oficina3" @checked(old('equipamiento_oficina3'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="archivadores">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipamiento_oficina3" value="{{ old('cantidad_equipamiento_oficina3') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipamiento_oficina3')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Estantes</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="estantes" type="checkbox" value="8" id="defaultCheck1" name="equipamiento_oficina4" @checked(old('equipamiento_oficina4'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="estantes">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipamiento_oficina4" value="{{ old('cantidad_equipamiento_oficina4') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipamiento_oficina4')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Pizarra acrílica</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="pizarra_acrilica" type="checkbox" value="9" id="defaultCheck1" name="equipamiento_oficina5" @checked(old('equipamiento_oficina5'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="pizarra_acrilica">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipamiento_oficina5" value="{{ old('cantidad_equipamiento_oficina5') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipamiento_oficina5')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>



                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Otros</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="contenedor_equipamiento_oficina" value="18" type="checkbox" id="checkOtros" name="equipamiento_oficina6" @checked(old('equipamiento_oficina6'))>
                            @error('equipamiento_oficina_json')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                    </div>

                </div>

                <div id="contenedor_equipamiento_oficina" class="d-none contenedor-dinamico">
                    <div class="row justify-content-end mb-4">
                        <div class="col-md-3">
                            <div class="link-secondary">¿Cuáles?</div>
                            <input type="text" class="form-control input-desc" name="descripcion_otros_equipamiento_oficina" placeholder="Ingrese...">
                        </div>
                        <div class="col-md-2">
                            <div class="link-secondary">¿Cuántos?</div>
                            <input type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" class="form-control input-cant" name="cantidad_otros_equipamiento_oficina" placeholder="Cantidad">
                        </div>
                        <input type="hidden" class="json-storage" name="equipamiento_oficina_json" id="equipamiento_oficina_json" value="{{ old('equipamiento_oficina_json') }}">

                        <div class="col-md-1">
                            <button type="button" class="btn btn-primary mt-4 btn-agregar" data-target="contenedor_equipamiento_oficina">Agregar</button>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Descripción</th>
                                            <th>Cantidad</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tbody-dinamico">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="link-secondary">¿Cuál considera usted es la principal necesidad de su oficina?<span class="requerido">*</span></div>
                        <hr>
                <div class="link-secondary">Electrodomésticos<spam class="requerido">*</span></div>
                @error('electrodomestico1')
                <small class="text-danger">{{$message}}</small>
                @enderror
                <div class="row row-cols-2">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Microondas</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="microondas" type="checkbox" value="10" id="defaultCheck1" name="electrodomestico1" @checked(old('electrodomestico1'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="microondas">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_electrodomestico1" value="{{ old('cantidad_electrodomestico1') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_electrodomestico1')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Cafetera</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="cafetera" type="checkbox" value="11" id="defaultCheck1" name="electrodomestico2" @checked(old('electrodomestico2'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="cafetera">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_electrodomestico2" value="{{ old('cantidad_electrodomestico2') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_electrodomestico2')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Otros</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="contenedor_electrodomestico" type="checkbox" value="19" id="checkOtros" name="electrodomestico3" @checked(old('electrodomestico3'))>
                            @error('electrodomestico3')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                    </div>

                </div>
                <div id="contenedor_electrodomestico" class="d-none contenedor-dinamico">
                    <div class="row justify-content-end mb-4">
                        <div class="col-md-3">
                            <div class="link-secondary">¿Cuáles?</div>
                            <input type="text" class="form-control input-desc" placeholder="Ingrese..." name="descripcion_electrodomestico" value="{{ old('descripcion_electrodomestico') }}" id="">
                        </div>
                        <div class="col-md-2">
                            <div class="link-secondary">¿Cuántos?</div>
                            <input type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" class="form-control input-cant" placeholder="Cantidad" name="cantidad_electrodomestico" value="{{ old('cantidad_electrodomestico') }}" id="">
                        </div>
                        <input type="hidden" class="json-storage" name="electrodomestico_json" id="electrodomesticos_json" value="{{ old('electrodomestico_json') }}">
                        <div class="col-md-1">

                            <button type="button" class="btn btn-primary mt-4 btn-agregar" data-target="contenedor_electrodomestico">Agregar</button>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Descripción</th>
                                            <th>Cantidad</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tbody-dinamico"></tbody>
                                </table>
                                @error('mobiliario_json') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="link-secondary">¿Cuál considera usted es la principal necesidad de su oficina?<span class="requerido">*</span></div>
                        <hr>
                <div class="link-secondary">Equipos Tecnológicos<spam class="requerido">*</span></div>
                @error('equipo_tecnologico1')
                <small class="text-danger">{{$message}}</small>
                @enderror
                <div class="row row-cols-2">

                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Computadoras</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="computadora" type="checkbox" value="12" id="defaultCheck1" name="equipo_tecnologico1" @checked(old('equipo_tecnologico1'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="computadora">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipo_tecnologico1" value="{{ old('cantidad_equipo_tecnologico1') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipo_tecnologico1')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Router</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="router" type="checkbox" value="13" id="defaultCheck1" name="equipo_tecnologico2" @checked(old('equipo_tecnologico2'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="router">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipo_tecnologico2" value="{{ old('cantidad_equipo_tecnologico2') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipo_tecnologico2')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Impresora</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="impresoras" type="checkbox" value="14" id="defaultCheck1" name="equipo_tecnologico3" @checked(old('equipo_tecnologico3'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="impresoras">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipo_tecnologico3" value="{{ old('cantidad_equipo_tecnologico3') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipo_tecnologico3')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Escáneres</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="escaneres" type="checkbox" value="15" id="defaultCheck1" name="equipo_tecnologico4" @checked(old('equipo_tecnologico4'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="escaneres">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipo_tecnologico4" value="{{ old('cantidad_equipo_tecnologico4') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipo_tecnologico4')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Teléfono (extensión)</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="telefono_extension" type="checkbox" value="16" id="defaultCheck1" name="equipo_tecnologico5" @checked(old('equipo_tecnologico5'))>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="telefono_extension">
                            <div class="col-md-8">
                                <input class="form-control link-secondary" name="cantidad_equipo_tecnologico5" value="{{ old('cantidad_equipo_tecnologico5') }}" id="" type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" placeholder="¿Cuántos?">
                                @error('cantidad_equipo_tecnologico5')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>


                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Otros</div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input toggle-trigger" data-target="contenedor_equipos_tecnologicos" type="checkbox" value="20" id="checkOtros" name="equipo_tecnologico6" @checked(old('equipo_tecnologico6'))>
                            @error('equipo_tecnologico6')
                            <small class="text-danger">{{$message}}</small>
                            @enderror
                        </div>
                    </div>



                </div>
                <div id="contenedor_equipos_tecnologicos" class="d-none contenedor-dinamico">
                    <div class="row justify-content-end mb-4">
                        <div class="col-md-3">
                            <div class="link-secondary">¿Cuáles?</div>
                            <input type="text" class="form-control input-desc" placeholder="Ingrese..." name="descripcion_equipos_tecnologicos" value="{{ old('descripcion_equipos_tecnologicos') }}">
                        </div>
                        <div class="col-md-2">
                            <div class="link-secondary">¿Cuántos?</div>
                            <input type="number" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" class="form-control input-cant" placeholder="Cantidad" name="cantidad_equipos_tecnologicos" value="{{ old('cantidad_equipos_tecnologicos') }}">
                        </div>
                        <input type="hidden" name="equipos_json" class="json-storage" value="{{ old('equipos_json') }}">
                        <div class="col-md-1">
                            <button type="button" class="btn btn-primary mt-4 btn-agregar" data-target="contenedor_equipos_tecnologicos" id="btn-agregar-equipo">Agregar</button>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="tabla-equipos">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>Descripción</th>
                                            <th>Cantidad</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tbody-dinamico">
                                    </tbody>
                                </table>
                                @error('equipos_json') <small class="text-danger">{{ $message }}</small> @enderror

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // 1. Buscamos todos los contenedores
                const contenedores = document.querySelectorAll('.contenedor-dinamico');

                contenedores.forEach(container => {
                    // 2. Verificamos que el contenedor realmente exista antes de buscar hijos
                    if (!container) return;

                    const storage = container.querySelector('.json-storage');

                    // 3. Verificamos que el input 'json-storage' exista dentro de este contenedor
                    if (storage && storage.value) {
                        const data = JSON.parse(storage.value);
                        renderizar(container, data); // <--- Aquí ocurre la magia
                    }
                });
            });

            document.addEventListener('click', (e) => {
                if (!e.target.classList.contains('btn-agregar')) return;

                const container = document.getElementById(e.target.dataset.target);
                const desc = container.querySelector('.input-desc').value;
                const cant = container.querySelector('.input-cant').value;

                if (!desc || !cant) return alert("Completa los campos");

                const storage = container.querySelector('input[type="hidden"]');
                let data = storage.value ? JSON.parse(storage.value) : [];

                data.push({
                    desc,
                    cant
                });
                storage.value = JSON.stringify(data);

                renderizar(container, data);
                container.querySelector('.input-desc').value = "";
                container.querySelector('.input-cant').value = "";
            });

            function renderizar(container, data) {
                const tbody = container.querySelector('.tbody-dinamico');
                tbody.innerHTML = "";
                data.forEach((item, index) => {
                    tbody.innerHTML += `
            <tr>
                <td>${item.desc}</td>
                <td>${item.cant}</td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="eliminar('${container.id}', ${index})">Eliminar</button></td>
            </tr>`;
                });
            }

            function eliminar(containerId, index) {
                const container = document.getElementById(containerId);
                const storage = container.querySelector('input[type="hidden"]');
                let data = JSON.parse(storage.value);

                data.splice(index, 1);
                storage.value = JSON.stringify(data);
                renderizar(container, data);
            }
        </script>
        <!--  <div class="row d-flex align-items-end mb-4 fs-6">
                    <div class="col-md-12">
                        <div class="link-secondary">¿Cuál considera usted la solución al problema de electricidad?<span class="requerido">*</span></div>

                        <input type="text" class="form-control" placeholder="Ingrese...">
                    </div>

                </div> -->
        <div class="row d-flex justify-content-center mb-3 mt-5 fs-6">
            <div class="col-md-2 text-center">
                <!-- Quitamos el <a> y agregamos los atributos del modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalConfirmacion">
                    Enviar
                </button>
            </div>
        </div>
        </div>
        <!-- /.card-body -->
        </div>
        <div class="modal fade" id="modalConfirmacion" tabindex="-1" aria-labelledby="modalConfirmacionLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="modalConfirmacionLabel">Confirmación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center py-4">
                        <i class="bi bi-exclamation-triangle text-warning fs-1 d-block mb-3"></i>
                        <p class="fs-5">¿Estás seguro de enviar el diagnóstico?</p>
                        <p class="text-secondary small">Esta información <strong>no se puede editar</strong> luego de enviar.</p>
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
<script src="{{asset('js/loadDatatable.js')}}"></script>

@endsection
@section('footer')
@include('layouts.footer')
@endsection