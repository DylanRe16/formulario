@push('css')
{{-- Bootstrap y estilos principales --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous">

{{-- Iconos --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="{{ asset('iconos/bootstrap-icons.min.css') }}">

{{-- DataTables --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

{{-- Estilos personalizados --}}
<link rel="stylesheet" href="{{ asset('css/custom.css') }}">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
@endpush


@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

{{-- DataTables --}}
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

{{-- Scripts propios --}}
<script src="{{ asset('js/ubicaciones.js') }}"></script>
@vite(['resources/js/app.js'])

<script>
    $(document).ready(function() {
        // Verificar si ya está inicializada antes de crear una nueva instancia
        if (!$.fn.DataTable.isDataTable('#miTabla')) {
            $('#miTabla').DataTable({
                language: {
                    processing: "Procesando...",
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "Mostrando 0 a 0 de 0 registros",
                    infoFiltered: "(filtrado de _MAX_ registros totales)",
                    loadingRecords: "Cargando...",
                    zeroRecords: "No se encontraron resultados",
                    emptyTable: "Ningún dato disponible en esta tabla",
                    paginate: {
                        first: "Primero",
                        previous: "Anterior",
                        next: "Siguiente",
                        last: "Último"
                    },
                }
            });
        }
    });
</script>
<script>
    document.addEventListener('keydown', function(e) {
        // Bloquea el guion (-) y la letra 'e' (exponencial) en inputs de tipo number
        if (e.target.type === 'number' && (e.key === '-' || e.key === 'e' || e.key === '+')) {
            e.preventDefault();
        }
    });

    document.addEventListener('input', function(e) {
        // Si el usuario pega un número negativo, lo limpia
        if (e.target.type === 'number') {
            if (e.target.value < 0) {
                e.target.value = '';
            }
        }
    });
</script>
<script>
    document.addEventListener('input', function (e) {
        // Seleccionamos si es un input de texto (sin tipo especificado o type="text") o un textarea
        if (e.target.tagName === 'TEXTAREA' || (e.target.tagName === 'INPUT' && e.target.type === 'text')) {
            // Convertimos el valor actual a mayúsculas
            e.target.value = e.target.value.toUpperCase();
        }
    });
</script>
@endpush