$(document).ready(function() {
        var dtOptions = {
            language: { url: '/assets/lib/datatables/i18n/es-ES.json' },
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fas fa-file-excel" aria-hidden="true"></i> Excel',
                    className: 'btn-export-contract btn-export-contract-excel',
                    exportOptions: { columns: ':not(:last-child)' }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class="fas fa-file-pdf" aria-hidden="true"></i> PDF',
                    className: 'btn-export-contract btn-export-contract-pdf',
                    exportOptions: { columns: ':not(:last-child)' },
                    orientation: 'landscape',
                    pageSize: 'A4'
                }
            ]
        };
        if ($('#tablaContratos').length) {
            $('#tablaContratos').DataTable($.extend({}, dtOptions, { order: [[0, 'asc']] }));
        }
    });
