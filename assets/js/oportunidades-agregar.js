        // JavaScript para mostrar/ocultar secciones según el tipo de cliente
        $(document).ready(function() {
            // =====================================================
            // VARIABLES GLOBALES PARA MÚLTIPLES SERVICIOS
            // =====================================================
            var categoriasAgregadas = [];
            var serviciosSeleccionados = {};
            var serviciosNombres = {}; // Nuevo: para guardar nombres de servicios

            // Referencia del negocio: sugerencia corta tipo CRM (solo si el campo está vacío o sigue siendo la última sugerencia)
            var tituloUltimoAutollenado = '';

            function limpiarSugerencias() {
                $('#etapa').val('');
                $('#prioridad').val('');
                $('#probabilidad').val('0');
                $('#fuente_oportunidad').val('Prospecto');
                $('#etapa, #prioridad, #probabilidad').removeClass('is-valid is-invalid');
            }

            function truncarReferenciaNegocio(str, max) {
                if (!str) return '';
                str = str.trim();
                if (str.length <= max) return str;
                return str.substring(0, max - 1) + '\u2026';
            }

            function textoReferenciaOportunidadSugerido() {
                var nombre = '';
                if ($('input[name="tipo_cliente"]:checked').val() === 'prospecto') {
                    nombre = $('#cliente_potencial_id option:selected').text().trim();
                } else {
                    nombre = $('#cliente_id option:selected').text().trim();
                }
                if (!nombre || nombre.indexOf('Seleccione') === 0) return '';
                var pref = 'Oportunidad \u2013 ';
                return truncarReferenciaNegocio(pref + nombre, 55);
            }

            function aplicarSugerenciaTituloOportunidad() {
                var s = textoReferenciaOportunidadSugerido();
                var $t = $('#titulo');
                var cur = ($t.val() || '').trim();
                if (!s) return;
                if (cur === '' || cur === tituloUltimoAutollenado) {
                    $t.val(s);
                    tituloUltimoAutollenado = s;
                }
            }

            $('#cliente_id').on('change', aplicarSugerenciaTituloOportunidad);

            // Función para mostrar/ocultar campos según el tipo de cliente
            $('input[name="tipo_cliente"]').change(function() {
                if ($(this).val() === 'cliente_existente') {
                    $('#cliente_existente_section').show();
                    $('#prospecto_section').hide();
                    $('#cliente_id').prop('required', true);
                    $('#cliente_potencial_id').prop('required', false);
                    // Limpiar sugerencias cuando se cambia a cliente existente
                    limpiarSugerencias();
                    // Auto-seleccionar "Cliente Existente" en fuente de oportunidad
                    $('#fuente_oportunidad').val('Cliente Existente');
                    setTimeout(aplicarSugerenciaTituloOportunidad, 0);
                } else {
                    $('#cliente_existente_section').hide();
                    $('#prospecto_section').show();
                    $('#cliente_id').prop('required', false);
                    $('#cliente_potencial_id').prop('required', true);
                    // Auto-seleccionar "Prospecto" en fuente de oportunidad
                    $('#fuente_oportunidad').val('Prospecto');
                    setTimeout(aplicarSugerenciaTituloOportunidad, 0);
                }
            });
            
            // =====================================================
            // FORMATEO DE MONEDA GUARANÍES
            // =====================================================
            
            // Función para formatear número a formato Guaraníes (punto como separador de miles)
            function formatearGuaranies(valor) {
                // Remover todos los caracteres no numéricos
                var numero = valor.toString().replace(/[^\d]/g, '');
                
                // Si no hay número, retornar vacío
                if (!numero) return '';
                
                // Formatear con puntos cada 3 dígitos desde la derecha
                var valorFormateado = '';
                for (let i = numero.length - 1, j = 0; i >= 0; i--, j++) {
                    if (j > 0 && j % 3 === 0) {
                        valorFormateado = '.' + valorFormateado;
                    }
                    valorFormateado = numero[i] + valorFormateado;
                }
                
                return valorFormateado;
            }
            
            // Función para limpiar formato y obtener solo números
            function limpiarFormatoGuaranies(valor) {
                return valor.toString().replace(/[^\d.]/g, '');
            }
            
            function toggleMonedaPropuesta() {
                var esUsd = $('#moneda').val() === 'USD';
                $('#wrap_tipo_cambio').toggle(esUsd);
            }
            $('#moneda').on('change', toggleMonedaPropuesta);
            toggleMonedaPropuesta();

            // Formateo del importe presupuestado
            $('#valor_moneda_origen').on('input', function() {
                var valor = $(this).val();
                var cursorPos = this.selectionStart;
                var valorFormateado = formatearGuaranies(valor);
                if (valorFormateado !== valor) {
                    $(this).val(valorFormateado);
                    var nuevaPos = cursorPos + (valorFormateado.length - valor.length);
                    this.setSelectionRange(nuevaPos, nuevaPos);
                }
            });
            $('#valor_moneda_origen').on('blur', function() {
                var valor = $(this).val();
                if (valor) {
                    $(this).val(formatearGuaranies(valor));
                }
            });

            // Función para aplicar sugerencias inteligentes basadas en el prospecto
            $('#cliente_potencial_id').change(function() {
                var selectedOption = $(this).find('option:selected');
                var prospectoId = $(this).val();
                
                if (prospectoId) {
                    var estado = selectedOption.data('estado');
                    var probabilidad = selectedOption.data('probabilidad');
                    var prioridad = selectedOption.data('prioridad');
                    var etapaVenta = selectedOption.data('etapa-venta');
                    var responsable = selectedOption.data('responsable');
                    var valorEstimado = selectedOption.data('valor-estimado');
                    
                    // Aplicar sugerencias inteligentes
                    aplicarSugerenciasInteligentes(estado, probabilidad, prioridad, etapaVenta, responsable, valorEstimado);
                    
                    // Mostrar notificación de sugerencias aplicadas
                    mostrarNotificacionSugerencias();
                    
                    // Cargar servicios del prospecto
                    cargarServiciosProspecto(prospectoId);
                    aplicarSugerenciaTituloOportunidad();
                } else {
                    limpiarSugerencias();
                    // Limpiar servicios cuando no hay prospecto seleccionado
                    limpiarServicios();
                }
            });

            // Función para aplicar sugerencias inteligentes
            function aplicarSugerenciasInteligentes(estado, probabilidad, prioridad, etapaVenta, responsable, valorEstimado) {
                // 1. Sugerir Etapa basada en el estado del prospecto Y su etapa_venta
                var etapaSugerida = '';
                
                // Si el prospecto tiene una etapa_venta específica, usarla
                if (etapaVenta && etapaVenta !== '') {
                    // Mapear etapas del prospecto a etapas de oportunidad
                    switch(etapaVenta) {
                        case 'Prospección':
                            etapaSugerida = 'Prospección';
                            break;
                        case 'Calificación':
                            etapaSugerida = 'Calificación';
                            break;
                        case 'Propuesta':
                            etapaSugerida = 'Propuesta';
                            break;
                        case 'Negociación':
                            etapaSugerida = 'Negociación';
                            break;
                        case 'Cierre':
                            etapaSugerida = 'Cerrado Ganado';
                            break;
                        case 'Perdida':
                            etapaSugerida = 'Cerrado Perdido';
                            break;
                        default:
                            // Si no hay etapa_venta, usar lógica basada en estado
                            switch(estado) {
                                case 'Contactado':
                                    etapaSugerida = 'Calificación';
                                    break;
                                case 'Calificado':
                                    etapaSugerida = 'Propuesta';
                                    break;
                            }
                    }
                } else {
                    // Lógica original basada en estado si no hay etapa_venta
                    switch(estado) {
                        case 'Contactado':
                            etapaSugerida = 'Calificación';
                            break;
                        case 'Calificado':
                            etapaSugerida = 'Propuesta';
                            break;
                    }
                }
                
                if (etapaSugerida) {
                    $('#etapa').val(etapaSugerida).addClass('is-valid');
                }

                // 2. Sugerir Prioridad basada en la prioridad del prospecto
                if (prioridad && prioridad !== '') {
                    $('#prioridad').val(prioridad).addClass('is-valid');
                }

                // 3. Sugerir Probabilidad basada en la probabilidad del prospecto
                if (probabilidad && probabilidad > 0) {
                    $('#probabilidad').val(probabilidad).addClass('is-valid');
                } else {
                    // Calcular probabilidad basada en la etapa sugerida
                    var probabilidadCalculada = calcularProbabilidadPorEtapa(etapaSugerida);
                    $('#probabilidad').val(probabilidadCalculada).addClass('is-valid');
                }

                // 4. Establecer fuente de oportunidad como "Prospecto"
                $('#fuente_oportunidad').val('Prospecto');
                
                // 5. Asignar responsable del prospecto
                if (responsable && responsable !== '') {
                    $('#responsable_id').val(responsable).addClass('is-valid');
                }
                
                // 6. Asignar valor estimado del prospecto al valor propuesto
                if (valorEstimado && valorEstimado !== '') {
                    var valorFormateado = valorEstimado.toString().includes('.') ? valorEstimado : formatearGuaranies(valorEstimado);
                    $('#valor_moneda_origen').val(valorFormateado).addClass('is-valid');
                }
            }

            // Función para calcular probabilidad basada en etapa
            function calcularProbabilidadPorEtapa(etapa) {
                switch(etapa) {
                    case 'Prospección': return 10;
                    case 'Calificación': return 25;
                    case 'Propuesta': return 50;
                    case 'Negociación': return 75;
                    case 'Cerrado Ganado': return 100;
                    case 'Cerrado Perdido': return 0;
                    default: return 25;
                }
            }

            // Función para mostrar notificación de sugerencias
            function mostrarNotificacionSugerencias() {
                // Crear notificación temporal
                var notificacion = $('<div class="alert alert-info alert-dismissible fade show" role="alert">' +
                    '<i class="fas fa-lightbulb"></i> <strong>Sugerencias aplicadas:</strong> Los campos se han completado automáticamente basándose en la información del prospecto seleccionado.' +
                    '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
                    '<span aria-hidden="true">&times;</span></button></div>');
                
                // Insertar después del título de la página
                $('.d-sm-flex.align-items-center').after(notificacion);
                
                // Auto-ocultar después de 5 segundos
                setTimeout(function() {
                    notificacion.fadeOut();
                }, 5000);
            }

            // Validación inteligente de etapas
            $('#etapa').change(function() {
                var etapa = $(this).val();
                var prospectoEstado = $('#cliente_potencial_id option:selected').data('estado');
                
                // Actualizar probabilidad automáticamente cuando cambia la etapa
                if (etapa) {
                    var probabilidadCalculada = calcularProbabilidadPorEtapa(etapa);
                    $('#probabilidad').val(probabilidadCalculada).addClass('is-valid');
                }
                
                // Validar coherencia entre etapa y estado del prospecto
                if (prospectoEstado && etapa) {
                    var esValida = validarCoherenciaEtapa(prospectoEstado, etapa);
                    if (esValida) {
                        $(this).removeClass('is-invalid').addClass('is-valid');
                    } else {
                        $(this).removeClass('is-valid').addClass('is-invalid');
                        // Mostrar mensaje de advertencia
                        mostrarAdvertenciaEtapa(prospectoEstado, etapa);
                    }
                }
            });

            // Función para validar coherencia entre etapa y estado del prospecto
            function validarCoherenciaEtapa(estadoProspecto, etapaOportunidad) {
                // Prospecto "Contactado" no debería tener etapas muy avanzadas
                if (estadoProspecto === 'Contactado' && 
                    ['Negociación', 'Cerrado Ganado', 'Cerrado Perdido'].includes(etapaOportunidad)) {
                    return false;
                }
                
                // Prospecto "Calificado" puede tener etapas más avanzadas
                if (estadoProspecto === 'Calificado' && 
                    ['Prospección'].includes(etapaOportunidad)) {
                    return false;
                }
                
                return true;
            }

            // Función para mostrar advertencia de etapa
            function mostrarAdvertenciaEtapa(estadoProspecto, etapaOportunidad) {
                var mensaje = '';
                if (estadoProspecto === 'Contactado' && ['Negociación', 'Cerrado Ganado', 'Cerrado Perdido'].includes(etapaOportunidad)) {
                    mensaje = 'Un prospecto "Contactado" no debería estar en etapa "' + etapaOportunidad + '". Considere cambiar a "Calificación" o "Propuesta".';
                } else if (estadoProspecto === 'Calificado' && etapaOportunidad === 'Prospección') {
                    mensaje = 'Un prospecto "Calificado" no debería estar en etapa "Prospección". Considere cambiar a "Propuesta" o "Negociación".';
                }
                
                if (mensaje) {
                    // Crear tooltip o notificación
                    $('#etapa').attr('title', mensaje).tooltip('show');
                }
            }

            // =====================================================
            // FUNCIONES PARA CARGAR SERVICIOS DEL PROSPECTO
            // =====================================================
            
                    // Cargar servicios del prospecto seleccionado
        function cargarServiciosProspecto(prospectoId) {
            // Mostrar indicador de carga
            $('#serviciosSeleccionados').html('<div class="alert alert-info"><i class="fas fa-spinner fa-spin"></i> Cargando servicios del prospecto...</div>');
            
            $.ajax({
                url: '/prospectos/servicios',
                method: 'GET',
                data: { prospecto_id: prospectoId },
                dataType: 'json',
                timeout: 10000,
                success: function(data) {
                    if (data && data.servicios && Array.isArray(data.servicios) && data.servicios.length > 0) {
                        // Limpiar categorías existentes
                        categoriasAgregadas.forEach(function(categoriaId) {
                            eliminarCategoria(categoriaId);
                        });

                        // Agregar categorías del prospecto
                        data.servicios.forEach(function(servicio) {
                            if (!categoriasAgregadas.includes(servicio.categoria_id)) {
                                agregarCategoria(servicio.categoria_id, servicio.categoria_nombre);
                            }
                        });

                        // Seleccionar servicios del prospecto
                        setTimeout(function() {
                            data.servicios.forEach(function(servicio) {
                                var selector = '#servicios-' + servicio.categoria_id;
                                var $select = $(selector);
                                if ($select.length > 0) {
                                    // Corregir la selección del servicio
                                    $select.find('option[value="' + servicio.servicio_id + '"]').prop('selected', true);
                                    // Actualizar el array de servicios seleccionados
                                    if (!serviciosSeleccionados[servicio.categoria_id]) {
                                        serviciosSeleccionados[servicio.categoria_id] = [];
                                    }
                                    if (!serviciosSeleccionados[servicio.categoria_id].includes(servicio.servicio_id)) {
                                        serviciosSeleccionados[servicio.categoria_id].push(servicio.servicio_id);
                                    }
                                    
                                    // Guardar el nombre del servicio para mostrarlo después
                                    if (!serviciosNombres[servicio.servicio_id]) {
                                        serviciosNombres[servicio.servicio_id] = servicio.servicio_nombre;
                                    }
                                }
                            });
                            
                            // Esperar un poco más para asegurar que todo esté listo
                            setTimeout(function() {
                                actualizarServiciosSeleccionados();
                            }, 300);
                        }, 1000);
                    } else {
                        // Si no hay servicios, mostrar mensaje
                        $('#serviciosSeleccionados').html('<div class="alert alert-info"><i class="fas fa-info-circle"></i> Este prospecto no tiene servicios especificados</div>');
                    }
                },
                error: function(xhr, status, error) {
                    var mensajeError = 'Error al cargar servicios del prospecto';
                    if (xhr.status === 403) {
                        mensajeError = 'Acceso denegado - Verificar permisos';
                    } else if (xhr.status === 500) {
                        mensajeError = 'Error del servidor - Revisar logs';
                    } else if (xhr.status === 404) {
                        mensajeError = 'Archivo no encontrado';
                    }
                    
                    $('#serviciosSeleccionados').html('<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> ' + mensajeError + '</div>');
                }
            });
        }
            
            // Limpiar servicios cuando no hay prospecto seleccionado
            function limpiarServicios() {
                // Limpiar categorías existentes
                categoriasAgregadas.forEach(function(categoriaId) {
                    eliminarCategoria(categoriaId);
                });
                
                // Limpiar arrays de servicios
                serviciosSeleccionados = {};
                serviciosNombres = {};
                
                // Limpiar panel de servicios seleccionados
                $('#serviciosSeleccionados').html('<div class="alert alert-info"><i class="fas fa-info-circle"></i> No hay servicios seleccionados</div>');
                
                // Limpiar campo hidden
                $('#servicios_seleccionados_hidden').val('');
            }
            
            // Función para actualizar el panel de servicios seleccionados
            function actualizarServiciosSeleccionados() {
                var todosLosServicios = [];
                var html = '';

                // Recopilar todos los servicios seleccionados
                Object.keys(serviciosSeleccionados).forEach(function(categoriaId) {
                    serviciosSeleccionados[categoriaId].forEach(function(servicioId) {
                        if (servicioId) {
                            todosLosServicios.push(servicioId);
                        }
                    });
                });

                // Actualizar campo hidden (método simple que funciona)
                $('#servicios_seleccionados_hidden').val(todosLosServicios.join(','));

                // Actualizar visualización
                if (todosLosServicios.length > 0) {
                    html = '<div class="list-group">';
                    Object.keys(serviciosSeleccionados).forEach(function(categoriaId) {
                        if (serviciosSeleccionados[categoriaId].length > 0) {
                            serviciosSeleccionados[categoriaId].forEach(function(servicioId) {
                                if (servicioId) {
                                    // Usar el nombre guardado del servicio
                                    var servicioNombre = serviciosNombres[servicioId] || 'Servicio ID: ' + servicioId;
                                    
                                    html += `
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <span><i class="fas fa-cog text-info"></i> ${servicioNombre}</span>
                                            <span class="badge badge-primary badge-pill">${categoriaId}</span>
                                        </div>
                                    `;
                                }
                            });
                        }
                    });
                    html += '</div>';
                } else {
                    html = '<div class="alert alert-info"><i class="fas fa-info-circle"></i> No hay servicios seleccionados</div>';
                }

                $('#serviciosSeleccionados').html(html);
            }
            
            // Función para eliminar una categoría
            function eliminarCategoria(categoriaId) {
                // Remover de arrays
                var index = categoriasAgregadas.indexOf(categoriaId);
                if (index > -1) {
                    categoriasAgregadas.splice(index, 1);
                }
                delete serviciosSeleccionados[categoriaId];

                // Remover pestaña y contenido
                $('#categoria-' + categoriaId + '-tab').parent().remove();
                $('#categoria-' + categoriaId).remove();

                actualizarServiciosSeleccionados();
            }
            
            // Función para mostrar el modal de categorías
            function mostrarModalCategoria() {
                // Limpiar modal anterior si existe
                $('#modalCategoria').remove();
                
                // Crear modal dinámicamente
                var modalHtml = `
                    <div class="modal fade" id="modalCategoria" tabindex="-1" role="dialog" aria-labelledby="modalCategoriaLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalCategoriaLabel">Seleccionar Categoría</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="categoriaSelect">Categoría de Servicios:</label>
                                        <select class="form-control" id="categoriaSelect">
                                            <option value="">Seleccione una categoría...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                    <button type="button" class="btn btn-primary" id="btnAgregarCategoria">Agregar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Agregar modal al body
                $('body').append(modalHtml);
                
                // Cargar categorías disponibles
                $.get('catalogos/categorias/disponibles')
                    .done(function(data) {
                        $('#categoriaSelect').html(data);
                    })
                    .fail(function() {
                        $('#categoriaSelect').html('<option value="">Error al cargar categorías</option>');
                    });
                
                // Mostrar modal
                $('#modalCategoria').modal('show');
            }

            // Función para agregar una nueva categoría
            function agregarCategoria(categoriaId, categoriaNombre) {
                categoriasAgregadas.push(categoriaId);
                serviciosSeleccionados[categoriaId] = [];

                // Crear pestaña
                var tabId = 'categoria-' + categoriaId;
                var tabHtml = `
                    <li class="nav-item">
                        <a class="nav-link" id="${tabId}-tab" data-toggle="tab" href="#${tabId}" role="tab">
                            ${categoriaNombre}
                            <button type="button" class="btn btn-sm btn-danger ml-2 js-eliminar-categoria" data-categoria-id="${categoriaId}">
                                <i class="fas fa-times"></i>
                            </button>
                        </a>
                    </li>
                `;

                // Crear contenido de pestaña
                var contentHtml = `
                    <div class="tab-pane fade" id="${tabId}" role="tabpanel">
                        <div class="form-group mt-3">
                            <label>Servicios de ${categoriaNombre}:</label>
                            <select class="form-control" id="servicios-${categoriaId}" multiple>
                                <option value="">Cargando servicios...</option>
                            </select>
                            <small class="form-text text-muted">Mantenga presionado Ctrl (Cmd en Mac) para seleccionar múltiples servicios</small>
                        </div>
                    </div>
                `;

                // Agregar pestaña y contenido
                $('#categoriasTabs').append(tabHtml);
                $('#categoriasTabContent').append(contentHtml);

                // Cargar servicios de la categoría
                cargarServiciosCategoria(categoriaId);

                // Activar la nueva pestaña
                $('#' + tabId + '-tab').tab('show');
            }
            
            // Función para cargar servicios de una categoría
            function cargarServiciosCategoria(categoriaId) {
                $.get('catalogos/servicios/por-categoria', { categoria_id: categoriaId })
                    .done(function(data) {
                        $('#servicios-' + categoriaId).html(data);
                        
                        // Guardar los nombres de los servicios en serviciosNombres
                        $('#servicios-' + categoriaId + ' option').each(function() {
                            var servicioId = $(this).val();
                            var servicioNombre = $(this).text();
                            
                            if (servicioId && servicioId !== '') {
                                serviciosNombres[servicioId] = servicioNombre;
                            }
                        });
                    })
                    .fail(function() {
                        $('#servicios-' + categoriaId).html('<option value="">Error al cargar servicios</option>');
                    });
            }

            // Evento para el botón "Agregar Categoría"
            $('#agregarCategoria').click(function() {
                mostrarModalCategoria();
            });

            // Evento para el botón "Agregar" del modal
            $(document).on('click', '#btnAgregarCategoria', function() {
                var categoriaId = $('#categoriaSelect').val();
                var categoriaNombre = $('#categoriaSelect option:selected').text();
                
                if (categoriaId && categoriaId !== '') {
                    // Verificar que la categoría no esté ya agregada
                    if (categoriasAgregadas.includes(categoriaId)) {
                        alert('Esta categoría ya está agregada');
                        return;
                    }
                    
                    // Agregar la categoría
                    agregarCategoria(categoriaId, categoriaNombre);
                    
                    // Cerrar modal
                    $('#modalCategoria').modal('hide');
                } else {
                    alert('Por favor seleccione una categoría');
                }
            });

            $(document).on('click', '.js-eliminar-categoria', function(event) {
                event.preventDefault();
                event.stopPropagation();
                eliminarCategoria(String($(this).data('categoria-id')));
            });

            // Evento para cambios en los selects de servicios
            $(document).on('change', 'select[id^="servicios-"]', function() {
                var categoriaId = $(this).attr('id').replace('servicios-', '');
                var serviciosSeleccionadosEnCategoria = $(this).val() || [];
                
                // Actualizar el array de servicios seleccionados
                serviciosSeleccionados[categoriaId] = serviciosSeleccionadosEnCategoria;
                
                // Actualizar la visualización
                actualizarServiciosSeleccionados();
            });
        });
