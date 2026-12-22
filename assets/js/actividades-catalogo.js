$(document).ready(function() {
            $('#actividadesTable').DataTable({
                language: {
                    url: '/assets/lib/datatables/i18n/es-ES.json'
                },
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50, 100],
                order: [[0, 'asc']],
                dom: 'lftip', // Solo muestra: length, filter, table, info, pagination
                buttons: [] // Sin botones de exportar
            });
        });
