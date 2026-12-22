    $(document).ready(function() {
        var configNode = document.getElementById('clientes-editar-config');
        var clientesConfig = configNode ? JSON.parse(configNode.textContent || '{}') : {};
        // Función para actualizar la numeración de contactos
        function actualizarNumeracion() {
            $('#contactos-container .contacto-block').each(function(index) {
                $(this).find('h6').text('Contacto ' + (index + 1));
            });
        }

        // Función para actualizar la visibilidad de botones eliminar
        function actualizarBotonesEliminar() {
            var total = $('#contactos-container .contacto-block').length;
            $('#contactos-container .contacto-block').each(function() {
                if (total === 1) {
                    $(this).find('.eliminar-contacto').hide();
                } else {
                    $(this).find('.eliminar-contacto').show();
                }
            });
        }

        // Agregar contacto
        $('#agregarContacto').click(function() {
            var $primerBloque = $('#contactos-container .contacto-block:first');
            var $nuevo = $primerBloque.clone();
            $nuevo.find('input').val('');
            $('#contactos-container').append($nuevo);
            actualizarNumeracion();
            actualizarBotonesEliminar();
        });

        // Eliminar contacto
        $('#contactos-container').on('click', '.eliminar-contacto', function() {
            if ($('#contactos-container .contacto-block').length > 1) {
                $(this).closest('.contacto-block').remove();
                actualizarNumeracion();
                actualizarBotonesEliminar();
            }
        });

        // Inicializar
        actualizarBotonesEliminar();

        // Gestión del sistema de pestañas de categorías
        var categoriasAgregadas = [];
        var serviciosSeleccionados = {};

        // Cargar servicios existentes del cliente
        (clientesConfig.servicios || []).forEach(function(categoria) {
            agregarCategoria(categoria.categoria_id, categoria.categoria_nombre, categoria.servicios || []);
        });

        // Agregar nueva categoría
        $('#agregarCategoria').on('click', function() {
            mostrarModalCategoria();
        });

        function mostrarModalCategoria() {
            // Crear modal dinámicamente
            var modalHtml = `
                <div class="modal fade" id="modalCategoria" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Seleccionar Categoría</h5>
                                <button type="button" class="close" data-dismiss="modal">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="categoriaSelect">Categoría:</label>
                                    <select class="form-control" id="categoriaSelect">
                                        <option value="">Seleccione una categoría...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                <button type="button" class="btn btn-primary" id="confirmarCategoria">Agregar</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Remover modal anterior si existe
            $('#modalCategoria').remove();
            $('body').append(modalHtml);

            // Cargar categorías disponibles
            cargarCategoriasDisponibles();

            // Mostrar modal
            $('#modalCategoria').modal('show');
        }

        function cargarCategoriasDisponibles() {
            $.ajax({
                url: 'catalogos/categorias/disponibles',
                type: 'GET',
                success: function(response) {
                    $('#categoriaSelect').html(response);
                },
                error: function() {
                    $('#categoriaSelect').html('<option value="">Error al cargar categorías</option>');
                }
            });
        }

        // Confirmar selección de categoría
        $(document).on('click', '#confirmarCategoria', function() {
            var categoriaId = $('#categoriaSelect').val();
            var categoriaNombre = $('#categoriaSelect option:selected').text();

            if (!categoriaId) {
                alert('Debe seleccionar una categoría');
                return;
            }

            if (categoriasAgregadas.includes(categoriaId)) {
                alert('Esta categoría ya ha sido agregada');
                return;
            }

            agregarCategoria(categoriaId, categoriaNombre);
            $('#modalCategoria').modal('hide');
        });

        function agregarCategoria(categoriaId, categoriaNombre, serviciosExistentes = []) {
            categoriasAgregadas.push(categoriaId);
            serviciosSeleccionados[categoriaId] = serviciosExistentes;

            // Crear pestaña
            var tabId = 'categoria-' + categoriaId;
            var tabHtml = `
                <li class="nav-item">
                    <a class="nav-link" id="${tabId}-tab" data-toggle="tab" href="#${tabId}" role="tab">
                        <i class="fas fa-tag mr-1"></i>${categoriaNombre}
                        <button type="button" class="btn btn-sm btn-danger ml-2 eliminar-categoria" data-categoria="${categoriaId}" title="Eliminar categoría">
                            <i class="fas fa-times"></i>
                        </button>
                    </a>
                </li>
            `;

            // Crear contenido de pestaña
            var contentHtml = `
                <div class="tab-pane fade" id="${tabId}" role="tabpanel">
                    <div class="mt-3">
                        <h6>Servicios de ${categoriaNombre}</h6>
                        <select class="form-control servicios-select" data-categoria="${categoriaId}" multiple size="8">
                            <option value="">Cargando servicios...</option>
                        </select>
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle"></i> 
                            Mantén presionado Ctrl (Cmd en Mac) para seleccionar múltiples servicios
                        </small>
                    </div>
                </div>
            `;

            // Agregar pestaña y contenido
            $('#categoriasTabs').append(tabHtml);
            $('#categoriasTabContent').append(contentHtml);

            // Cargar servicios de la categoría
            cargarServiciosCategoria(categoriaId, serviciosExistentes);

            // Activar la nueva pestaña
            $('#' + tabId + '-tab').tab('show');
        }

        function cargarServiciosCategoria(categoriaId, serviciosExistentes = []) {
            $.ajax({
                url: 'catalogos/servicios/por-categoria',
                type: 'POST',
                data: { categoria_id: categoriaId },
                success: function(response) {
                    $('.servicios-select[data-categoria="' + categoriaId + '"]').html(response);
                    
                    // Marcar servicios existentes como seleccionados
                    if (serviciosExistentes.length > 0) {
                        var select = $('.servicios-select[data-categoria="' + categoriaId + '"]')[0];
                        serviciosExistentes.forEach(function(servicio) {
                            $(select).find('option[value="' + servicio.id + '"]').prop('selected', true);
                        });
                    }
                    
                    actualizarServiciosSeleccionados();
                },
                error: function() {
                    $('.servicios-select[data-categoria="' + categoriaId + '"]').html('<option value="">Error al cargar servicios</option>');
                    actualizarServiciosSeleccionados();
                }
            });
        }

        // Eliminar categoría
        $(document).on('click', '.eliminar-categoria', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            var categoriaId = $(this).data('categoria');
            var categoriaNombre = $(this).closest('.nav-link').contents().filter(function() {
                return this.nodeType === 3; // Solo texto
            }).first().text().trim();
            
            if (confirm('¿Está seguro de que desea eliminar la categoría "' + categoriaNombre + '" y todos sus servicios seleccionados?')) {
                eliminarCategoria(categoriaId);
            }
        });

        function eliminarCategoria(categoriaId) {
            // Remover de arrays
            categoriasAgregadas = categoriasAgregadas.filter(id => id !== categoriaId);
            delete serviciosSeleccionados[categoriaId];

            // Remover pestaña y contenido
            var tabId = 'categoria-' + categoriaId;
            $('#' + tabId + '-tab').parent().remove();
            $('#' + tabId).remove();

            // Si no hay más categorías, mostrar instrucciones
            if (categoriasAgregadas.length === 0) {
                $('#instrucciones-tab').tab('show');
            }

            actualizarServiciosSeleccionados();
        }

        // Manejar selección de servicios
        $(document).on('change', '.servicios-select', function() {
            var categoriaId = $(this).data('categoria');
            var servicios = [];
            
            $(this).find('option:selected').each(function() {
                servicios.push({
                    id: $(this).val(),
                    nombre: $(this).text()
                });
            });
            
            serviciosSeleccionados[categoriaId] = servicios;
            actualizarServiciosSeleccionados();
        });

        function actualizarServiciosSeleccionados() {
            const contenedor = document.getElementById('servicios_seleccionados');
            let todosLosServicios = [];
            
            // Consolidar todos los servicios seleccionados
            Object.keys(serviciosSeleccionados).forEach(categoriaId => {
                serviciosSeleccionados[categoriaId].forEach(servicio => {
                    todosLosServicios.push(servicio);
                });
            });
            
            if (todosLosServicios.length === 0) {
                contenedor.innerHTML = '<span class="text-muted">Ningún servicio seleccionado</span>';
                $('#total_servicios').text('0');
                return;
            }
            
            let html = '';
            todosLosServicios.forEach((servicio, index) => {
                html += `<div class="mb-1">
                            <span class="badge badge-primary">${servicio.nombre}</span>
                            <input type="hidden" name="servicios[]" value="${servicio.id}">
                            ${index < todosLosServicios.length - 1 ? '<br>' : ''}
                          </div>`;
            });
            
            contenedor.innerHTML = html;
            $('#total_servicios').text(todosLosServicios.length);
        }

        // Validación del formulario
        $('#clienteForm').on('submit', function(e) {
            var totalServicios = Object.values(serviciosSeleccionados).reduce((total, servicios) => total + servicios.length, 0);
            
            if (categoriasAgregadas.length === 0) {
                e.preventDefault();
                alert('Debe agregar al menos una categoría');
                return false;
            }
            
            if (totalServicios === 0) {
                e.preventDefault();
                alert('Debe seleccionar al menos un servicio');
                return false;
            }
        });
    });
