const contratosDashboardDatos=JSON.parse(document.getElementById('contratosDashboardDatos').textContent||'{}');
$(document).ready(function() {
            // Inicializar DataTable
            $('#contratosTable').DataTable({
                "language": {
                    "url": "/assets/lib/datatables/i18n/es-ES.json"
                },
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
                "order": [[0, "desc"]], // Ordenar por número de contrato descendente
                "columnDefs": [
                    { "orderable": false, "targets": [13, 14] },
                    { "type": "date", "targets": [9, 10] },
                    { "type": "num", "targets": [2, 4, 5, 11] }
                ],
                "dom": 'Bfrtip',
                "buttons": [
                    {
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Contratos - ' + contratosDashboardDatos.fecha + '',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
                        }
                    },
                    {
                        extend: 'pdf',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        title: 'Contratos - ' + contratosDashboardDatos.fecha + '',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
                        }
                    },
                    {
                        extend: 'print',
                        text: '<i class="fas fa-print"></i> Imprimir',
                        className: 'btn btn-info btn-sm',
                        title: 'Contratos - ' + contratosDashboardDatos.fecha + '',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
                        }
                    }
                ],
                "responsive": true,
                "scrollX": true
            });
        });

        function exportarTabla() {
            $('#contratosTable').DataTable().button('.buttons-excel').trigger();
        }

        function imprimirTabla() {
            $('#contratosTable').DataTable().button('.buttons-print').trigger();
        }
