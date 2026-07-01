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
                        <b>Zona:</b> <span class="text-muted">{{ $region_inspectoria->sdescripcion }}</span>
                    </div>
                    <div class="col-sm-4 text-center p-0">
                        <b>Estado:</b> <span class="text-muted">{{ $entidad_inspectoria->sdescripcion }}</span>
                    </div>
                    <div class="col-sm-4 text-end p-0">
                        <b>{{ $tipo_inpectoria->sdenominacion }}:</b> <span
                            class="text-muted">{{ $inspectoria->sregnombre }}</span>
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
        <form action="{{ route('asambleaes.store3') }}" method="post">

        @csrf

        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title font-weight-bold">Condiciones y Medio Ambiente de Trabajo (CyMAT)</h3>
                <div class="card-tools">
                    <!-- This will cause the card to maximize when clicked -->
                    <!--  <button type="button" class="btn btn-tool" data-card-widget="maximize"><i class="fas fa-expand"></i></button>-->
                    <!-- This wil8"l cause the card to collapse when clicked -->
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i
                            class="fas fa-minus"></i></button>
                    <!-- This will cause the card to be removed when clicked -->
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>-->
                </div>
                <!-- /.card-tools -->
            </div>
            <div class="card-body p-3">
                <div class="row row-cols-2 mb-3 fs-6">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary mb-1">¿El espacio donde desempeña sus funciones es?<span class="requerido">*</span></div>
                            @error('espacio_suficiente')
        <small class="text-danger">{{ $message }}</small>
    @enderror
                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="porque_espacio_fisico"
                                type="radio" name="espacio_suficiente" id="inlineRadio1" value="1"  @checked(old('espacio_suficiente')=='1' )>
                            <label class="form-check-label link-secondary" for="inlineRadio1">Amplio</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="porque_espacio_fisico"
                                type="radio" name="espacio_suficiente" id="inlineRadio2" value="2" @checked(old('espacio_suficiente')=='2' )>
                            <label class="form-check-label link-secondary" for="inlineRadio2">Restringido</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input control-toggle" data-target="porque_espacio_fisico"
                                type="radio" name="espacio_suficiente" id="inlineRadio2" value="3" @checked(old('espacio_suficiente')=='3' )>
                            <label class="form-check-label link-secondary" for="inlineRadio2">Suficiente</label>
                        </div>

                       
                    </div>
                </div>
              
                <div class="row row-cols-2 mb-3 fs-6">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary mb-1">¿Las áreas comunes presentan las siguientes condiciones?<span class="requerido">*</span></div>

                    </div>
                    <div class="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="areas_comunes_estado" id="inlineRadio1"
                                value="1" @checked(old('areas_comunes_estado')=='1')>
                            <label class="form-check-label link-secondary" for="inlineRadio1">En perfecto estado, no requiere mejoras</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="areas_comunes_estado" id="inlineRadio2"
                                value="2" @checked(old('areas_comunes_estado')=='2')>
                            <label class="form-check-label link-secondary" for="inlineRadio2">En buen estado, requieren algunas mejoras</label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="areas_comunes_estado" id="inlineRadio2"
                                value="3" @checked(old('areas_comunes_estado')=='3')>
                            <label class="form-check-label link-secondary" for="inlineRadio2">En mal estado, requiere mejoras completas</label>
                        </div>
                    </div>
                </div>
              
                <div class="row row-cols-2">
                    <div class="col d-flex justify-content-end">
                        <div class="link-secondary mb-1 text-end">¿Las instalaciones sanitarias se encuentran en las siguientes condiciones?
                            <span class="requerido">*</span></div>
                              
                         
                    </div>
                    <div class="col">

                    </div>
                    <div class="col d-flex justify-content-end">
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sanitarios_higiene" value="1" @checked(old('sanitarios_higiene')=='1')
                                id="defaultCheck1">
                                <label class="form-check-label link-secondary">En perfecto estado, no requiere mejoras</label>
                        </div>

                    </div>
                    <div class="col d-flex justify-content-end">
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sanitarios_higiene" value="2" @checked(old('sanitarios_higiene')=='2')
                                id="defaultCheck1">
                                <label class="form-check-label link-secondary">En buen estado, requieren algunas mejoras</label>
                        </div>

                    </div>
                    <div class="col d-flex justify-content-end">
                        </div>
                        <div class="col">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="sanitarios_higiene" value="3" @checked(old('sanitarios_higiene')=='3')
                                id="defaultCheck1">
                                <label class="form-check-label link-secondary">En mal estado, inoperativo</label>
                        </div>

                    </div>
                    
                 
                </div>
                <div class="row d-flex justify-content-center">
                        <div class="col-md-2">
                                <input type="number" class="form-control" placeholder="¿Cuántos?"  name="cuantos_sanitarios" value="{{old('cuantos_sanitarios')}}">
                            </div>
                    </div>
      

               
            </div>
        </div>



        
        <div class="row d-flex justify-content-center mb-3 mt-5 fs-6">
            <div class="col-md-2 text-center">
                <!-- Quitamos el <a> y agregamos los atributos del modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#modalConfirmacion">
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
