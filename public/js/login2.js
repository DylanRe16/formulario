function login(cedula, clave) {
    // Buscar el ID nuevo que pusiste en el HTML
    const numInspectoriaInput = document.getElementById("num_inspectoria");
    const passwordInput = document.getElementById("password");

    let errores = [];

    const numInspectoria = numInspectoriaInput?.value.trim() || '';
    const password = passwordInput?.value.trim() || '';

    // Validar con el nombre nuevo
    if (!numInspectoria) {
        errores.push("Debe ingresar el número de inspectoría."); // AQUÍ CAMBIA EL MENSAJE
        numInspectoriaInput.style.borderBottom = "1px solid red";
    } else {
        numInspectoriaInput.style.borderBottom = "";
    }

    if (!password) {
        errores.push("Debe ingresar su contraseña.");
        passwordInput.style.borderBottom = "1px solid red";
    } else {
        passwordInput.style.borderBottom = "";
    }

    if (errores.length > 0) {
        mostrarErrores(errores);
        return false;
    }

    fetch(rutaIngresar, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        // Enviamos la clave que el controlador espera: 'num_inspectoria'
        body: JSON.stringify({ num_inspectoria: numInspectoria, password: password })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = data.redirect;
        } else {
            mostrarErrores([data.message]);
        }
    })
    .catch(error => {
        mostrarErrores(["Error de conexión."]);
    });

    return false;
}
// Función para mostrar errores en el contenedor de alertas
function mostrarErrores(mensajes) {
    const contenedorErrores = document.getElementById("contenedor-errores-js");
    if (contenedorErrores) {
        contenedorErrores.innerHTML = '<ul>' + mensajes.map(msg => `<li>${msg}</li>`).join('') + '</ul>';
        contenedorErrores.style.display = "block";
    }
}
