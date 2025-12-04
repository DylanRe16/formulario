
// {{-- todo: para obtener los datos de una persona y empresa --}}
document.addEventListener('DOMContentLoaded', () => {

    // const urlBasePersona = "{{ url('cnconstituyente/getPerson') }}";
    const btnBuscarPersona = document.getElementById('btnGetPerson');
    const inputNacionalidad = document.getElementById('snacionalidad');
    const inputDocumento = document.getElementById('ndocumento');
    
    // const urlBaseEmpresa = "{{ url('cnconstituyente/getCompany') }}";
    const btnBuscarEmpresa = document.getElementById('btnGetCompany');
    const inputRif = document.getElementById('srif');

    const containerPersona = document.getElementById('container_persona');

    const camposPersona = [
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'sexo',
        'fechanac'
    ];

    const camposEmpresa = [
        'srazon_social',
        'sdenominacion_comercial',
        'entidad_nentidad',
        'municipio_nmunicipio',
        'parroquia_nparroquia',
    ];

    // 🔹 Función reutilizable para limpiar los campos
    function limpiarCampos(campos) {
        campos.forEach(id => {
            const campo = document.getElementById(id);
            if (campo) campo.value = '';
        });
    }

    // 🔹 Función principal de búsqueda
    async function buscarEmpresa() {
        const srif = inputRif.value.trim();
        const originalText = btnBuscarEmpresa.innerHTML;
        // console.log(srif);

        try {
            // Deshabilitar botón y mostrar indicador de carga
            btnBuscarEmpresa.disabled = true;
            btnBuscarEmpresa.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>';

            const queryParams = new URLSearchParams({
                srif
            });

            const response = await fetch(`${urlBaseEmpresa}?${queryParams}`);

            if (!response.ok) {
                throw new Error(`Error HTTP: ${response.status}`);
            }

            const json = await response.json();
            console.log(json);

            if (json.success && json.company) {
                const company = json.company;
                // console.log(company.estado);
                camposEmpresa.forEach(id => {
                    const campo = document.getElementById(id);
                    console.log(campo.id,' ', company[id]);
                    if (campo && company[id] !== undefined) {
                        if(campo.id == 'estado'){
                            // Asignar el valor al select de estado
                            console.log("estadoId: " + campo);
                            campo.value = company[id]?.toString().trim() ?? '';
                            
                        } else {
                        campo.value = company[id] ?? '';
                        // console.log('no salio');
                        // console.log(company.entidad_nentidad);
                        }
                    }
                });
                Swal.fire({
                    title: "Éxito!",
                    text: "Empresa encontrada correctamente!",
                    icon: "success"
                });

                // Swal.fire({
                //     toast: true,
                //     position: 'bottom-end',
                //     icon: 'success',
                //     title: 'Empresa encontrada correctamente.',
                //     showConfirmButton: false,
                //     timer: 4000,
                //     timerProgressBar: true
                // });
                // showToast('Empresa encontrada correctamente.', 'success');
            } else {
                limpiarCampos(camposEmpresa);
                // Swal.fire({
                //     title: "Advertencia!",
                //     text: json.message,
                //     icon: "warning"
                // });
                // alert(json.message || '');
                Swal.fire({
                    toast: true,
                    position: 'bottom-end',
                    icon: 'warning',
                    title: json.message,
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });
                // showToast(json.message || 'No se encontraron datos para el rif.', 'warning');
            }

        } catch (error) {
            console.error('Error al obtener los datos:', error);
            limpiarCampos(camposEmpresa);
            // Swal.fire({
            //         title: "Error!",
            //         text: error,
            //         icon: "error"
            //     });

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
            btnBuscarEmpresa.disabled = false;
            btnBuscarEmpresa.innerHTML = originalText;
        }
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


    // 🔹 Asignar evento
    btnBuscarPersona.addEventListener('click', buscarPersona);
    // btnBuscarEmpresa.addEventListener('click', buscarEmpresa);




    // todo: Logica para agregar maximo 3 personas y se muestre en la vista
    const btnCargar = document.getElementById("btn-cargar");
    const tableBody = document.querySelector("#myTable tbody");

    // Array para almacenar las personas
    let personas = [];

    btnCargar.addEventListener("click", function () {
        // Validar máximo 3 personas
        if (personas.length >= 3) {
            alert("Solo puedes cargar máximo 3 personas.");
            return;
        }

        // Capturar valores
        const persona = {
            primer_nombre: document.getElementById("primer_nombre").value,
            segundo_nombre: document.getElementById("segundo_nombre").value,
            primer_apellido: document.getElementById("primer_apellido").value,
            segundo_apellido: document.getElementById("segundo_apellido").value,
            sexo: document.getElementById("sexo").value,
            documento: document.getElementById("ndocumento").value // ejemplo: generar nro documento
        };


        // Validar que no se repita el documento
        const existe = personas.some(p => p.documento === persona.documento);
        if (existe) {
            alert("El número de documento ya está registrado.");
            return;
        }

        // Agregar al array
        personas.push(persona);

        // Insertar fila en la tabla
    const row = document.createElement("tr");
    row.dataset.doc = persona.documento; // 🔴 aquí guardamos el documento en la fila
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

    // Delegación de eventos para eliminar
    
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

        form.addEventListener("submit", function (e) {
                // Validar campos obligatorios
            // e.preventDefault();
            const camposObligatorios = ["estado", "municipio", "motor","srespuesta1","srespuesta2","srespuesta3"];
            let valido = true;
            let mensajes = [];

            camposObligatorios.forEach(id => {
                const campo = document.getElementById(id);
                if (!campo.value.trim()) {
                    valido = false;
                    mensajes.push(`El campo ${id} es obligatorio`);
                    campo.classList.add("is-invalid"); // opcional: marcar en rojo
                } else {
                    campo.classList.remove("is-invalid");
                }
            });

            if (!valido) {
                e.preventDefault(); // detener envío
                alert(mensajes.join("\n"));
                return;
            }

            // Convertir el array a JSON y guardarlo en el input oculto
            document.getElementById("personasInput").value = JSON.stringify(personas);
            

            if(personas.length !== 3){
                e.preventDefault(); // detener envío
                alert("Debes registrar exactamente 3 delegados.");
                return;
            }
        });


});