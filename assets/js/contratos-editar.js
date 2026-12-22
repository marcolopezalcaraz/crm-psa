// Variables globales para múltiples servicios
    let categoriasAgregadas = [];
    let serviciosSeleccionados = {};

    // Cargar servicios existentes del contrato
    document.addEventListener('DOMContentLoaded', function() {
        cargarServiciosExistentes();
        
        // Inicializar campos de moneda
        const moneda = document.getElementById('moneda').value;
        if (moneda === 'USD') {
            document.getElementById('tipo_cambio_group').style.display = 'block';
            document.getElementById('valor_equivalente_group').style.display = 'block';
            calcularValorEquivalente();
        }
        
        // Inicializar campo hidden del valor contratado
        const valorDisplay = document.getElementById('valor_contratado_display').value;
        if (valorDisplay) {
            document.getElementById('valor_contratado').value = valorDisplay.replace(/[^\d]/g, '');
        }
        
        // Inicializar equipo asignado
        actualizarUsuariosSeleccionados();
    });

    // Formatear valor contratado con puntos de miles
    document.getElementById('valor_contratado_display').addEventListener('input', function(e) {
        let valor = e.target.value.replace(/[^\d]/g, ''); // Solo números
        
        if (valor) {
            // Formatear con puntos de miles
            valor = parseInt(valor).toLocaleString('es-PY');
            e.target.value = valor;
            
            // Actualizar campo hidden con valor sin formato
            document.getElementById('valor_contratado').value = valor.replace(/[^\d]/g, '');
        } else {
            document.getElementById('valor_contratado').value = '';
        }
        
        // Calcular valor equivalente
        calcularValorEquivalente();
    });

    // Gestión de monedas duales
    document.getElementById('moneda').addEventListener('change', function() {
        const moneda = this.value;
        const simboloMoneda = document.getElementById('simbolo_moneda');
        const tipoCambioGroup = document.getElementById('tipo_cambio_group');
        const valorEquivalenteGroup = document.getElementById('valor_equivalente_group');
        
        if (moneda === 'USD') {
            simboloMoneda.textContent = '$';
            tipoCambioGroup.style.display = 'block';
            valorEquivalenteGroup.style.display = 'block';
            calcularValorEquivalente();
        } else {
            simboloMoneda.textContent = '₲';
            tipoCambioGroup.style.display = 'none';
            valorEquivalenteGroup.style.display = 'none';
            document.getElementById('valor_equivalente').value = '';
        }
    });

    // Calcular valor equivalente cuando cambia el valor o tipo de cambio
    document.getElementById('tipo_cambio').addEventListener('input', calcularValorEquivalente);

    function calcularValorEquivalente() {
        const moneda = document.getElementById('moneda').value;
        const valor = parseFloat(document.getElementById('valor_contratado_display').value.replace(/[^\d]/g, '')) || 0;
        const tipoCambio = parseFloat(document.getElementById('tipo_cambio').value) || 7000;
        const valorEquivalente = document.getElementById('valor_equivalente');
        
        if (moneda === 'USD' && valor > 0 && tipoCambio > 0) {
            const equivalente = valor * tipoCambio;
            valorEquivalente.value = equivalente.toLocaleString('es-PY', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            });
        } else {
            valorEquivalente.value = '';
        }
    }

    // Gestión del equipo asignado
    document.getElementById('equipo_asignado').addEventListener('change', function() {
        actualizarUsuariosSeleccionados();
    });

    function actualizarUsuariosSeleccionados() {
        const select = document.getElementById('equipo_asignado');
        const contenedor = document.getElementById('usuarios_seleccionados');
        const seleccionados = Array.from(select.selectedOptions);
        
        if (seleccionados.length === 0) {
            contenedor.innerHTML = '<span class="text-muted">Ningún usuario seleccionado</span>';
            return;
        }
        
        let html = '';
        seleccionados.forEach((option, index) => {
            html += `<div class="mb-1">
                        <span class="badge badge-primary">${option.text}</span>
                        ${index < seleccionados.length - 1 ? '<br>' : ''}
                      </div>`;
        });
        
        contenedor.innerHTML = html;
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

    function agregarCategoria(categoriaId, categoriaNombre, serviciosExistentes = []) {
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
        cargarServiciosCategoria(categoriaId, serviciosExistentes);

        // Hacer activa la nueva pestaña
        $('#' + tabId + '-tab').tab('show');
    }

    function cargarServiciosCategoria(categoriaId, serviciosExistentes = []) {
        $.ajax({
            url: 'catalogos/servicios/por-categoria',
            type: 'GET',
            data: { categoria_id: categoriaId },
            success: function(response) {
                $('.servicios-select[data-categoria="' + categoriaId + '"]').html(response);
                
                // Marcar servicios existentes como seleccionados
                if (serviciosExistentes.length > 0) {
                    serviciosExistentes.forEach(function(servicio) {
                        $('.servicios-select[data-categoria="' + categoriaId + '"] option[value="' + servicio.id + '"]').prop('selected', true);
                    });
                    
                    // Actualizar servicios seleccionados
                    serviciosSeleccionados[categoriaId] = serviciosExistentes;
                    actualizarServiciosSeleccionados();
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
        var contenedor = $('#servicios_seleccionados_panel');
        var totalElement = $('#total_servicios');
        var todosLosServicios = [];
        
        // Recopilar todos los servicios seleccionados
        Object.values(serviciosSeleccionados).forEach(function(servicios) {
            todosLosServicios = todosLosServicios.concat(servicios);
        });
        
        if (todosLosServicios.length === 0) {
            contenedor.html('<span class="text-muted">Ningún servicio seleccionado</span>');
            totalElement.text('0');
            return;
        }
        
        // Crear elementos hidden para el formulario
        var html = '';
        todosLosServicios.forEach(function(servicio) {
            html += '<input type="hidden" name="servicios[]" value="' + servicio.id + '">';
        });
        
        // Agregar lista visual de servicios
        html += '<div class="mt-2">';
        Object.entries(serviciosSeleccionados).forEach(function([categoriaId, servicios]) {
            if (servicios.length > 0) {
                servicios.forEach(function(servicio) {
                    html += '<div class="mb-1">';
                    html += '<span class="badge badge-success">' + servicio.nombre + '</span>';
                    html += '</div>';
                });
            }
        });
        html += '</div>';
        
        contenedor.html(html);
        totalElement.text(todosLosServicios.length);
    }

    // Cargar servicios existentes del contrato
    function cargarServiciosExistentes() {
        const serviciosExistentesInput = document.getElementById('servicios_existentes');
        if (!serviciosExistentesInput || !serviciosExistentesInput.value) {
            return;
        }
        
        try {
            const serviciosExistentes = JSON.parse(serviciosExistentesInput.value);
            if (serviciosExistentes.length === 0) {
                return;
            }
            
            // Agrupar servicios por categoría
            const serviciosPorCategoria = {};
            serviciosExistentes.forEach(servicio => {
                if (!serviciosPorCategoria[servicio.categoria_id]) {
                    serviciosPorCategoria[servicio.categoria_id] = {
                        nombre: servicio.categoria_nombre,
                        servicios: []
                    };
                }
                serviciosPorCategoria[servicio.categoria_id].servicios.push({
                    id: servicio.servicio_id,
                    nombre: servicio.servicio_nombre
                });
            });
            
            // Crear pestañas para cada categoría existente
            Object.keys(serviciosPorCategoria).forEach(categoriaId => {
                const categoria = serviciosPorCategoria[categoriaId];
                agregarCategoria(categoriaId, categoria.nombre, categoria.servicios);
            });
            
            // Actualizar panel de servicios seleccionados
            actualizarServiciosSeleccionados();
            
        } catch (error) {
        }
    }

    // Validación del formulario
    $('#contratoForm').on('submit', function(e) {
        var totalServicios = Object.values(serviciosSeleccionados).reduce((total, servicios) => total + servicios.length, 0);
        
        if (totalServicios === 0) {
            e.preventDefault();
            alert('Debe seleccionar al menos un servicio');
            return false;
        }
    });
