function verCliente(clienteId) {
            const clientePublico = !window.location.pathname.startsWith('/diseno/');
            // Mostrar modal
            $('#clienteDetalleModal').modal('show');
            
            // Cargar contenido del cliente
            $.ajax({
                url: '/clientes/reporte/detalle',
                type: 'GET',
                data: { id: clienteId },
                success: function(response) {
                    $('#clienteDetalleContent').html(response);
                    // Actualizar enlace de editar
                    $('#btnEditarCliente').attr('href', '/clientes/editar?id=' + encodeURIComponent(clienteId));
                },
                error: function() {
                    $('#clienteDetalleContent').html(
                        '<div class="alert alert-danger">' +
                        '<i class="fas fa-exclamation-triangle"></i> ' +
                        'Error al cargar los detalles del cliente.' +
                        '</div>'
                    );
                }
            });
        }
        function verProspecto(prospectoId) {
            // Mostrar modal
            $('#prospectoDetalleModal').modal('show');
            
            // Cargar contenido del prospecto
            $.ajax({
                url: 'prospectos/resumen',
                type: 'GET',
                data: { id: prospectoId },
                success: function(response) {
                    $('#prospectoDetalleContent').html(response);
                    // Actualizar enlace de editar
                    const prospectEditPath = window.location.pathname.startsWith('/diseno/')
                        ? '/prospectos/editar'
                        : '/prospectos/editar';
                    $('#btnEditarProspecto').attr('href', prospectEditPath + '?id=' + encodeURIComponent(prospectoId));
                },
                error: function() {
                    $('#prospectoDetalleContent').html(
                        '<div class="alert alert-danger">' +
                        '<i class="fas fa-exclamation-triangle"></i> ' +
                        'Error al cargar los detalles del prospecto.' +
                        '</div>'
                    );
                }
            });
        }
        function verContrato(contratoId) {
            const contratoPublico = !window.location.pathname.startsWith('/diseno/');
            // Mostrar modal
            $('#contratoDetalleModal').modal('show');
            
            // Cargar contenido del contrato
            $.ajax({
                url: '/contratos/resumen',
                type: 'GET',
                data: { id: contratoId },
                success: function(response) {
                    $('#contratoDetalleContent').html(response);
                    // Actualizar enlace de editar
                    $('#btnEditarContrato').attr('href', '/contratos/editar?id=' + encodeURIComponent(contratoId));
                },
                error: function() {
                    $('#contratoDetalleContent').html(
                        '<div class="alert alert-danger">' +
                        '<i class="fas fa-exclamation-triangle"></i> ' +
                        'Error al cargar los detalles del contrato.' +
                        '</div>'
                    );
                }
            });
        }
        // Fin de los controladores del dashboard administrativo.
