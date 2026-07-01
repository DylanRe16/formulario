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
    <form action="{{ route('sala.store2') }}" method="post" id="form-ams">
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
                    <input type="hidden" name="id" value="{{ $id }}">
                    <div class="col-md-4">
                        <div class="link-secondary">Personal suficiente para la carga de trabajo</div>
                        @error('personal_suficiente')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="personal_suficiente" id="inlineRadio1" value="1" @checked(old('personal_suficiente')==1)>
                            <label class="form-check-label" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="personal_suficiente" id="inlineRadio2" value="0" @checked(old('personal_suficiente') !== null && old('personal_suficiente') == '0')>
                        <label class="form-check-label" for="inlineRadio2">No</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Necesidad de contratación adicional</div>
                        @error('necesidad_contratacion')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="necesidad_contratacion" id="inlineRadio1" value="1" @checked(old('necesidad_contratacion')==1)>
                            <label class="form-check-label" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="necesidad_contratacion" id="inlineRadio2" value="0" @checked(old('necesidad_contratacion') !== null && old('necesidad_contratacion') == '0')>
                        <label class="form-check-label" for="inlineRadio2">No</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Necesidad de capacitación</div>
                        @error('necesidad_capacitacion')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="necesidad_capacitacion" id="inlineRadio1" value="1" @checked(old('necesidad_capacitacion')==1)>
                            <label class="form-check-label" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="necesidad_capacitacion" id="inlineRadio2" value="0" @checked(old('necesidad_capacitacion') !== null && old('necesidad_capacitacion') == '0')>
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
                            <input class="form-check-input" type="radio" name="areas_formacion" id="inlineRadio1" value="1" @checked(old('areas_formacion')==1)>
                            <label class="form-check-label" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="areas_formacion" id="inlineRadio2" value="0" 
           @checked(old('areas_formacion') !== null && old('areas_formacion') == '0')>
                                       <label class="form-check-label" for="inlineRadio2">No</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Sobrecarga laboral</div>
                        @error('sobrecarga_laboral')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="sobrecarga_laboral" id="inlineRadio1" value="1" @checked(old('sobrecarga_laboral')==1)>
                            <label class="form-check-label" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="sobrecarga_laboral" id="inlineRadio2" value="0" 
           @checked(old('sobrecarga_laboral') !== null && old('sobrecarga_laboral') == '0')>
                                       <label class="form-check-label" for="inlineRadio2">No</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="link-secondary">Ausencias frecuentes por falta de personal</div>
                        @error('ausencias_frecuentes')
                        <small class="text-danger">{{$message}}</small>
                        @enderror
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ausencias_frecuentes" id="inlineRadio1" value="1" @checked(old('ausencias_frecuentes')==1)>
                            <label class="form-check-label" for="inlineRadio1">Si</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="ausencias_frecuentes" id="inlineRadio2" value="0" @checked(old('personal_suficiente') !== null && old('personal_suficiente') == '0')>
                            <label class="form-check-label" for="inlineRadio2">No</label>
                        </div>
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
</div>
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