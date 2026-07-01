@extends('adminlte::page')
@include('layouts.extenciones')
@section('title', 'Inicio')



@section('content')

<main class="p-4">




    <div class="row fs-6">
        <div class="col-md-4">

            <div class="small-box bg-gradient-success">
                <div class="inner">
                    <h4>Registrar Ciudadano</h4>
                    <br>
                    <br>

                </div>
                <div class="icon">
                    <i class="fas bi-card-checklist"></i>
                </div>
                <a href="{{ route('reinsercion-laboral-Registra') }}" class="small-box-footer">
                    Más información <i class="fas fa-arrow-circle-right"></i>
                </a>
                <!--  <div class="collapse" id="collapseExample">
                    <button class="btn btn-primary" onclick="location.href='{{ route('ccombatiente-registrar') }}'">Registrar</button>
                </div> -->
            </div>
        </div>
        <div class="col-md-4">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h4>Reportes</h4>
                    <br>
                    <br>

                </div>
                <div class="icon">
                    <i class="fas bi-pie-chart-fill"></i>
                </div>
                <a href="" class="small-box-footer">
                    Más información <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <!-- </div>
            <div class="row fs-6"> -->
        {{--<div class="col-md-4">

            <div class="small-box bg-info">
                <div class="inner">
                    <h4>Administración</h4>
                    <br>
                    <br>
                </div>
                <div class="icon">
                    <i class="fas bi-person"></i>
                </div>
                <a href="" class="small-box-footer">
                    Más información <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>--}}
       
    </div>
    <!-- <div class="link-secondary">
        <h4 class="font-weight-bold">Catalogos <i class="bi bi-caret-down"></i></h4>
    </div>
    <div class="row fs-6">
        <div class="col-md-4">

            <div class="small-box bg-info">
                <div class="inner">
                    <h4>Comunas</h4>
                    <br>
                    <br>

                </div>
                <div class="icon">
                    <i class="fas bi-house"></i>
                </div>
                <a href="{{ route('ccombatiente-mantenimiento-catalogos-comunas') }}" class="small-box-footer">
                    Más información <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h4>Registro Rango</h4>
                    <br>
                    <br>

                </div>
                <div class="icon">
                    <i class="fas bi-person-arms-up"></i>
                </div>
                <a href="{{ route('ccombatiente-mantenimiento-catalogos-registro-rango') }}" class="small-box-footer">
                    Más información <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div> -->



</main>

<!-- Modal de Identificación Obligatoria -->
<!-- Modal de Identificación Obligatoria -->
<div class="modal fade" id="modalIdentificacion" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold text-primary">Identificación del Registrador</h5>
                <div class="requerido fs-6 fw-normal">Campos obligatorios (*)</div>
      </div>
      <div class="modal-body">
        <form id="formIdentificacion" action="#" method="POST">
          @csrf
          <div class="row g-3 p-1 justify-content-center">
            <!-- Tipo y Nro. de documento -->
            <div class="col-md-6">
              <label class="form-label link-secondary">Tipo y nro. de documento <span class="text-danger">*</span></label>
              <div class="input-group">
                <select class="form-select" name="tipo_documento" style="max-width: 80px;" required>
                  <option value="V">V</option>
                  <option value="E">E</option>
                  <option value="P">P</option>
                  <option value="J">J</option>
                </select>
                <input type="text" class="form-control" name="documento_identidad" placeholder="Ej: 12345678" required>
              </div>
            </div>

            <div class="col-md-2 justify-content-center">
                <button class="btn btn-primary mt-4" type="button">Buscar</button>
            </div>
            </div>
          <div class="row g-3 p-2">

            <div class="col-md-12">
              <label class="form-label">Nombre(s) y apellido(s)</label>
              <input type="text" class="form-control" name="nombre" disabled>
            </div>

            <div class="col-md-3">
              <label class="form-label">Sexo</label>
              <select class="form-select" name="sexo" disabled>
                <option value="" selected disabled>Seleccione...</option>
                <option value="femenino">Femenino</option>
                <option value="masculino">Masculino</option>
                <option value="otro">Otro</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">Fecha de nacimiento</label>
              <input type="date" class="form-control" name="fecha_nacimiento" disabled>
            </div>

           <div class="col-md-6">
        <label class="form-label">Nro. teléfono</label>
        <div class="input-group">
            <select class="form-select" name="codigo_telefono" style="max-width: 100px;" required>
                <option value="0412">0412</option>
                <option value="0414">0414</option>
                <option value="0424">0424</option>
                <option value="0416">0416</option>
                <option value="0426">0426</option>
            </select>
            <input type="tel" class="form-control" name="telefono" placeholder="0000000" required>
        </div>
    </div>

            <div class="col-md-12">
              <label class="form-label">Correo electrónico</label>
              <input type="email" class="form-control" name="email" required>
            </div>
          </div>
          <div class="modal-footer mt-3">
            <button type="submit" class="btn btn-primary">Guardar e iniciar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script language="JavaScript" type="text/javascript" src="{{ asset('js/fecha_hora.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/alerts.js')}}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Mostrar modal automáticamente
    const myModal = new bootstrap.Modal(document.getElementById('modalIdentificacion'));
    myModal.show();

    // 2. Opcional: Impedir que se envíe el formulario si está vacío (validación nativa)
    const form = document.getElementById('formIdentificacion');
    form.addEventListener('submit', (e) => {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });
});
</script>
<style>
    .content-todo2 {
        position: relative;
        margin-top: 10px;
        /* Subimos un poco */
        top: 0;
    }

    .menu {
        margin-bottom: 0;
    }

    h3[tabindex="16"] {
        cursor: default;
    }
</style>

@endsection
@section('footer')
@include('layouts.footer')
@endsection