window.addEventListener('load', function () {
    const configDataTable = {
        responsive: true,
        // info: false, // 🔴 Oculta el texto de información
        // lengthMenu: false, // 🔴 Oculta el texto de información
        // search: false, // 🔴 Oculta el texto de información
        // emptyTable: "", // 🔴 no mostrar nada cuando esté vacía
        // zeroRecords: "", // 🔴 no mostrar nada cuando no haya coincidencias
        language: {
            decimal: ",",
            thousands: ".",
            processing: "Procesando...",
            search: "Buscar:",
            lengthMenu: "Mostrar _MENU_ entradas",
            info: "Mostrando _START_ a _END_ de _TOTAL_ entradas",
            infoEmpty: "Mostrando 0 a 0 de 0 entradas",
            infoFiltered: "(filtrado de _MAX_ entradas totales)",
            loadingRecords: "Cargando...",

            paginate: { first: "«", previous: "‹", next: "›", last: "»" },
            aria: { sortAscending: ": activar para ordenar ascendente", sortDescending: ": activar para ordenar descendente" }
        }
    };

    const tableEl = document.querySelector('#myTable');
    if (window.DataTable && tableEl) {
        new DataTable(tableEl, configDataTable);
    } else {
        console.warn('DataTable no disponible o #myTable no encontrado.');
    }
});