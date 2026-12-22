        $(document).ready(function() {
            $('#verClientes').DataTable({
                dom: 'Bfrtip',
                buttons: [{
                    extend: 'excelHtml5',
                    text: 'Exportar a Excel',
                    titleAttr: 'Exportar a Excel',
                    className: 'btn btn-success btn-sm'
                }],
                language: {
                    url: '/assets/lib/datatables/i18n/es-ES.json'
                },
                responsive: true,
                pageLength: 10,
                order: [
                    [2, 'asc']
                ] // Ordenar por nombre de cliente
            });
        });

        $(document).ready(function() {
            $('.ver-detalle-cliente').on('click', function(e) {
                e.preventDefault();
                var clienteId = $(this).data('id');
                $('#detalleClienteBody').html('<div class="text-center text-secondary"><i class="fas fa-spinner fa-spin"></i> Cargando...</div>');
                $('#modalDetalleCliente').modal('show');
                $.get(window.location.pathname.startsWith('/diseno/')
                    ? '/clientes/detalle'
                    : '/clientes/detalle', {
                    cliente_id: clienteId
                }, function(data) {
                    $('#detalleClienteBody').html(data);
                });
            });
        });
