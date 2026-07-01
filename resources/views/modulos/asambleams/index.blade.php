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

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">Responsable del Diagnóstico</h3>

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
            <form action="{{ route('inicio-buscar-responsable') }}" method="post">
                <div class="row fs-6 d-flex align-items-end mb-4">
                    @csrf

                    <div class="col-md-3"></div>
                    <div class="col-md-2">
                        <div class="link-secondary">Tipo de documento<span class="text-danger">*</span></div>

                        <select name="snacionalidad" id="snacionalidad" class="form-select link-secondary" disabled>

                            <option value="">Seleccione...</option>
                            <option value="V" @selected(old('snacionalidad', trim($persona->letra) ?? '') === 'V')>Venezolano</option>
                            <option value="E" @selected(old('snacionalidad', trim($persona->letra) ?? '') === 'E')>Extranjero</option>
                        </select>
                        @error('snacionalidad')
                        <small class="text-danger">{{$message}}</small>
                        @enderror

                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Nro. de documento<span class="text-danger">*</span></div>
                        <input tabindex="9" class="form-control solo-numeros" name="ndocumento" id="ndocumento" maxlength="11" onkeypress="return numbers(event);" pattern="[0-9]{6,11}" placeholder="Ingrese..." value="{{ old('ndocumento', $persona->numcedula ?? '') }}" disabled>
                        @error('ndocumento')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <!-- <div class="col-md-2" style="display: flex; align-items: center; justify-content: center;">
                        <button type="submit" class="btn btn-primary" id="btn-buscar">Buscar</button>
                    </div> -->

                </div>
            </form>
            <form action="{{ route('inicio-guardar') }}" method="post">
                <input type="text" class="form-control" value="{{ old('cedula', $persona->numcedula ?? '') }}" name="cedula" hidden>
                <input type="text" class="form-control" value="{{ old('nacionalidad', trim($persona->letra) ?? '') }}" name="nacionalidad" hidden>

                <div class="row fs-6 d-flex align-items-end mb-4">
                    <div class="col-md-3">
                        <div class="link-secondary">Primer nombre<span class="text-danger">*</span></div>
                        <input type="text" class="form-control" value="{{ old('primer_nombre', $persona->primer_nombre ?? '') }}" id="primer_nombre" disabled>
                        <input type="text" class="form-control" value="{{ old('primer_nombre', $persona->primer_nombre ?? '') }}" name="primer_nombre" hidden>
                        @error('primer_nombre')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Segundo nombre</div>
                        <input type="text" class="form-control" value="{{ old('segundo_nombre', $persona->segundo_nombre ?? '') }}" id="segundo_nombre" disabled>
                        <input type="text" class="form-control" value="{{ old('segundo_nombre', $persona->segundo_nombre ?? '') }}" name="segundo_nombre" hidden>
                        @error('segundo_nombre')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Primer apellido<span class="text-danger">*</span></div>
                        <input type="text" class="form-control" value="{{ old('primer_apellido', $persona->primer_apellido ?? '') }}" id="primer_apellido" disabled>
                        <input type="text" class="form-control" value="{{ old('primer_apellido', $persona->primer_apellido ?? '') }}" name="primer_apellido" hidden>
                        @error('primer_apellido')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <div class="link-secondary">Segundo apellido</div>
                        <input type="text" class="form-control" value="{{ old('segundo_apellido', $persona->segundo_apellido ?? '') }}" id="segundo_apellido" disabled>
                        <input type="text" class="form-control" value="{{ old('segundo_apellido', $persona->segundo_apellido ?? '') }}" name="segundo_apellido" hidden>
                        @error('segundo_apellido')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                </div>
                <div class="row fs-6 d-flex align-items-end mb-4">
                    <div class="col-md-4">
                        <div class="link-secondary">Teléfono de contacto<span class="text-danger">*</span></div>
                        <div class="row">
                            <div class="col-md-4">
                                <select name="ncodigo_telfmovil" id="ncodigo_telfmovil" class="form-control link-secondary">
                                    <option value="">Seleccione...</option>
                                    @foreach($cod_moviles as $cod_movil)
                                    <option value="{{$cod_movil->ncodigo}}" @selected(old('ncodigo_telfmovil'))>
                                        0{{$cod_movil->ncodigo}}
                                    </option>
                                    @endforeach
                                </select>
                                @error('ncodigo_telfmovil')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>

                            <div class="col-md-8">
                                <input type="text" name="nnumero_telfmovil" oninput="this.value = this.value.replace(/[^0-9]/g, '')" id="nnumero_telfmovil" class="form-control num_tlf" placeholder="Ingrese..." maxlength="7" value="{{ old('nnumero_telfmovil', $user->nnumero_telfmovil ?? '') }}">
                                @error('nnumero_telfmovil')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Correo electrónico<span class="text-danger">*</span></div>
                        <input type="text" class="form-control" name="correo_electronico" placeholder="Ingrese..."
                            value="{{old('correo_electronico')}}">
                        @error('correo_electronico')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Confirmación del correo electrónico<span class="text-danger">*</span></div>
                        <input type="text" class="form-control" name="confirmar_correo_electronico" placeholder="Ingrese..."
                            value="{{old('confirmar_correo_electronico')}}">
                        @error('confirmar_correo_electronico')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                </div>
        </div>
    </div>
    @csrf

    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">Infraestructura Física de la Sede</h3>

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
                    <div class="link-secondary">Dirección<span class="requerido">*</span></div>
                    <input type="text" class="form-control link-secondary" placeholder="Ingrese..." name="direccion" id="" value="{{old('direccion')}}">
                    @error('direccion')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>
            <div class="row d-flex justify-content-center mb-3 fs-6">
                <div class="col-md-3">
                    <div class="link-secondary">Condición<span class="requerido">*</span></div>
                    <select class="form-control link-secondary" name="condicion" id="condicion">
                        <option value="-1" disabled @selected(old('condicion')==null)>Seleccione...</option>
                        <option value="1" @selected(old('condicion')=='1' )>Propia</option>
                        <option value="2" @selected(old('condicion')=='2' )>Alquilada</option>
                        <option value="3" @selected(old('condicion')=='3' )>Comodato</option>
                    </select>
                    @error('condicion')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>

                <div class="col-md-3">
                    <div class="link-secondary">Tipología<span class="requerido">*</span></div>
                    <select class="form-control link-secondary" name="tipologia" id="tipo_sede" onchange="toggleEspecifique()">
                        <option value="-1" disabled @selected(old('tipologia')==null)>Seleccione...</option>
                        @foreach($tipologia as $tipo)
                        <option value="{{$tipo->id_tipologia}}" @selected(old('tipologia')==$tipo->id_tipologia )>{{$tipo->sdescripcion}}</option>
                        @endforeach
                    </select>
                    @error('tipologia')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6 d-none" id="contenedor-especifique">
                    <div class="link-secondary">Especifique</div>
                    <input type="text" class="form-control" name="especifique_tipologia" placeholder="Ingrese..." id="input-especifique" value="{{old('especifique_tipologia')}}">
                    @error('especifique_tipologia')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>
            <script>
                function toggleEspecifique() {
                    const select = document.getElementById('tipo_sede');
                    const contenedor = document.getElementById('contenedor-especifique');
                    const input = document.getElementById('input-especifique');

                    // Si el valor seleccionado es '6' (Otro)
                    if (select.value === '6') {
                        contenedor.classList.remove('d-none');
                    } else {
                        contenedor.classList.add('d-none');
                        input.value = ''; // Limpiamos si no está seleccionado "Otro"
                    }
                }

                // Al cargar, verificar el estado inicial
                document.addEventListener('DOMContentLoaded', function() {
                    const select = document.getElementById('tipo_sede');
                    if (select.value === '6') {
                        document.getElementById('contenedor-especifique').classList.remove('d-none');
                    }
                });
            </script>
            <div class="row d-flex justify-content-center mb-3 fs-6">
                <div class="col-md-3" id="contenedor-area">
                    <div class="link-secondary">Área estimada (m2)<span class="requerido">*</span></div>
                    <input type="number" class="form-control solo-numeros" placeholder="Ingrese..." name="area_cubica" value="{{old('area_cubica')}}">
                    @error('area_cubica')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>

                <div class="col-md-3" id="contenedor-estado">
                    <div class="link-secondary">Estado actual</div>
                    <select class="form-control link-secondary" name="estado_area" id="select_estado" onchange="actualizarLayout()">
                        <option value="-1" disabled @selected(old('estado_area')==null)>Seleccione...</option>
                        <option value="1" @selected(old('estado_area')=='1' )>Bueno</option>
                        <option value="2" @selected(old('estado_area')=='2' )>Regular</option>
                        <option value="3" @selected(old('estado_area')=='3' )>Malo</option>
                        <option value="4" @selected(old('estado_area')=='4' )>Otro</option>
                    </select>
                    @error('estado_area')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>

                <div class="col-md-6 d-none" id="contenedor-especifique-estado">
                    <div class="link-secondary">Especifique<span class="requerido">*</span></div>
                    <input type="text" class="form-control" placeholder="Ingrese..." name="especifique_area" id="input-especifique-estado" value="{{old('especifique_area')}}">
                    @error('especifique_area')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    <script>
        function actualizarLayout() {
            const select = document.getElementById('select_estado');
            const contEspecifique = document.getElementById('contenedor-especifique-estado');
            const inputEspecifique = document.getElementById('input-especifique-estado');

            if (select.value === '4') {
                // Mostrar campo "Especifique"
                contEspecifique.classList.remove('d-none');
            } else {
                // Ocultar campo y limpiar valor
                contEspecifique.classList.add('d-none');
                inputEspecifique.value = '';
            }
        }

        // Al cargar, verificar si debe estar visible (por ejemplo, si hubo error de validación)
        document.addEventListener('DOMContentLoaded', function() {
            // Si el valor ya es '4', aseguramos que esté visible al cargar
            const select = document.getElementById('select_estado');
            if (select.value === '4') {
                document.getElementById('contenedor-especifique-estado').classList.remove('d-none');
            }
        });
    </script>
    <div class="card">
        <div class="card-body">

            <div class="row d-flex align-items-end mb-3 fs-6">
                <div class="col-md-12">

                    <div class="link-secondary">Condiciones estructurales visibles<spam class="requerido">*</span></div>
                    <hr>
                    @error('patologia1')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                    <div class="row row-cols-2">

                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Fisuras/grietas en columnas o vigas</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input opcion-patologia" type="checkbox" name="patologia1" value="1" id="patologia1" {{ old('patologia1') == '1' ? 'checked' : '' }}>

                            </div>

                        </div>
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Asentamientos en losas o pisos</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input opcion-patologia" type="checkbox" name="patologia2" value="1" id="patologia2" @checked(old('patologia2')=='1' )>

                            </div>

                        </div>

                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Corrosión o acero expuesto</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input opcion-patologia" type="checkbox" name="patologia3" value="1" id="patologia3" @checked(old('patologia3')=='1' )>
                            </div>

                        </div>
                        

                        {{-- todo: ajustar logica en controlador --}}
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Todas las anteriores</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input todas-patologia" type="checkbox" name="" value="1" id="" >
                            </div>

                        </div>
     <script>
document.addEventListener('change', function(e) {
    const todos = document.querySelectorAll('.opcion-patologia');
    const todasCheckbox = document.querySelector('.todas-patologia');
    const ningunoCheckbox = document.querySelector('.ninguno-patologia');

    // --- LÓGICA: Si clickean "Ninguno visible" ---
    if (e.target.classList.contains('ninguno-patologia')) {
        if (e.target.checked) {
            // Desmarcar y deshabilitar todo lo demás
            todos.forEach(chk => { chk.checked = false; chk.disabled = true; });
            todasCheckbox.checked = false;
            todasCheckbox.disabled = true;
        } else {
            // Habilitar todo de nuevo
            todos.forEach(chk => { chk.disabled = false; });
            todasCheckbox.disabled = false;
        }
    }

    // --- LÓGICA: Si clickean "Todas las anteriores" ---
    else if (e.target.classList.contains('todas-patologia')) {
        if (e.target.checked) {
            todos.forEach(chk => { chk.checked = true; });
            ningunoCheckbox.checked = false;
            ningunoCheckbox.disabled = true;
        } else {
            ningunoCheckbox.disabled = false;
        }
    }

    // --- LÓGICA: Si clickean una individual ---
    else if (e.target.classList.contains('opcion-patologia')) {
        if (e.target.checked) {
            ningunoCheckbox.checked = false;
            ningunoCheckbox.disabled = true;
        } else {
            // Si desmarcan, verificamos si aún queda alguna marcada
            const algunaMarcada = Array.from(todos).some(i => i.checked);
            if (!algunaMarcada) {
                todasCheckbox.checked = false;
                ningunoCheckbox.disabled = false;
            }
        }
        
        // Actualizar estado de "Todas las anteriores"
        const todasMarcadas = Array.from(todos).every(i => i.checked);
        todasCheckbox.checked = todasMarcadas;
    }
});
</script>
<div class="col d-flex justify-content-end">
                            <div class="link-secondary">Ninguno visible</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input ninguno-patologia" type="checkbox" name="patologia4" value="1" id="patologia4" @checked(old('patologia4')=='1' )>
                            </div>

                        </div>
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Otros</div>
                        </div>

                        <div class="col">
                            <div class="form-check form-check-inline mb-4">
                                <input class="form-check-input toggle-trigger" data-target="especificar_estructura_otro " type="checkbox" name="patologia5" value="1" id="patologia5" @checked(old('patologia5')=='1' )>

                            </div>


                            <div class="row form-check form-check-inline d-none" style="width: 87%" id="especificar_estructura_otro">
                                <div class="col-md-12">
                                    <div class="link-secondary">Especifique <span class="text-danger">*</span></div>
                                    <input type="text" class="form-control link-secondary" id="especificar_estructura_otro_input" name="especificar_estructura_otro_input" value="{{ old('especificar_estructura_otro_input') }}" placeholder="Ingrese...">
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row d-flex align-items-end mb-3 fs-6">
                <div class="col-md-12">

                    <div class="link-secondary">Estado de la cubierta/techo<spam class="requerido">*</span></div>
                    <hr>
                    @error('techo1')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                    <div class="row row-cols-2">

                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Filtraciones activas</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input  opcion-techo" type="checkbox" name="techo1" value="1" id="techo1" @checked(old('techo1')=='1' )>
                            </div>

                        </div>
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Daños en impermeabilización</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input  opcion-techo" type="checkbox" name="techo2" value="1" id="techo2" @checked(old('techo2')=='1' )>
                            </div>

                        </div>

                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Láminas o tejas faltantes</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input  opcion-techo" type="checkbox" name="techo3" value="1" id="techo3" @checked(old('techo3')=='1' )>
                            </div>

                        </div>
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Requiere limpieza/desagüe</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input  opcion-techo" type="checkbox" name="techo4" value="1" id="techo4" @checked(old('techo4')=='1' )>
                            </div>

                        </div>
                              {{-- ajustar logica en controlador --}}
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Todas las anteriores</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input todas-techo" type="checkbox" name="" value="1" id="" >
                            </div>
                        </div>
        <script>
document.addEventListener('change', function(e) {
    const todos = document.querySelectorAll('.opcion-techo');
    const todasCheckbox = document.querySelector('.todas-techo');
    const ningunoCheckbox = document.querySelector('.ninguno-techo');

    // --- LÓGICA: Si clickean "Ninguno visible" ---
    if (e.target.classList.contains('ninguno-techo')) {
        if (e.target.checked) {
            // Desmarcar y deshabilitar todo lo demás
            todos.forEach(chk => { chk.checked = false; chk.disabled = true; });
            todasCheckbox.checked = false;
            todasCheckbox.disabled = true;
        } else {
            // Habilitar todo de nuevo
            todos.forEach(chk => { chk.disabled = false; });
            todasCheckbox.disabled = false;
        }
    }

    // --- LÓGICA: Si clickean "Todas las anteriores" ---
    else if (e.target.classList.contains('todas-techo')) {
        if (e.target.checked) {
            todos.forEach(chk => { chk.checked = true; });
            ningunoCheckbox.checked = false;
            ningunoCheckbox.disabled = true;
        } else {
            ningunoCheckbox.disabled = false;
        }
    }

    // --- LÓGICA: Si clickean una individual ---
    else if (e.target.classList.contains('opcion-techo')) {
        if (e.target.checked) {
            ningunoCheckbox.checked = false;
            ningunoCheckbox.disabled = true;
        } else {
            // Si desmarcan, verificamos si aún queda alguna marcada
            const algunaMarcada = Array.from(todos).some(i => i.checked);
            if (!algunaMarcada) {
                todasCheckbox.checked = false;
                ningunoCheckbox.disabled = false;
            }
        }
        
        // Actualizar estado de "Todas las anteriores"
        const todasMarcadas = Array.from(todos).every(i => i.checked);
        todasCheckbox.checked = todasMarcadas;
    }
});
</script>
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Buen estado</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input ninguno-techo" type="checkbox" name="techo5" value="1" id="techo5" @checked(old('techo5')=='1' )>
                            </div>

                        </div>

                  


                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Otros</div>
                        </div>

                        <div class="col">
                            <div class="form-check form-check-inline mb-4">
                                <input class="form-check-input  toggle-trigger" type="checkbox" name="techo6" value="1" id="techo6" data-target="especificar_techo_otro" @checked(old('techo6')=='1' )>
                            </div>
                            <div class="row form-check form-check-inline d-none" style="width: 87%" id="especificar_techo_otro">
                                <div class="col-md-12">
                                    <div class="link-secondary">Especifique <span class="text-danger">*</span></div>
                                    <input type="text" class="form-control link-secondary" placeholder="Ingrese..." name="sestado_otros_esp" value="{{ old('sestado_otros_esp') }}">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row d-flex align-items-end mb-3 fs-6">
                <div class="col-md-12">

                    <div class="link-secondary">Instalaciones eléctricas</div>
                    <hr>

                    <div class="row row-cols-2">
                        <div class="col d-flex justify-content-end">

                            <div class="link-secondary">¿En que estado se encuentra el tablero principal?<span class="text-danger">*</span></div>
                        </div>
                        <div class="col">


                        </div>
                        <div class="col d-flex justify-content-end">

                            @error('instalacion_electrica1')
                            <small class="text-danger">{{$message}}</small>
                            @enderror

                        </div>
                        <div class="col">

                        </div>

                        <div class="col d-flex justify-content-end">
                        </div>
                        <div class="col">


                        </div>
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Buen estado, identificado</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input electrica-check" type="checkbox" name="instalacion_electrica1" value="1" id="instalacion_electrica1" @checked(old('instalacion_electrica1')=='1' )>
                            </div>

                        </div>
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Funcional, pero requiere identificación/organización</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input electrica-check" type="checkbox" name="instalacion_electrica2" value="1" id="instalacion_electrica2" @checked(old('instalacion_electrica2')=='1' )>
                            </div>

                        </div>

                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Deficiencias (Cableado expuesto, breakers dañados)</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input electrica-check" type="checkbox" name="instalacion_electrica3" value="1" id="instalacion_electrica3" @checked(old('instalacion_electrica3')=='1' )>
                            </div>

                        </div>
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Crítico/Inoperativo</div>
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input electrica-check" type="checkbox" name="instalacion_electrica4" value="1" id="instalacion_electrica4" @checked(old('instalacion_electrica4')=='1' )>
                            </div>

                        </div>
                        
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Otros</div>
                        </div>

                        <div class="col">
                            <div class="form-check form-check-inline mb-4">
                                <input class="form-check-input electrica-check toggle-trigger" data-target="especificacion_electrica" type="checkbox" name="instalacion_electrica6" value="1" id="otro_electrica" @checked(old('instalacion_electrica6')=='1' )>
                            </div>
                            <div class="row form-check form-check-inline d-none" id="especificacion_electrica" style="width: 87%">
                                <div class="col-md-12">
                                    <div class="link-secondary">Especifique <span class="text-danger">*</span></div>
                                    <input type="text" class="form-control link-secondary" placeholder="Ingrese..." name="sestado_tab_otros_esp" value="{{ old('sestado_tab_otros_esp') }}">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>




            <div class="row d-flex align-items-end mb-3 fs-6">


                <div class="row row-cols-2 mb-3 fs-6">
                    <div class="col d-flex justify-content-end">

                        <div class="link-secondary mt-1">¿Cuenta con planta eléctrica de emergencia?<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="condicion_planta_electrica" type="radio" name="plantaElectrica" id="inlineRadio1" value="1" @checked(old('plantaElectrica')=='1' )>
                            <label class="form-check-label link-secondary" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="condicion_planta_electrica" type="radio" name="plantaElectrica" id="inlineRadio2" value="0" @checked(old('plantaElectrica')=='0' )>
                            <label class="form-check-label link-secondary" for="inlineRadio2">No</label>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="condicion_planta_electrica" style="width: 37%">
                            <div class="col-md-12">
                                <select class="form-select link-secondary condicion" name="conficion_electrica" id="conficion_electrica">
                                    <option value="">Condiciones...</option>
                                    <option value="1" @selected(old('conficion_electrica')=='1' )>Operativa y con mantenimiento al día</option>
                                    <option value="2" @selected(old('conficion_electrica')=='2' )>Operativa, pero requiere mantenimiento menor</option>
                                    <option value="3" @selected(old('conficion_electrica')=='3' )>Inoperativa (Requiere reparación mayor)</option>
                                </select>
                                @error('conficion_electrica')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        @error('plantaElectrica')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                    <div class="col"></div>

                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="link-secondary">Climatización</div>
            <hr>
            <div class="row row-cols-2 mb-3 fs-6">
                <div class="col d-flex justify-content-end">

                    <div class="link-secondary mt-1">¿Tiene ventilación?<span class="requerido">*</span>
                    </div>
                </div>
                <div class="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input mt-1 control-toggle" data-target="condic_ventilacion" type="radio" name="ventilacion" id="inlineRadio1" value="1" @checked(old('ventilacion')=='1' )>
                        <label class="form-check-label link-secondary" for="inlineRadio1">Si</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input mt-1 control-toggle" data-target="condic_ventilacion" type="radio" name="ventilacion" id="inlineRadio2" value="0" @checked(old('ventilacion')=='0' )>
                        <label class="form-check-label link-secondary" for="inlineRadio2">No</label>
                    </div>
                    <div class="row form-check form-check-inline d-none" id="condic_ventilacion">
                        <div class="col-md-12">
                            <select class="form-select link-secondary condicion ml-2" name="condicion_ventilacion" id="condicion_ventilacion">
                                <option value="">Condición...</option>
                                <option value="1" @selected(old('condicion_ventilacion')=='1' )>Bueno</option>
                                <option value="2" @selected(old('condicion_ventilacion')=='2' )>Regular</option>
                                <option value="3" @selected(old('condicion_ventilacion')=='3' )>Malo</option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="col d-flex justify-content-end">
                    @error('ventilacion')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
            </div>

            <div class="row row-cols-2 d-flex justify-content-around mb-3">
                <div class="col d-flex justify-content-end">

                    <div class="link-secondary">¿Tiene aire acondicionado?<span class="requerido">*</span></div>
                </div>
                <div class="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input mt-1 control-toggle" data-target="contenedor_aires" type="radio" name="airesACondicionados" id="inlineRadio1" value="1" @checked(old('airesACondicionados')=='1' )>
                        <label class="form-check-label link-secondary" for="inlineRadio1">Si</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input mt-1 control-toggle" data-target="contenedor_aires" type="radio" name="airesACondicionados" id="inlineRadio2" value="0" @checked(old('airesACondicionados')=='0' )>
                        <label class="form-check-label link-secondary" for="inlineRadio2">No</label>
                    </div>
                </div>
                <div class="col d-flex justify-content-end">
                    @error('airesACondicionados')
                    <small class="text-danger">{{$message}}</small>
                    @enderror
                </div>
                <div class="col">

                </div>
            </div>

            <div id="contenedor_aires" class="d-none">

                <div class="row row-cols-md-2 mb-4 fs-6">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">¿Cuantos?<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="number" class="form-control solo-numeros" placeholder="" name="cantidad_aire" oninput="if(this.value.length > 6) this.value = this.value.slice(0, 6);" value="{{ old('cantidad_aire') }}">
                            </div>
                        </div>
                        @error('cantidad_aire')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                    </div>
                </div>

                <div class="row row-cols-md-2 mb-4 fs-6">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">Tipo de sistema<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col-md-6">
                                <select class="form-select link-secondary control-toggle-select" data-target="especificar_otro_input" name='tip_sistema'>
                                    <option value="">Seleccione...</option>
                                    <option value="1" @selected(old('tip_sistema')=='1' )>Aire de ventana</option>
                                    <option value="2" @selected(old('tip_sistema')=='2' )>Unidad Split</option>
                                    <option value="3" @selected(old('tip_sistema')=='3' )>Sistema Central</option>
                                    <option value="4" @selected(old('tip_sistema')=='4' )>Otro</option>
                                </select>
                                @error('tip_sistema')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <div class="col-md-6 d-none" id="especificar_otro_input">
                                <input type="text" class="form-control" placeholder="Especifique otros..." name='especifique_tip_sistema' value="{{ old('especifique_tip_sistema') }}">
                                @error('especifique_tip_sistema')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row row-cols-md-2 mb-4 fs-6">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary">¿Cuantos presentan fallas?<span class="requerido">*</span></div>
                    </div>
                    <div class="col">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="¿Cuántos?" name='cant_mantenimiento' value="{{ old('cant_mantenimiento') }}">
                                @error('cant_mantenimiento')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                            <!-- <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="¿Cuántos inoperativos?" name='cant_inoperativos' value="{{ old('cant_inoperativos') }}">
                                @error('cant_inoperativos')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div> -->
                        </div>
                    </div>
                </div>

            </div>
            <script>
                document.addEventListener('change', (e) => {
                    // 1. Verificamos que el elemento tenga la clase para controlarlo
                    if (!e.target.classList.contains('control-toggle')) return;

                    // 2. Obtenemos el contenedor objetivo definido en el data-target
                    const targetId = e.target.getAttribute('data-target');
                    const container = document.getElementById(targetId);
                    if (!container) return;

                    // 3. Seleccionamos todos los campos de formulario dentro del contenedor
                    const inputs = container.querySelectorAll('select, input, textarea');

                    // 4. Lógica de "SI" (valor '1' en tu caso)
                    if (e.target.value === '1' && e.target.checked) {
                        container.classList.remove('d-none');
                        // Forzamos un reflow para que la animación de opacidad se vea
                        container.offsetHeight;
                        container.style.transition = "opacity 0.3s ease";
                        container.style.opacity = "1";
                    }
                    // 5. Lógica de "NO" (cualquier otra opción)
                    else {
                        container.style.opacity = "0";
                        // Limpiamos los valores después de que inicie la animación
                        inputs.forEach(input => {
                            if (input.type === 'checkbox' || input.type === 'radio') {
                                input.checked = false;
                            } else {
                                input.value = "";
                            }
                        });

                        // Ocultamos completamente una vez termine la transición (300ms)
                        setTimeout(() => {
                            container.classList.add('d-none');
                        }, 300);
                    }
                });
            </script>
            <!--   <div class="row mb-4 fs-6 justify-content-center">
                    <div class="col-md-10">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 40%;"></th>
                                    <th class="text-centtype="number"er">Requieren Mantenimiento</th>
                                    <th class="text-center">Inoperativos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="link-secondary">Cantidad de equipos</td>
                                    <td class="text-center">
                                        <input class="form-control" type="number" name="ext_op" placeholder="Ingrese...">
                                    </td>
                                    <td class="text-center">
                                        <input class="form-control" type="number" name="ext_in" placeholder="Ingrese...">
                                    </td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div> -->
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="link-secondary">Otros</div>
            <hr>
            <div class="row mb-4 fs-6 justify-content-center">
                <div class="col-md-10">
                    <table class="table border-top-0" style="border-top: 0;">
                        <thead class="border-top-0" style="border-top: none;">
                            <tr class="border-top-0">
                                <th style="width: 40%;"></th>
                                <th class="text-center">Presente y Operativo</th>
                                <th class="text-center">Presente, pero Inoperativo</th>
                                <th class="text-center">Ausente</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="link-secondary text-end w-50">
                                    Extintores vigentes <span class="text-danger">*</span>
                                    @error('ext')
                                    <br>
                                    <small class="text-danger">{{$message}}</small>
                                    @enderror
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="ext" value="1" @checked(old('ext')=='1' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="ext" value="2" @checked(old('ext')=='2' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="ext" value="3" @checked(old('ext')=='3' )>
                                </td>
                            </tr>
                            <tr>
                                <td class="link-secondary text-end w-50">
                                    Detectores de humo/alarma activos <span class="text-danger">*</span>
                                    @error('det_aus')
                                    <br>
                                    <small class="text-danger">{{$message}}</small>
                                    @enderror
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="det_aus" value="1" @checked(old('det_aus')=='1' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="det_aus" value="2" @checked(old('det_aus')=='2' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="det_aus" value="3" @checked(old('det_aus')=='3' )>
                                </td>
                            </tr>
                            <tr>
                                <td class="link-secondary text-end w-50">
                                    Señalización de seguridad/evacuación <span class="text-danger">*</span>
                                    @error('sig_in')
                                    <br>
                                    <small class="text-danger">{{$message}}</small>
                                    @enderror
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="sig_in" value="1" @checked(old('sig_in')=='1' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="sig_in" value="2" @checked(old('sig_in')=='2' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="sig_in" value="3" @checked(old('sig_in')=='3' )>
                                </td>
                            </tr>
                            <tr>
                                <td class="link-secondary text-end w-50">
                                    Salidas de emergencia accesibles <span class="text-danger">*</span>
                                    @error('sal_op')
                                    <br>
                                    <small class="text-danger">{{$message}}</small>
                                    @enderror
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="sal_op" value="1" @checked(old('sal_op')=='1' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="sal_op" value="2" @checked(old('sal_op')=='2' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="sal_op" value="3" @checked(old('sal_op')=='3' )>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>

            {{-- todo: ajustar logica en controlador --}}
            <div class="row mb-4 fs-6 justify-content-center">
                <div class="col-md-12">
                    <table class="table border-top-0" style="border-top: 0;">
                        <thead class="border-top-0" style="border-top: none;">
                            <tr class="border-top-0">
                                <th style="width: 40%;"></th>
                                <th class="text-center">Totalmente accesible</th>
                                <th class="text-center">Parcialmente accesible</th>
                                <th class="text-center">No accesible</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="link-secondary text-end w-50">
                                    Accesibilidad Universal (Rampas, ascensores, baños adaptados) <span class="text-danger">*</span>
                                    {{-- @error('accesibilidad_universal')
                                    <br>
                                    <small class="text-danger">{{$message}}</small>
                                    @enderror --}}
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="accesibilidad_universal" value="1" @checked(old('accesibilidad_universal')=='1' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="accesibilidad_universal" value="2" @checked(old('accesibilidad_universal')=='2' )>
                                </td>
                                <td class="text-center">
                                    <input class="form-check-input" type="radio" name="accesibilidad_universal" value="3" @checked(old('accesibilidad_universal')=='3' )>
                                </td>
                            </tr>
                            
                        </tbody>
                    </table>

                </div>
            </div>

            <div class="row row-cols-2 mb-3 fs-6">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary mt-1">Espacio físico suficiente para la atención<span class="requerido">*</span></div>

                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="condicion_espacio_fisico" type="radio" name="espacioFisico" id="inlineRadio1" value="1" @checked(old('espacioFisico')=='1' )>
                            <label class="form-check-label link-secondary" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="condicion_espacio_fisico" type="radio" name="espacioFisico" id="inlineRadio2" value="0" @checked(old('espacioFisico')=='0' )>
                            <label class="form-check-label link-secondary" for="inlineRadio2">No</label>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="condicion_espacio_fisico">
                            <div class="col-md-12">
                                <select class="form-select link-secondary ml-2 condicion" name="condicion_espacio_fisico" id="">

                                    <option value="">Condición...</option>
                                    <option value="1" @selected(old('condicion_espacio_fisico')=='1' )>Bueno</option>
                                    <option value="2" @selected(old('condicion_espacio_fisico')=='2' )>Regular</option>
                                    <option value="3" @selected(old('condicion_espacio_fisico')=='3' )>Deficiente</option>
                                </select>
                                @error('condicion_espacio_fisico')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        @error('espacioFisico')
                        <small class="text-danger">{{$message}}</small>
                        @enderror

                    </div>
                    <div class="col"></div>

                </div>

            <div class="row mb-4 fs-6">
                <!-- <div class="col-md-12">
                    <div class="row row-cols-2 fs-6">
                        <div class="col d-flex justify-content-end">
                            <div class="link-secondary">Accesibilidad Universal (Rampas, ascensores, baños adaptados)<span class="requerido">*</span>
                            </div>

                        </div>
                        <div class="col"></div>
                        <div class="col d-flex justify-content-end">

                            @error('accesibilidad_universal')
                            <small class="text-danger mb-2">{{$message}}</small>
                            @enderror

                        </div>
                        <div class="col"></div>
                    </div>
                    <div class="row row-cols-2 mb-3 fs-6">

                        <div class="col d-flex justify-content-end">
                            <label class="form-check-label link-secondary" for="accesibilidad_universal1">
                                Totalmente accesible (Rampas, baños adaptados)
                            </label>
                        </div>
                        <div class="col">
                            <div class="form-check mb-2">

                                <input class="form-check-input ml-2" type="radio" name="accesibilidad_universal" id="accesibilidad_universal1" value="1" @checked(old('accesibilidad_universal')=='1' )>
                            </div>
                        </div>
                        <div class="col d-flex justify-content-end"> <label class="form-check-label link-secondary" for="exampleRadios1">
                                Parcialmente accesible (Solo algunos elementos)
                            </label>
                        </div>
                        <div class="col">
                            <div class="form-check mb-2">
                                <input class="form-check-input ml-2" type="radio" name="accesibilidad_universal" id="accesibilidad_universal2" value="2" @checked(old('accesibilidad_universal')=='2' )>
                            </div>
                        </div>
                        <div class="col d-flex justify-content-end">
                            <label class="form-check-label link-secondary" for="exampleRadios1">
                                No es accesible para personas con movilidad reducida
                            </label>
                        </div>
                        <div class="col">
                            <div class="form-check mb-2">
                                <input class="form-check-input ml-2" type="radio" name="accesibilidad_universal" id="accesibilidad_universal3" value="3" @checked(old('accesibilidad_universal')=='3' )>
                            </div>
                        </div>

                    </div>
                </div> -->
                <!-- <div class="row row-cols-2 mb-3 fs-6">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary mt-1">Espacio físico suficiente para la atención<span class="requerido">*</span></div>

                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="condicion_espacio_fisico" type="radio" name="espacioFisico" id="inlineRadio1" value="1" @checked(old('espacioFisico')=='1' )>
                            <label class="form-check-label link-secondary" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="condicion_espacio_fisico" type="radio" name="espacioFisico" id="inlineRadio2" value="0" @checked(old('espacioFisico')=='0' )>
                            <label class="form-check-label link-secondary" for="inlineRadio2">No</label>
                        </div>
                        <div class="row form-check form-check-inline d-none" id="condicion_espacio_fisico">
                            <div class="col-md-12">
                                <select class="form-select link-secondary ml-2 condicion" name="condicion_espacio_fisico" id="">

                                    <option value="">Condición...</option>
                                    <option value="1" @selected(old('condicion_espacio_fisico')=='1' )>Bueno</option>
                                    <option value="2" @selected(old('condicion_espacio_fisico')=='2' )>Regular</option>
                                    <option value="3" @selected(old('condicion_espacio_fisico')=='3' )>Deficiente</option>
                                </select>
                                @error('condicion_espacio_fisico')
                                <small class="text-danger">{{$message}}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col d-flex justify-content-end">
                        @error('espacioFisico')
                        <small class="text-danger">{{$message}}</small>
                        @enderror

                    </div>
                    <div class="col"></div>





                   

                </div> -->
            </div>

        </div>
    </div>
    <div class="row d-flex justify-content-center mb-3 mt-5 fs-6">
        <div class="col-md-2 text-center">
            {{-- <!-- Quitamos el <a> y agregamos los atributos del modal --> --}}
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalConfirmacion">
                Siguiente
            </button>
        </div>
    </div>
    </div>
    {{-- <!-- /.card-body --> --}}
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
{{-- <!-- Modal de Confirmación --> --}}

<script>
    document.addEventListener('change', function(e) {
        // 1. Lógica para mostrar/ocultar campos "Otros"
        if (e.target.classList.contains('toggle-trigger')) {
            const targetId = e.target.getAttribute('data-target');
            const container = document.getElementById(targetId);
            if (container) {
                container.classList.toggle('d-none', !e.target.checked);
                if (!e.target.checked) container.querySelector('input').value = "";
            }
        }

        // 2. Lógica para deshabilitar hermanos del mismo grupo
        const grupos = [ 'electrica-check'];
        let grupoActual = null;
        
        grupos.forEach(g => { if (e.target.classList.contains(g)) grupoActual = g; });

        if (grupoActual) {
            const hermanos = document.querySelectorAll('.' + grupoActual);
            if (e.target.checked) {
                hermanos.forEach(chk => { if (chk !== e.target) chk.disabled = true; });
            } else {
                hermanos.forEach(chk => { chk.disabled = false; });
            }
        }
    });

    // 3. Restaurar estados al cargar la página
    document.addEventListener('DOMContentLoaded', () => {
        // Bloquear hermanos si hay uno seleccionado
        [ 'electrica-check'].forEach(grupo => {
            const marcado = document.querySelector('.' + grupo + ':checked');
            if (marcado) {
                document.querySelectorAll('.' + grupo).forEach(chk => {
                    if (chk !== marcado) chk.disabled = true;
                });
            }
        });
        // Mostrar contenedores "Otros" si están marcados
        document.querySelectorAll('.toggle-trigger').forEach(trigger => {
            if (trigger.checked) {
                const cont = document.getElementById(trigger.getAttribute('data-target'));
                if (cont) cont.classList.remove('d-none');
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
    // Función para procesar el estado de un elemento (Checkbox, Radio o Select)
    function toggleVisibility(element) {
        const targetId = element.getAttribute('data-target');
        const container = document.getElementById(targetId);
        if (!container) return;

        // Definimos qué valor activa la visibilidad (puedes ajustar según tu caso)
        // Si es radio/checkbox, usualmente es '1'. Si es select, puede ser '4' u 'Otro'.
        const shouldShow = (element.type === 'checkbox' || element.type === 'radio') ?
            (element.value === '1' && element.checked) :
            (element.value === '4');

        if (shouldShow) {
            container.classList.remove('d-none');
            container.offsetHeight;
            container.style.transition = "opacity 0.3s ease";
            container.style.opacity = "1";
        } else {
            container.style.opacity = "0";
            // Limpiar campos internos
            const inputs = container.querySelectorAll('input, select');
            inputs.forEach(i => i.value = "");

            setTimeout(() => {
                container.classList.add('d-none');
            }, 300);
        }
    }

    // 1. Evento Change: Para cambios en tiempo real
    document.addEventListener('change', (e) => {
        if (e.target.classList.contains('control-toggle') || e.target.classList.contains('control-toggle-select')) {
            toggleVisibility(e.target);
        }
    });

    // 2. DOMContentLoaded: Para restaurar tras validación de Laravel
    document.addEventListener('DOMContentLoaded', () => {
        const toggles = document.querySelectorAll('.control-toggle, .control-toggle-select');
        toggles.forEach(el => {
            // Si es un radio/checkbox marcado o un select con valor 4
            if ((el.type === 'radio' && el.checked) || (el.type === 'select-one' && el.value === '4')) {
                toggleVisibility(el);
            }
        });
    });
</script>
<script src="{{asset('js/loadDatatable.js')}}"></script>
<script>
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('solo-numeros')) {
            // Elimina cualquier cosa que no sea un dígito 0-9
            e.target.value = e.target.value.replace(/[^0-9]/g, '');
        }
    });

    // Opcional: previene que se escriban caracteres especiales al presionar teclas
    document.addEventListener('keydown', function(e) {
        if (e.target.classList.contains('solo-numeros')) {
            // Permitimos teclas de navegación: Backspace, Tab, Enter, Flechas
            const teclasPermitidas = ['Backspace', 'Tab', 'ArrowLeft', 'ArrowRight', 'Delete'];

            if (teclasPermitidas.includes(e.key)) return;

            // Si no es un número (0-9), prevenir
            if (!/^[0-9]$/.test(e.key)) {
                e.preventDefault();
            }
        }
    });
</script>
@endsection
@section('footer')
@include('layouts.footer')
@endsection