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
                            <table id="myTable" class="table table-bordered table-striped table-hover p-2">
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
                            <canvas id="motorPieChart" style="height: 450px;"></canvas>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
// Lee el contenido binario del archivo
$image_data = file_get_contents(public_path('img/cintillos_mpppst_documentos_rect278.png'));

// Codifica a Base64 y añade el prefijo MIME
$base64_string = 'data:image/png;base64,' . base64_encode($image_data);
?>

<script>
   /*  document.addEventListener("DOMContentLoaded", function () {
        const motores = @json($datos_motor->pluck('motor'));
        const cantidades = @json($datos_motor->pluck('cantidad_propuestas'));

        const canvasElement = document.getElementById('motorPieChart');
        if (!canvasElement) {
            console.error("El elemento canvas con ID 'motorPieChart' no fue encontrado.");
            return;
        }
        
        const ctx = canvasElement.getContext('2d');
        
        // *************************************************************
        // *** PALETA FINAL DE 17 COLORES ÚNICOS Y DE MÁXIMO CONTRASTE ***
        // *************************************************************
        const colores_contrastantes = [
            '#FF4136', // Rojo
            '#0074D9', // Azul
            '#2ECC40', // Verde
            '#FFDC00', // Amarillo
            '#AAAAAA', // Gris Claro
            '#FF851B', // Naranja
            '#B10DC9', // Púrpura
            '#7FDBFF', // Celeste
            '#00A79D', // Cian Oscuro
            '#85144b', // Granate/Borgoña
                                        <th>E
            '#3D9970', // Verde Oliva
            '#F012BE', // Magenta
            '#001f3f', // Azul Marino
            '#D85500', // Marrón
            '#B0D93B', // Verde Limón
            '#E0B86F', // Beige Pálido
            '#FFB8A5'  // Coral Pálido (El color 17, único y distinto)
        ];

        const motorPieChart = new Chart(ctx, { 
            type: 'pie',
            data: {
                labels: motores,
                datasets: [{
                    data: cantidades,
                    // *** USAMOS LA PALETA DE 17 COLORES ***
                    backgroundColor: colores_contrastantes,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            generateLabels: function(chart) {
                                const data = chart.data;
                                const ds = data.datasets[0];
                                
                                if (data.labels.length && data.datasets.length) {
                                    
                                    return data.labels.map((label, i) => {
                                        const value = ds.data[i];
                                        // Aseguramos que la paleta cubra los 17 elementos
                                        const backgroundColor = colores_contrastantes[i % colores_contrastantes.length];
                                        
                                        // CLAVE: Usamos getDataVisibility() para verificar si el segmento está oculto.
                                        const isHidden = chart.getDataVisibility(i) === false; 
                                        
                                        // FORZAR ESTILOS DE TACHADO Y COLOR GRIS
                                        const fontColor = isHidden ? '#999' : '#333';
                                        const textDecoration = isHidden ? 'line-through' : 'none';
                                        
                                        return {
                                            text: `${label} (${value || 0})`,
                                            fillStyle: backgroundColor,
                                            strokeStyle: backgroundColor, 
                                            lineWidth: 2, 
                                            fontColor: fontColor, 
                                            textDecoration: textDecoration, 
                                            hidden: isHidden, 
                                            index: i,
                                        };
                                    });
                                }
                                return [];
                            }
                        },
                        color: '#333',
                        padding: 15
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const motor = context.label.split(' (')[0];
                                const valor = context.raw;
                                return `${motor} tiene ${valor} propuestas registradas`;
                            }
                        }
                    },
                    title: {
                        display: true,
                        text: 'Propuestas por Motor',
                        padding: {
                            top: 10,  
                            bottom: 5 
                        },
                        font: {
                            size: 20, 
                            weight: 'bold' 
                        },
                        color: '#333333' 
                    }
                },
            }
        });
    }); */

    const IMAGEN_BASE64_CINTILLO = @json($base64_string); 
    // ******************************************************************
    
    document.addEventListener("DOMContentLoaded", function () {
        
        let motorPieChart = null; // Variable para almacenar la instancia del gráfico
        
        // --- 1. CONFIGURACIÓN E INICIALIZACIÓN DEL GRÁFICO (CHART.JS) ---
        
        const motores = @json($datos_motor->pluck('motor'));
        const cantidades = @json($datos_motor->pluck('cantidad_propuestas'));

        const canvasElement = document.getElementById('motorPieChart');
        if (!canvasElement) {
            console.error("El elemento canvas con ID 'motorPieChart' no fue encontrado.");
            return;
        }
        
        const ctx = canvasElement.getContext('2d');
        
        // Paleta de 17 colores de alto contraste
        const colores_contrastantes = [
            '#FF4136', '#0074D9', '#2ECC40', '#FFDC00', '#AAAAAA', 
            '#FF851B', '#B10DC9', '#7FDBFF', '#00A79D', '#85144b', 
            '#3D9970', '#F012BE', '#001f3f', '#D85500', '#B0D93B', 
            '#E0B86F', '#FFB8A5' 
        ];

        motorPieChart = new Chart(ctx, { 
            type: 'pie',
            data: {
                labels: motores,
                datasets: [{
                    data: cantidades,
                    backgroundColor: colores_contrastantes,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            usePointStyle: true,
                            generateLabels: function(chart) {
                                const data = chart.data;
                                const ds = data.datasets[0];
                                
                                if (data.labels.length && data.datasets.length) {
                                    return data.labels.map((label, i) => {
                                        const value = ds.data[i];
                                        const backgroundColor = colores_contrastantes[i % colores_contrastantes.length];
                                        const isHidden = chart.getDataVisibility(i) === false; 
                                        const fontColor = isHidden ? '#999' : '#333';
                                        const textDecoration = isHidden ? 'line-through' : 'none';
                                        
                                        return {
                                            text: `${label} (${value || 0})`,
                                            fillStyle: backgroundColor,
                                            strokeStyle: backgroundColor, 
                                            lineWidth: 2, 
                                            fontColor: fontColor, 
                                            textDecoration: textDecoration, 
                                            hidden: isHidden, 
                                            index: i,
                                        };
                                    });
                                }
                                return [];
                            }
                        },
                        color: '#333',
                        padding: 15
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const motor = context.label.split(' (')[0];
                                const valor = context.raw;
                                return `${motor} tiene ${valor} propuestas registradas`;
                            }
                        }
                    },
                    /* title: {
                        display: true,
                        text: 'Propuestas por Motor',
                        padding: { top: 10, bottom: 5 },
                        font: { size: 20, weight: 'bold' },
                        color: '#333333' 
                    } */
                },
            }
        });


        // --- 2. FUNCIONALIDAD DE DESCARGA PDF (JSPDF) ---
        
        const btn = document.getElementById('btnImprimir2');
        
        if (btn) {
            btn.addEventListener('click', function() {
                
                // 1. OBTENER LA IMAGEN DEL GRÁFICO ANTES DE CREAR EL PDF
                const chartImgData = motorPieChart.toBase64Image('image/png', 1.0);
                
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('l', 'mm', 'a4'); // Orientación HORIZONTAL

                // *** CORRECCIÓN CLAVE: DEFINIR pageWidth y pageHeight AQUÍ ***
                const pageWidth = doc.internal.pageSize.getWidth();
                const pageHeight = doc.internal.pageSize.getHeight();
                // *************************************************************

                const addHeaderFooterAndImage = () => {
                    // Estas variables ya no se definen localmente, se usan las del scope superior.
                    const totalPages = doc.internal.getNumberOfPages();
                    
                    // Lógica de Fecha (para el PIE DE PÁGINA)
                    const now = new Date();
                    const hora = now.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
                    const dia = now.getDate();
                    const mes = now.toLocaleDateString('es-ES', { month: 'long' });
                    const anio = now.getFullYear();
                    const fecha_formateada = `Fecha: ${dia} de ${mes} de ${anio} - ${hora}`;
                    
                    
                    for (let i = 1; i <= totalPages; i++) {
                        doc.setPage(i);
                        doc.setFontSize(10);
                        
                        // ====================================================
                        // === ENCABEZADO ===
                        // ====================================================
                        
                        // 1. AÑADIR IMAGEN CINTILLO (DE BORDE A BORDE)
                        if (IMAGEN_BASE64_CINTILLO && IMAGEN_BASE64_CINTILLO.length > 25) { 
                           doc.addImage(IMAGEN_BASE64_CINTILLO, 'PNG', 0, 5, pageWidth, 22); 
                        }
                        
                        // 2. Línea divisoria (en Y=27)
                        doc.setDrawColor(0, 122, 204); // Color azul
                        doc.setLineWidth(0.8);
                        doc.line(10, 27, pageWidth - 10, 27);
                        
                        
                        // ====================================================
                        // === PIE DE PÁGINA ===
                        // ====================================================
                        const footerY = pageHeight - 10;
                        const pageNumberText = `Página ${i} de ${totalPages}`;
                        
                        // Línea divisoria del pie de página
                        doc.setDrawColor(180); // Color gris claro
                        doc.setLineWidth(0.5);
                        doc.line(10, pageHeight - 20, pageWidth - 10, pageHeight - 20);

                        // Fecha y hora (Izquierda)
                        doc.text(fecha_formateada, 15, pageHeight - 7); 
                        
                        // Paginación (Derecha)
                        doc.text(pageNumberText, pageWidth - 15, pageHeight - 7, { align: "right" });
                    }
                    doc.setPage(1); 
                };

                // --- 3. CONTENIDO PRINCIPAL: TÍTULO Y GRÁFICO CENTRADO ---
                
                const MARGIN_TOP = 37; // Comienza un poco debajo de la línea Y=27
                const TITLE_TEXT = "Propuestas por Motor";
                const CHART_WIDTH_MM = 200; // Ancho fijo para el gráfico
                const CHART_HEIGHT_MM = 150; // Altura fija para el gráfico (ajustar si es necesario)
                
                // Calcular posición X para centrar el título y el gráfico
                const centerX = pageWidth / 2;
                
                // 3.1 Título Centrado
                doc.setFontSize(18);
                doc.text(TITLE_TEXT, centerX, MARGIN_TOP, { align: 'center' });
                
                // 3.2 Gráfico Centrado
                // ESTOS CÁLCULOS AHORA FUNCIONAN PORQUE 'pageWidth' ESTÁ DEFINIDO ARRIBA
                const chartX = (pageWidth - CHART_WIDTH_MM) / 2; // Posición X para centrar
                const chartY = MARGIN_TOP + 10; // Posición Y, dejando espacio para el título
                
                doc.addImage(
                    chartImgData, 
                    'PNG', 
                    chartX, 
                    chartY, 
                    CHART_WIDTH_MM, 
                    CHART_HEIGHT_MM 
                );
                
                // --- Ejecutar Encabezado y Pie de Página ---
                addHeaderFooterAndImage();
                doc.save("reporte_final.pdf");
                
                console.log("PDF generado exitosamente con el gráfico.");
            });
        }
    });
</script>






<script src="{{asset('js/loadDatatable.js')}}"></script>

@endsection

@section('footer')
@include('layouts.footer')
@endsection