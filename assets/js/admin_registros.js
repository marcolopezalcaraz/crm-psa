$(document).ready(function() {
            $('#registrosTable').DataTable({
                pageLength: 10,
                order: [[0, 'desc'], [6, 'desc']], // Ordenar por fecha descendente, luego por hora inicio (ajustado por nueva columna)
                dom: 'Bfrtip',
                buttons: [
                    {
                        extend: 'copy',
                        title: 'Registros de Actividades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8] // Incluir todas las columnas incluyendo mes
                        }
                    },
                    {
                        extend: 'csv',
                        title: 'Registros de Actividades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'excel',
                        title: 'Registros de Actividades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'pdf',
                        title: 'Registros de Actividades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'print',
                        title: 'Registros de Actividades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    }
                ],
                language: {
                    url: '/assets/lib/datatables/i18n/es-ES.json'
                }
            });
        });
