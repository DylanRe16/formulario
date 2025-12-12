
// {{-- todo: para obtener los datos de una persona y empresa --}}
document.addEventListener('DOMContentLoaded', () => {

    // const urlBasePersona = "{{ url('cnconstituyente/getPerson') }}";
    const btnBuscarPersona = document.getElementById('btnGetPerson');
    // const inputNacionalidad = document.getElementById('snacionalidad');
    const inputDocumento = document.getElementById('ndocumento');
    
    // const urlBaseEmpresa = "{{ url('cnconstituyente/getCompany') }}";
    // const btnBuscarEmpresa = document.getElementById('btnGetCompany');
    const inputRif = document.getElementById('srif');

    const containerPersona = document.getElementById('container_persona');

    const motor = document.getElementById("motor").value;
    const estado = document.getElementById("estado").value;

    const camposPersona = [
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'sexo',
        'fechanac'
    ];

    // const camposEmpresa = [
    //     'srazon_social',
    //     'sdenominacion_comercial',
    //     'entidad_nentidad',
    //     'municipio_nmunicipio',
    //     'parroquia_nparroquia',
    // ];

    // 🔹 Función reutilizable para limpiar los campos
    function limpiarCampos(campos) {
        campos.forEach(id => {
            const campo = document.getElementById(id);
            if (campo) campo.value = '';
        });
    }

    

    async function buscarPersona() {
        // const snacionalidad = inputNacionalidad.value.trim();
        const ndocumento = inputDocumento.value.trim();
        const originalText = btnBuscarPersona.innerHTML;

        try {
            const queryParams = new URLSearchParams({
                // snacionalidad,
                ndocumento
            });

            // Deshabilitar botón y mostrar indicador de carga
            btnBuscarPersona.disabled = true;
            btnBuscarPersona.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>';

            const response = await fetch(`${urlBasePersona}?${queryParams}`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const json = await response.json();
            console.log(json);

            if (json.success && json.persona) {
                const persona = json.persona;
                containerPersona.style.display = "block";

                camposPersona.forEach(id => {
                    const campo = document.getElementById(id);
                    if (campo && persona[id] !== undefined) {
                        // console.log("campo: ",campo);
                        campo.value = persona[id] ?? '';
                        campo.readOnly = true; 

                        if (campo.id === 'sexo') {
                            campo.value = persona[id];
                            campo.disabled = true;
                            document.getElementById('sexo_hidden').value = persona[id];
                        }

                    }
                });



                Swal.fire({
                    toast: true,
                    position: 'bottom-end',
                    icon: 'success',
                    title: json.message || 'Datos encontrados.',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });

                // showToast('Persona encontrada correctamente.', 'success');
            } else {
                limpiarCampos(camposPersona);
                containerPersona.style.display = "block";
                camposPersona.forEach(id => {
                    const campo = document.getElementById(id);
                    if (campo) {
                        // console.log("campo: ",campo);
                        campo.readOnly = false; 
                        campo.disabled = false; 

                        // if (campo.id === 'fechanac') {
                        //     document.getElementById('fechanacContainer').style.display = 'block';
                        //     campo.readOnly = false; 
                        //     campo.disabled = false;     
                        // }
                    }
                });
                // alert(json.message || '');
                Swal.fire({
                    toast: true,
                    position: 'bottom-end',
                    icon: 'warning',
                    title: json.message || 'No se encontraron datos para el documento.',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
                // showToast(json.message || 'No se encontraron datos para el documento.', 'warning');
            }

        } catch (error) {
            console.error('Error al obtener los datos:', error);
            limpiarCampos(camposPersona);
            containerPersona.style.display = "none";
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'error',
                title: 'Ocurrió un error al intentar obtener los datos.',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
            // showToast('Ocurrió un error al intentar obtener los datos.', 'error');
        } finally {
            // Rehabilitar botón y restaurar texto original
            btnBuscarPersona.disabled = false;
            btnBuscarPersona.innerHTML = originalText;
        }
    }


    // todo: Asignar evento para buscar la persona
    btnBuscarPersona.addEventListener('click', buscarPersona);


    // todo: Funcion para validar campos obligatorios

    function validarCamposObligatorios(campos) {
        let valido = true;
        let mensajes = [];

        campos.forEach(id => {
            const campo = document.getElementById(id);
            if (!campo.value.trim()) {
                valido = false;
                mensajes.push(`El campo ${id} es obligatorio\n`);
                campo.classList.add("is-invalid"); // opcional: marcar en rojo
            } else {
                campo.classList.remove("is-invalid");
            }
        });

        return { valido, mensajes };
    }


    // todo: Logica para agregar maximo 3 personas y se muestre en la vista
    const btnCargar = document.getElementById("btn-cargar");
    const tableBody = document.querySelector("#myTable tbody");

    // Array para almacenar las personas
    let personas = [];

    btnCargar.addEventListener("click", function () {
        // Validar máximo 3 personas
        const motor = document.getElementById("motor").value;
        const estado = document.getElementById("estado").value;

        // motor 37 (MINERO Y DE LAS INDUSTRIAS BASICAS ) | estado 70000 (BOLIVAR)
        // Validamos para permitir hasta 18 personas en el estado Bolivar y motor Minero y de las Industrias Basicas
        if(motor == 37 && estado == 70000){ 
            if (personas.length >= 22) {
                Swal.fire({
                    toast: true,
                    position: 'bottom-end',
                    icon: 'warning',
                    title: 'Solo puedes cargar máximo 22 delegados para este estado y motor seleccionado.',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
                // alert("Solo puedes cargar máximo 3 personas.");
                return;
            }
        } else if (personas.length >= 3) {
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'warning',
                title: 'Solo puedes cargar máximo 3 personas.',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
            // alert("Solo puedes cargar máximo 3 personas.");
            return;
        }

        // ! agregar validaciones de campos obligatorios
        const camposObligatoriosPersona = [
            'primer_nombre',
            'primer_apellido',
            'sexo',
            'ndocumento',
        ];

        const { valido, mensajes } = validarCamposObligatorios(camposObligatoriosPersona);

        if (!valido) {
            // alert(mensajes.join("\n"));
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'warning',
                title: mensajes.join("\n"),
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
            return;
        }

        // Capturar valores
        const persona = {
            primer_nombre: document.getElementById("primer_nombre").value,
            segundo_nombre: document.getElementById("segundo_nombre").value,
            primer_apellido: document.getElementById("primer_apellido").value,
            segundo_apellido: document.getElementById("segundo_apellido").value,
            sexo: document.getElementById("sexo").value,
            documento: document.getElementById("ndocumento").value, 
            fechanac: document.getElementById("fechanac").value 
        };


        // Validar que no se repita el documento
        const existe = personas.some(p => p.documento === persona.documento);
        if (existe) {
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'warning',
                title: 'El número de documento ya está registrado.',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
            // alert("El número de documento ya está registrado.");
            return;
        }

        // Agregar al array
        personas.push(persona);

        // Insertar fila en la tabla
        const row = document.createElement("tr");
        row.dataset.doc = persona.documento; // aquí guardamos el documento en la fila
        row.innerHTML = `
            <td>${personas.length}</td>
            <td>${persona.documento}</td>
            <td>${persona.primer_nombre} ${persona.segundo_nombre}</td>
            <td>${persona.primer_apellido} ${persona.segundo_apellido}</td>
            <td class="text-center">
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-secondary btn-eliminar">Eliminar</button>
                </div>
            </td>
        `;
        tableBody.appendChild(row);
        containerPersona.style.display = "none";

        console.log("Personas cargadas:", personas);
    });


    // todo: Delegación de eventos para eliminar
    tableBody.addEventListener("click", function (e) {
        if (e.target.classList.contains("btn-eliminar")) {
            const row = e.target.closest("tr");
            const documento = row.dataset.doc; // ✅ obtenemos el documento exacto

            // Eliminar del array (reasignando el resultado)
            personas = personas.filter(p => p.documento !== documento);

            // Eliminar la fila de la tabla
            row.remove();

            // Reordenar numeración
            [...tableBody.rows].forEach((r, i) => {
                r.cells[0].textContent = i + 1;
            });

            console.log("Personas después de eliminar:", personas);
        }
    });



    const form = document.getElementById("form-ams");

    form.addEventListener('submit', guardarEntidadMotor);
    
    
    /* !colocar en el layout base  o en create.blade.php
    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <!-- otros meta tags -->
    </head>
     */

    // !CONTINUAR DESPUES CON ESTO PARA HACER EL GUDARDADO ASINCRONO DE ENTIDAD MOTOR
    // Función para limpiar errores de validación
    function limpiarErroresValidacion() {
        // Remover clases is-invalid de todos los campos
        document.querySelectorAll('.is-invalid').forEach(el => {
            el.classList.remove('is-invalid');
        });
        
        // Remover mensajes de error existentes
        document.querySelectorAll('.invalid-feedback').forEach(el => {
            el.remove();
        });
    }

    // Función para mostrar errores de validación
    function mostrarErroresValidacion(errors) {
        limpiarErroresValidacion();
        
        Object.keys(errors).forEach(field => {
            const campo = document.querySelector(`[name="${field}"]`);
            if (campo) {
                // Agregar clase is-invalid
                campo.classList.add('is-invalid');
                
                // Crear y agregar mensaje de error
                const errorDiv = document.createElement('div');
                errorDiv.className = 'invalid-feedback';
                errorDiv.textContent = errors[field][0]; // Mostrar el primer error
                
                // Insertar el mensaje después del campo
                campo.parentNode.appendChild(errorDiv);
                
                // Para select, también agregar el mensaje después del select
                if (campo.tagName === 'SELECT') {
                    campo.parentNode.appendChild(errorDiv);
                }
            }
        });
    }

    async function guardarEntidadMotor(e) {
        e.preventDefault();
        
        const btnGuardarEM = document.getElementById('btnGuardarEM');
        const originalText = btnGuardarEM.innerHTML;

        try {
            // Limpiar errores previos
            limpiarErroresValidacion();
            
            // Deshabilitar botón y mostrar indicador de carga
            btnGuardarEM.disabled = true;
            btnGuardarEM.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Guardando...';
            
            // Validar que haya personas cargadas
            // const motor = document.getElementById("motor").value;
            // const estado = document.getElementById("estado").value;
            
            // if (motor == 37 && estado == 70000) {
            //     if (personas.length > 18) {
            //         throw new Error('Solo puedes cargar máximo 18 delegados para este estado y motor seleccionado.');
            //     }
            // } else if (personas.length < 3) {
            //     throw new Error('Se deben registrar 3 delegados.');
            // }
            
            // Inyectar los delegados al input hidden
            document.getElementById('personasInput').value = JSON.stringify(personas);

            const formData = new FormData(e.target);

            const response = await fetch(urlBaseEntidadMotor, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const json = await response.json();

            if (!response.ok) {
                // Si hay errores de validación (422)
                if (response.status === 422 && json.errors) {
                    mostrarErroresValidacion(json.errors);
                    
                    Swal.fire({
                        toast: true,
                        position: 'bottom-end',
                        icon: 'warning',
                        title: json.message || 'Por favor corrige los errores en el formulario',
                        showConfirmButton: false,
                        timer: 5000,
                        timerProgressBar: true
                    });
                    return;
                }
                
                // Otros errores
                throw new Error(json.message || `Error HTTP: ${response.status}`);
            }

            // Si todo salió bien
            if (json.success) {
                limpiarErroresValidacion();
                
                // Swal.fire({
                //     toast: true,
                //     position: 'bottom-end',
                //     icon: 'success',
                //     title: json.message || 'Datos guardados con éxito.',
                //     showConfirmButton: false,
                //     timer: 3000,
                //     timerProgressBar: true
                // });

                Swal.fire({
                    // position: "top-end",
                    icon: "success",
                    title: json.message || 'Datos guardados con éxito.',
                    showConfirmButton: false,
                    timer: 3000
                });

                // Redirección automática después de 2 segundos
                setTimeout(() => {
                    if (json.redirect) {
                        window.location.href = json.redirect;
                    } else {
                        window.location.href = '/aes';
                    }
                }, 3000);
            } else {
                Swal.fire({
                    toast: true,
                    position: 'bottom-end',
                    icon: 'warning',
                    title: json.message || 'Error al crear registro.',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
            }

        } catch (error) {
            console.error('Error al guardar los datos:', error);
            
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'error',
                title: error.message || 'Error al guardar los datos',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        } finally {
            // Rehabilitar botón y restaurar texto original
            btnGuardarEM.disabled = false;
            btnGuardarEM.innerHTML = originalText;
        }
    }


});