@extends('base')

@section('content')
{{-- <img src="{{ url('dist/img/atencion-primaria3.jpg')}}" alt="Atención Primaria" width="90%" class="img-primaria"> --}}


<style>
    #contact {
        cursor: pointer;
        transition: color 0.3s ease, text-shadow 0.3s ease;
    }

    #contact:hover {
        /* text-decoration: underline; */
        text-shadow: 0px 4px 6px rgba(0, 0, 0, 0.5);
    }

    .select {
        width: 50px;
        transition: all 0.4s ease;
        border: none;
        /* Elimina todos los bordes */
        border-bottom: 1px solid #007bff;
        /* Agrega un borde inferior sólido */
        border-radius: 12px;
    }

    .select:focus {
        border-color: #86b7fe;
        outline: 0;
        box-shadow: 0 0 0 .25rem rgba(13, 110, 253, .25);
    }

    .span-control {
        transition: all 0.4s ease;
        border: none;
        margin-left: 20px;
        border-bottom: 1px solid #007bff;
        border-radius: 12px;
    }
</style>

<div class="container d-flex align-items-center">
    <div class="card p-4 rounded-4 shadow-sm" style="max-width: 550px; min-width: 500px;height: auto; margin-top: 30px;">


        <div class="col-sm-6 caja2">
        </div>
        <div class="card-body">
            <div class="text-center h1 mb-4">

                <div class="font-weight-bold text-primary p-1">
                    {{--<h4 style="font-size: calc(1.300rem + 0.3vw);" class="fw-bold fs-3">Diagnóstico Institucional por Inspectoría</h4>--}}
                    <img src="{{ url('img/bitmap.png') }}" alt="Logo CPTT" width="90%" style="margin-bottom: 15px;" class="img-logo">
                    
                </div>

                <div class="p-1" style="color: #6EB4FF;">
                    <h4 class="fs-5"><b>Inicia tu Sesión</b></h4>
                </div>

                <div class="requerido fs-6 fw-normal p-1">Campos obligatorios (*)</div>
            </div>


            @if ($errors->any())
            <div class="alert alert-danger fs-6" id="alert">
                @foreach ($errors->all() as $error)
                <i class="bi bi-exclamation-triangle-fill"></i> {{ $error }} <br>
                @endforeach
            </div>
            @endif

            @if(session('success'))
            <div class="alert alert-success fs-6" id="alert">
                <i class="bi bi-shield-fill-check"></i> {{ session('success') }}
            </div>
            @elseif(session('error'))
            <div class="alert alert-danger fs-6" id="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            </div>
            @endif

            <form method="POST" action="">
                @csrf
                <div class="row fs-6 px-3">
                  {{--  <div class="col-md-6"><div class="form-label" style="color: #004B9D;">Nro. de Inspectoría <span class="requerido">*</span></div>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="num_inspectoria" name="num_inspectoria" placeholder="Ingrese..." value="{{ old('num_inspectoria') }}" required>
                    </div>
                </div>--}}
                    <div class="col-md-12"> <div class="form-label" style="color: #004B9D;">Nombre del Campamento <span class="requerido">*</span></div>
                    <div class="input-group mb-3">
                <input type="text" class="form-control" id="num_documento" name="num_documento" placeholder="Ingrese..." value="{{ old('num_documento') }}" required>

  </div>   </div>
                    
                
                   
                </div>

                <div class="row fs-6 px-3">
                    <div class="fs-6 form-label" style="color: #004B9D;">Contraseña <span class="requerido">*</span></div>
                    <div class="input-group">
                        <input
                            alt="Es obligatorio indicar su contraseña"
                            type="password"
                            class="form-control"
                            title="Contraseña"
                            placeholder="Ingrese..."
                            name="password"
                            id="password"

                            required>
                        <span class="input-group-text span-control">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>
                </div>

                <div class="sep"></div>

                <div class="row">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-8 text-center">
                     {{--  <button type="submit" class="btn btn-guardar fw-bold">Iniciar</button> --}} 
                     <a class="btn btn-primary" href="{{ route('reinsercion-laboral-Vista')}}" role="button">Iniciar</a>

                                        </div>
                    <div class="col-sm-2"></div>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- Modal de contacto -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #163A7F;">
                <h1 class="modal-title fs-5 text-white" id="exampleModalLabel">Contáctanos</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-decoration-none link-secondary">
                <p>Si tienes alguna pregunta o necesitas ayuda, no dudes en contactarnos a través del siguiente medio:</p>
                <ul>
                    <li>Email: requerimientos.analisis@mpppst.gob.ve</li>
                    <!-- <li>Teléfono: +123 456 7890</li> -->
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePasswordIcons = document.querySelectorAll('.bi-eye-slash, .bi-eye');

        togglePasswordIcons.forEach(icon => {
            icon.addEventListener('click', function() {
                const input = this.parentElement.previousElementSibling; // Obtiene el input asociado
                const isPasswordVisible = input.type === 'text';

                // Alternar el tipo de input entre 'password' y 'text'
                input.type = isPasswordVisible ? 'password' : 'text';

                // Alternar la clase del ícono
                this.classList.toggle('bi-eye-slash');
                this.classList.toggle('bi-eye');
            });
        });
    });

    function soloNumerosEnInput(inputId) {
        const inputElement = document.getElementById(inputId);

        if (inputElement && inputElement.type === 'text') {
            inputElement.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        } else {
            console.error(`El elemento con ID "${inputId}" no se encontró o no es un input de tipo texto.`);
        }
    }
</script>

<script src="{{ asset('js/login2.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/datos_personales.js')}}"></script>
@endsection