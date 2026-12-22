        var configNode = document.getElementById('oportunidades-editar-config');
        var editarConfig = configNode ? JSON.parse(configNode.textContent || '{}') : {};
        var OPORTUNIDAD_ID_ENVIO = editarConfig.oportunidadId || 0;
        var OPORTUNIDAD_TITULO_ENVIO = editarConfig.titulo || '';
        var EMAIL_SUGERIDO_CLIENTE = editarConfig.emailSugerido || '';
        var CC_SUGERIDO_CONTACTOS = editarConfig.ccSugerido || '';
        var DOCUMENTOS_NOMBRES_POR_ID = editarConfig.documentos || {};

        function abrirModalEnviarDocumento(documentoId, nombreOriginal) {
            var nid = String(parseInt(documentoId, 10));
            nombreOriginal = nombreOriginal || (DOCUMENTOS_NOMBRES_POR_ID[nid] || '');
            document.getElementById('env_doc_documento_id').value = documentoId;
            document.getElementById('env_doc_nombre_archivo').textContent = 'Archivo: ' + nombreOriginal;
            document.getElementById('env_doc_para').value = EMAIL_SUGERIDO_CLIENTE || '';
            document.getElementById('env_doc_cc').value = CC_SUGERIDO_CONTACTOS || '';
            document.getElementById('env_doc_asunto').value = '[Russell Bedford] Documento — Oportunidad: ' + (OPORTUNIDAD_TITULO_ENVIO || '') + ' (#' + OPORTUNIDAD_ID_ENVIO + ')';
            document.getElementById('env_doc_cuerpo').value = 'Adjuntamos el documento solicitado referente a nuestra propuesta comercial.\n\nSaludos cordiales.';
            document.getElementById('env_doc_adjuntar').checked = true;
            if (window.jQuery && typeof window.jQuery.fn.modal === 'function') {
                window.jQuery('#modalEnviarDocumentoEmail').modal('show');
            }
        }

        jQuery(document).ready(function ($) {
            $(document).on('click', '.js-abrir-modal-envio-email', function (e) {
                e.preventDefault();
                var docId = $(this).data('documento-id');
                abrirModalEnviarDocumento(docId, '');
            });

            $('#env_doc_btn_enviar').on('click', function () {
                var docId = parseInt(document.getElementById('env_doc_documento_id').value, 10);
                var para = document.getElementById('env_doc_para').value.trim();
                var cc = document.getElementById('env_doc_cc').value.trim();
                var asunto = document.getElementById('env_doc_asunto').value.trim();
                var cuerpo = document.getElementById('env_doc_cuerpo').value;
                var adjuntar = document.getElementById('env_doc_adjuntar').checked;

                if (!para || !asunto) {
                    alert('Complete Para y Asunto.');
                    return;
                }

                var btn = this;
                btn.disabled = true;

                fetch(window.location.pathname.startsWith('/diseno/')
                    ? '/oportunidades/documento/enviar'
                    : '/oportunidades/documento/enviar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        oportunidad_id: OPORTUNIDAD_ID_ENVIO,
                        documento_id: docId,
                        para: para,
                        cc: cc,
                        asunto: asunto,
                        cuerpo: cuerpo,
                        adjuntar: adjuntar
                    })
                })
                .then(function (r) {
                    return r.text().then(function (text) {
                        try {
                            return { ok: r.ok, data: JSON.parse(text) };
                        } catch (e) {
                            return { ok: false, data: { success: false, error: text.substring(0, 400) || ('HTTP ' + r.status) } };
                        }
                    });
                })
                .then(function (res) {
                    btn.disabled = false;
                    var data = res.data;
                    if (data.success) {
                        $('#modalEnviarDocumentoEmail').modal('hide');
                        alert(data.message || 'Enviado.');
                        location.reload();
                    } else {
                        alert(data.error || 'Error al enviar.');
                    }
                })
                .catch(function (err) {
                    btn.disabled = false;
                    alert('Error de red o del servidor. Revise los registros del servidor.');
                });
            });
        });

        jQuery(document).ready(function ($) {
            var tituloUltimoAutollenado = ($('#titulo').val() || '').trim();

            function truncarReferenciaNegocio(str, max) {
                if (!str) return '';
                str = str.trim();
                if (str.length <= max) return str;
                return str.substring(0, max - 1) + '\u2026';
            }

            function textoReferenciaOportunidadSugerido() {
                var tipo = $('#tipo_cliente').val();
                var nombre = '';
                if (tipo === 'prospecto') {
                    nombre = $('#cliente_potencial_id option:selected').text().trim();
                } else if (tipo === 'cliente_existente') {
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

            $('#cliente_id, #cliente_potencial_id, #tipo_cliente').on('change', function () {
                setTimeout(aplicarSugerenciaTituloOportunidad, 0);
            });
        });

        // =====================================================
        // SISTEMA DE MÚLTIPLES SERVICIOS
        // =====================================================
        
        // Gestión del sistema de pestañas de categorías
        var categoriasAgregadas = [];
        var serviciosSeleccionados = {};
        
        // Función para eliminar documento
        function eliminarDocumento(documentoId) {
            if (confirm('¿Está seguro de que desea eliminar este documento?')) {
                fetch(window.location.pathname.startsWith('/diseno/')
                    ? '/oportunidades/documento/eliminar'
                    : '/oportunidades/documento/eliminar', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'documento_id=' + documentoId
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error al eliminar el documento: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error al eliminar el documento');
                });
            }
        }

        // Evita borrar etapa/prioridad al cargar la página (solo al cambiar tipo por el usuario)
        var inicializandoFormularioOportunidad = false;

        // Función para mostrar/ocultar campos según el tipo de cliente
        document.getElementById('tipo_cliente').addEventListener('change', function() {
            const tipo = this.value;
            const clienteSelect = document.getElementById('cliente_id');
            const potencialSelect = document.getElementById('cliente_potencial_id');
            const cambioPorUsuario = !inicializandoFormularioOportunidad;
            
            if (tipo === 'cliente_existente') {
                clienteSelect.parentElement.style.display = 'block';
                potencialSelect.parentElement.style.display = 'none';
                if (cambioPorUsuario) {
                    potencialSelect.value = '';
                    limpiarSugerencias();
                    document.getElementById('fuente_oportunidad').value = 'Cliente Existente';
                }
            } else if (tipo === 'prospecto') {
                clienteSelect.parentElement.style.display = 'none';
                potencialSelect.parentElement.style.display = 'block';
                if (cambioPorUsuario) {
                    clienteSelect.value = '';
                    document.getElementById('fuente_oportunidad').value = 'Prospecto';
                }
            } else {
                clienteSelect.parentElement.style.display = 'block';
                potencialSelect.parentElement.style.display = 'block';
            }
        });

        // =====================================================
        // FUNCIONES DEL SISTEMA MULTI-SERVICIOS
        // =====================================================
        

        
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
                            <input type="hidden" name="servicios_seleccionados[]" value="${servicio.id}">
                            ${index < todosLosServicios.length - 1 ? '<br>' : ''}
                          </div>`;
            });
            
            contenedor.innerHTML = html;
        }
        

        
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

        // Función para limpiar sugerencias
        function limpiarSugerencias() {
            document.getElementById('etapa').value = '';
            document.getElementById('prioridad').value = '';
            document.getElementById('probabilidad').value = '0';
            document.getElementById('fuente_oportunidad').value = 'Prospecto';
            // Remover clases de validación
            ['etapa', 'prioridad', 'probabilidad'].forEach(id => {
                document.getElementById(id).classList.remove('is-valid', 'is-invalid');
            });
        }

        // Función para aplicar sugerencias inteligentes basadas en el prospecto
        document.getElementById('cliente_potencial_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const prospectoId = this.value;
            
            if (prospectoId) {
                const estado = selectedOption.dataset.estado;
                const probabilidad = selectedOption.dataset.probabilidad;
                const prioridad = selectedOption.dataset.prioridad;
                const etapaVenta = selectedOption.dataset.etapaVenta;
                
                // Aplicar sugerencias inteligentes
                aplicarSugerenciasInteligentes(estado, probabilidad, prioridad, etapaVenta);
                
                // Mostrar notificación de sugerencias aplicadas
                mostrarNotificacionSugerencias();
            } else {
                limpiarSugerencias();
            }
        });

        // Función para aplicar sugerencias inteligentes
        function aplicarSugerenciasInteligentes(estado, probabilidad, prioridad, etapaVenta) {
            // 1. Sugerir Etapa basada en el estado del prospecto Y su etapa_venta
            let etapaSugerida = '';
            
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
                const etapaSelect = document.getElementById('etapa');
                etapaSelect.value = etapaSugerida;
                etapaSelect.classList.add('is-valid');
            }

            // 2. Sugerir Prioridad basada en la prioridad del prospecto
            if (prioridad && prioridad !== '') {
                const prioridadSelect = document.getElementById('prioridad');
                prioridadSelect.value = prioridad;
                prioridadSelect.classList.add('is-valid');
            }

            // 3. Sugerir Probabilidad basada en la probabilidad del prospecto
            if (probabilidad && probabilidad > 0) {
                document.getElementById('probabilidad').value = probabilidad;
                document.getElementById('probabilidad').classList.add('is-valid');
            } else {
                // Calcular probabilidad basada en la etapa sugerida
                const probabilidadCalculada = calcularProbabilidadPorEtapa(etapaSugerida);
                document.getElementById('probabilidad').value = probabilidadCalculada;
                document.getElementById('probabilidad').classList.add('is-valid');
            }

            // 4. Establecer fuente de oportunidad como "Prospecto"
            document.getElementById('fuente_oportunidad').value = 'Prospecto';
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
            const notificacion = document.createElement('div');
            notificacion.className = 'alert alert-info alert-dismissible fade show';
            notificacion.innerHTML = `
                <i class="fas fa-lightbulb"></i> <strong>Sugerencias aplicadas:</strong> Los campos se han completado automáticamente basándose en la información del prospecto seleccionado.
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            `;
            
            // Insertar después del título de la página
            const titulo = document.querySelector('h1.h3');
            titulo.parentNode.insertBefore(notificacion, titulo.nextSibling);
            
            // Auto-ocultar después de 5 segundos
            setTimeout(function() {
                notificacion.style.display = 'none';
            }, 5000);
        }

        // Validación inteligente de etapas
        document.getElementById('etapa').addEventListener('change', function() {
            const etapa = this.value;
            const selectedOption = document.getElementById('cliente_potencial_id').options[document.getElementById('cliente_potencial_id').selectedIndex];
            const prospectoEstado = selectedOption ? selectedOption.dataset.estado : null;
            
            // Actualizar probabilidad automáticamente cuando cambia la etapa
            if (etapa) {
                const probabilidadCalculada = calcularProbabilidadPorEtapa(etapa);
                document.getElementById('probabilidad').value = probabilidadCalculada;
                document.getElementById('probabilidad').classList.add('is-valid');
            }
            
            // Validar coherencia entre etapa y estado del prospecto
            if (prospectoEstado && etapa) {
                const esValida = validarCoherenciaEtapa(prospectoEstado, etapa);
                if (esValida) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                } else {
                    this.classList.remove('is-valid');
                    this.classList.add('is-invalid');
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
            let mensaje = '';
            if (estadoProspecto === 'Contactado' && ['Negociación', 'Cerrado Ganado', 'Cerrado Perdido'].includes(etapaOportunidad)) {
                mensaje = 'Un prospecto "Contactado" no debería estar en etapa "' + etapaOportunidad + '". Considere cambiar a "Calificación" o "Propuesta".';
            } else if (estadoProspecto === 'Calificado' && etapaOportunidad === 'Prospección') {
                mensaje = 'Un prospecto "Calificado" no debería estar en etapa "Prospección". Considere cambiar a "Propuesta" o "Negociación".';
            }
            
            if (mensaje) {
                // Crear tooltip o notificación
                const etapaSelect = document.getElementById('etapa');
                etapaSelect.title = mensaje;
                // Mostrar tooltip usando Bootstrap
                $(etapaSelect).tooltip('show');
            }
        }

        // Agregar nueva categoría
        $('#agregarCategoria').on('click', function() {
            mostrarModalCategoria();
        });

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



        // Ejecutar al cargar la página (solo visibilidad; no resetear etapa/prioridad guardadas)
        $(document).ready(function() {
            inicializandoFormularioOportunidad = true;
            document.getElementById('tipo_cliente').dispatchEvent(new Event('change'));
            inicializandoFormularioOportunidad = false;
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
            
            // Validación del formulario
            $('#oportunidadForm').on('submit', function(e) {
                var totalServicios = Object.values(serviciosSeleccionados).reduce((total, servicios) => total + servicios.length, 0);
                
                if (totalServicios === 0) {
                    e.preventDefault();
                    alert('Debe seleccionar al menos un servicio');
                    return false;
                }
            });
