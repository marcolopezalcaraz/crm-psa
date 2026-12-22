$.extend(true, $.fn.dataTable.defaults, {
    language: {
        url: '/assets/lib/datatables/i18n/es-ES.json'
    },
    pageLength: 25,
    responsive: true,
    dom: 'Bfrtip',
    buttons: [
        {
            extend: 'copy',
            text: '<i class="fas fa-copy"></i> Copiar',
            className: 'btn btn-sm btn-outline-secondary'
        },
        {
            extend: 'csv',
            text: '<i class="fas fa-file-csv"></i> CSV',
            className: 'btn btn-sm btn-outline-secondary'
        },
        {
            extend: 'excel',
            text: '<i class="fas fa-file-excel"></i> Excel',
            className: 'btn btn-sm btn-outline-secondary'
        },
        {
            extend: 'pdf',
            text: '<i class="fas fa-file-pdf"></i> PDF',
            className: 'btn btn-sm btn-outline-secondary'
        },
        {
            extend: 'print',
            text: '<i class="fas fa-print"></i> Imprimir',
            className: 'btn btn-sm btn-outline-secondary'
        }
    ]
});

// Función para inicializar DataTables con configuración personalizada
function initDataTable(selector, options = {}) {
    const defaultOptions = {
        language: {
            url: '/assets/lib/datatables/i18n/es-ES.json'
        },
        pageLength: 25,
        responsive: true,
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    };
    
    const finalOptions = $.extend(true, {}, defaultOptions, options);
    return $(selector).DataTable(finalOptions);
}
