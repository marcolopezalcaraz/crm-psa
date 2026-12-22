        // =====================================================
        // SISTEMA DE MÚLTIPLES SERVICIOS
        // =====================================================
        
        // Gestión del sistema de pestañas de categorías
        var categoriasAgregadas = [];
        var serviciosSeleccionados = {};

        // Cargar servicios existentes al cargar la página
        $(document).ready(function() {
            cargarServiciosExistentes();
        });

        function cargarServiciosExistentes() {
            const serviciosExistentes = JSON.parse($('#servicios_existentes').val() || '[]');
            if (serviciosExistentes.length > 0) {
                // Agrupar servicios por categoría
                const serviciosPorCategoria = {};
                serviciosExistentes.forEach(servicio => {
                    if (!serviciosPorCategoria[servicio.categoria_id]) {
                        serviciosPorCategoria[servicio.categoria_id] = [];
                    }
                    serviciosPorCategoria[servicio.categoria_id].push(servicio);
                });

                // Crear pestañas para cada categoría existente
                Object.keys(serviciosPorCategoria).forEach(categoriaId => {
                    const servicios = serviciosPorCategoria[categoriaId];
                    const categoriaNombre = servicios[0].categoria_nombre;
                    
                    // Agregar categoría
                    categoriasAgregadas.push(categoriaId);
                    serviciosSeleccionados[categoriaId] = servicios.map(s => ({
                        id: s.servicio_id,
                        nombre: s.servicio_nombre
                    }));

                    // Crear pestaña
                    const tabId = 'categoria-' + categoriaId;
                    const tabHtml = `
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
                    const contentHtml = `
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
                    cargarServiciosCategoria(categoriaId, servicios);
                });

                // Actualizar visualización
                actualizarServiciosSeleccionados();
            }
        }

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

        function agregarCategoria(categoriaId, categoriaNombre) {
            categoriasAgregadas.push(categoriaId);
            serviciosSeleccionados[categoriaId] = [];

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
            cargarServiciosCategoria(categoriaId);

            // Hacer activa la nueva pestaña
            $('#' + tabId + '-tab').tab('show');
        }

        function cargarServiciosCategoria(categoriaId, serviciosExistentes = null) {
            $.ajax({
                url: 'catalogos/servicios/por-categoria',
                type: 'GET',
                data: { categoria_id: categoriaId },
                success: function(response) {
                    $('.servicios-select[data-categoria="' + categoriaId + '"]').html(response);
                    
                    // Si hay servicios existentes, marcarlos como seleccionados
                    if (serviciosExistentes) {
                        serviciosExistentes.forEach(servicio => {
                            $(`.servicios-select[data-categoria="${categoriaId}"] option[value="${servicio.servicio_id}"]`).prop('selected', true);
                        });
                    }
                },
                error: function() {
                    $('.servicios-select[data-categoria="' + categoriaId + '"]').html('<option value="">Error al cargar servicios</option>');
                }
            });
        }

        // Eliminar categoría
        $(document).on('click', '.eliminar-categoria', function() {
            var categoriaId = $(this).data('categoria');
            var categoriaNombre = $(this).closest('.nav-link').find('i.fa-tag').next().text().trim();
            
            if (confirm('¿Está seguro de que desea eliminar la categoría "' + categoriaNombre + '" y todos sus servicios seleccionados?')) {
                // Remover pestaña y contenido
                var tabId = 'categoria-' + categoriaId;
                $('#' + tabId + '-tab').remove();
                $('#' + tabId).remove();
                
                // Remover de arrays
                var index = categoriasAgregadas.indexOf(categoriaId);
                if (index > -1) {
                    categoriasAgregadas.splice(index, 1);
                }
                delete serviciosSeleccionados[categoriaId];
                
                // Actualizar servicios seleccionados
                actualizarServiciosSeleccionados();
                
                // Si no hay más categorías, mostrar instrucciones
                if (categoriasAgregadas.length === 0) {
                    $('#instrucciones-tab').tab('show');
                }
            }
        });

        // Manejar selección de servicios
        $(document).on('change', '.servicios-select', function() {
            var categoriaId = $(this).data('categoria');
            var servicios = [];
            
            $(this).find('option:selected').each(function() {
                if ($(this).val()) {
                    servicios.push({
                        id: $(this).val(),
                        nombre: $(this).text()
                    });
                }
            });
            
            serviciosSeleccionados[categoriaId] = servicios;
            actualizarServiciosSeleccionados();
        });

        function actualizarServiciosSeleccionados() {
            const contenedor = document.getElementById('serviciosSeleccionados');
            let todosLosServicios = [];
            
            // Consolidar todos los servicios seleccionados
            Object.keys(serviciosSeleccionados).forEach(categoriaId => {
                serviciosSeleccionados[categoriaId].forEach(servicio => {
                    todosLosServicios.push(servicio);
                });
            });
            
            if (todosLosServicios.length === 0) {
                contenedor.innerHTML = '<span class="text-muted">Ningún servicio seleccionado</span>';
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
        }

        // Validación del formulario
        $('#prospectoForm').on('submit', function(e) {
            var totalServicios = Object.values(serviciosSeleccionados).reduce((total, servicios) => total + servicios.length, 0);
            
            if (totalServicios === 0) {
                e.preventDefault();
                alert('Debe seleccionar al menos un servicio');
                return false;
            }
        });
