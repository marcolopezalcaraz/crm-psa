$(document).ready(function() {
            $('#prospectosTable').DataTable({
                pageLength: 10,
                order: [[0, 'desc']], // Ordenar por RUC descendente
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'copy',
                        title: 'Clientes Potenciales - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8] // Excluir columna de acciones
                        }
                    },
                    {
                        extend: 'csv',
                        title: 'Clientes Potenciales - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'excel',
                        title: 'Clientes Potenciales - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'pdf',
                        title: 'Clientes Potenciales - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'print',
                        title: 'Clientes Potenciales - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    }
                ],
                language: {
                    "sProcessing":     "Procesando...",
                    "sLengthMenu":     "Mostrar _MENU_ registros",
                    "sZeroRecords":    "No se encontraron resultados",
                    "sEmptyTable":     "Ningún dato disponible en esta tabla",
                    "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                    "sInfoPostFix":    "",
                    "sSearch":         "Buscar:",
                    "sUrl":            "",
                    "sInfoThousands":  ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst":    "Primero",
                        "sLast":     "Último",
                        "sNext":     "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    },
                    "buttons": {
                        "copy": "Copiar",
                        "colvis": "Visibilidad"
                    }
                },
                buttons: {
                    copy: {
                        title: 'Copiar',
                        text: 'Copiar'
                    },
                    csv: {
                        title: 'Exportar CSV',
                        text: 'CSV'
                    },
                    excel: {
                        title: 'Exportar Excel',
                        text: 'Excel'
                    },
                    pdf: {
                        title: 'Exportar PDF',
                        text: 'PDF'
                    },
                    print: {
                        title: 'Imprimir',
                        text: 'Imprimir'
                    }
                }
            });
        });
