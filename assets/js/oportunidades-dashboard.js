        $(document).ready(function() {
            var configNode = document.getElementById('oportunidades-dashboard-config');
            var dashboardConfig = configNode ? JSON.parse(configNode.textContent || '{}') : {};
            if ($('#oportunidadesPorVencerTable').length) {
                $('#oportunidadesPorVencerTable').DataTable({
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Todos']],
                    order: [[5, 'asc']],
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                         '<"row"<"col-sm-12"tr>>' +
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    language: {
                        sProcessing: 'Procesando...',
                        sLengthMenu: 'Mostrar _MENU_ registros',
                        sZeroRecords: 'No hay oportunidades por vencer',
                        sEmptyTable: 'No hay oportunidades por vencer',
                        sInfo: 'Mostrando _START_ a _END_ de _TOTAL_',
                        sInfoEmpty: 'Sin registros',
                        sInfoFiltered: '(filtrado de _MAX_)',
                        sSearch: 'Buscar:',
                        oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' }
                    },
                    columnDefs: [
                        { orderable: false, targets: [7, 8] }
                    ]
                });
            }

            $('#oportunidadesTable').DataTable({
                pageLength: 10,
                order: [[0, 'desc']], // Ordenar por título descendente
                dom: '<"row"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>' +
                     '<"row"<"col-sm-12"tr>>' +
                     '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                buttons: [
                    {
                        extend: 'copy',
                        title: 'Oportunidades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8] // Sin documento adjunto ni acciones
                        }
                    },
                    {
                        extend: 'csv',
                        title: 'Oportunidades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'excel',
                        title: 'Oportunidades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'pdf',
                        title: 'Oportunidades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'print',
                        title: 'Oportunidades - Russell Bedford Paraguay',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    }
                ],
                language: {
                    "sProcessing":     "Procesando...",
                    "sLengthMenu":     "Mostrar _MENU_ registros",
                    "sZeroRecords":    "No se encontraron resultados",
                    "sEmptyTable":     "Ningún dato disponible en esta tabla",
                    "sInfo":           "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "sInfoEmpty":      "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
                    "sInfoPostFix":    "",
                    "sSearch":         "Buscar:",
                    "sUrl":            "",
                    "sInfoThousands":  ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst":    "Primero",
                        "sLast":     "Último",
                        "sNext":     "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    },
                    "buttons": {
                        "copy": "Copiar",
                        "colvis": "Visibilidad"
                    }
                },
                initComplete: function () {
                    // Agregar filtros personalizados
                    this.api().columns().every(function () {
                        var column = this;
                        var title = column.header().textContent;
                        
                        // Solo agregar filtros a columnas específicas
                        if (title === 'Etapa' || title === 'Prioridad' || title === 'Responsable') {
                            var select = $('<select class="form-control form-control-sm"><option value="">Todos</option></select>')
                                .appendTo($(column.header()))
                                .on('change', function () {
                                    var val = $.fn.dataTable.util.escapeRegex(
                                        $(this).val()
                                    );
                                    column
                                        .search(val ? '^' + val + '$' : '', true, false)
                                        .draw();
                                });
                            
                            column.data().unique().sort().each(function (d, j) {
                                select.append('<option value="' + d + '">' + d + '</option>')
                            });
                        }
                    });
                }
            });
            if (dashboardConfig.puedeEnviar) {
            function dashAbrirModalEnviarDoc(opId, docId, titulo, emailSug, ccSug, nombreDoc) {
                document.getElementById('env_doc_oportunidad_id').value = String(opId);
                document.getElementById('env_doc_documento_id').value = String(docId);
                document.getElementById('env_doc_nombre_archivo').textContent = 'Archivo: ' + (nombreDoc || '');
                document.getElementById('env_doc_para').value = emailSug || '';
                document.getElementById('env_doc_cc').value = ccSug || '';
                document.getElementById('env_doc_asunto').value = '[Russell Bedford] Documento — Oportunidad: ' + (titulo || '') + ' (#' + opId + ')';
                document.getElementById('env_doc_cuerpo').value = 'Adjuntamos el documento solicitado referente a nuestra propuesta comercial.\n\nSaludos cordiales.';
                document.getElementById('env_doc_adjuntar').checked = true;
                $('#modalEnviarDocumentoEmail').modal('show');
            }

            $(document).on('click', '.js-dashboard-abrir-email-doc', function (e) {
                e.preventDefault();
                var $b = $(this);
                dashAbrirModalEnviarDoc(
                    parseInt($b.attr('data-oportunidad-id'), 10),
                    parseInt($b.attr('data-documento-id'), 10),
                    $b.attr('data-titulo') || '',
                    $b.attr('data-email-sugerido') || '',
                    $b.attr('data-cc-contacto') || '',
                    $b.attr('data-nombre-documento') || ''
                );
            });

            $('#env_doc_btn_enviar').on('click', function () {
                var oppId = parseInt(document.getElementById('env_doc_oportunidad_id').value, 10);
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
                        oportunidad_id: oppId,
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
                            return { data: JSON.parse(text) };
                        } catch (e) {
                            return { data: { success: false, error: text.substring(0, 400) || ('HTTP ' + r.status) } };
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
            }

            $(document).on('click', '.js-resumen-conversion', function () {
                var oportunidadId = parseInt($(this).attr('data-oportunidad-id'), 10);
                $('#conversionOportunidadId').val(oportunidadId);
                $('#btnConfirmarConversion').prop('disabled', true);
                $('#conversionResumenBody').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Preparando resumen...</div>');
                $('#modalConversionOportunidad').modal('show');
                fetch('/oportunidades/conversion/resumen?id=' + oportunidadId)
                    .then(function (respuesta) { return respuesta.json().then(function (data) { return {ok: respuesta.ok, data: data}; }); })
                    .then(function (resultado) {
                        var d = resultado.data;
                        if (!resultado.ok || d.error) throw new Error(d.error || 'No se pudo preparar la conversión.');
                        var duplicado = d.cliente_duplicado ? '<div class="alert alert-danger">Ya existe el cliente <strong>' + escaparHtml(d.cliente_duplicado.nombre) + '</strong> con el mismo RUC normalizado.</div>' : '';
                        $('#conversionResumenBody').html(duplicado + '<div class="row"><div class="col-md-6"><p><strong>Prospecto:</strong> ' + escaparHtml(d.prospecto_empresa || d.prospecto_nombre) + '</p><p><strong>RUC:</strong> ' + escaparHtml(d.ruc) + '</p><p><strong>Responsable:</strong> ' + escaparHtml(d.responsable_nombre || 'Sin asignar') + '</p></div><div class="col-md-6"><p><strong>Contactos a copiar:</strong> ' + parseInt(d.cantidad_contactos || 0, 10) + '</p><p><strong>Servicios a copiar:</strong> ' + parseInt(d.cantidad_servicios || 0, 10) + '</p><p>' + escaparHtml(d.servicios_nombres || 'Sin servicios') + '</p></div></div><div class="alert alert-info mb-0">Se creará el cliente, se copiarán contactos y servicios, se asignará el responsable y se registrará la conversión.</div>');
                        $('#btnConfirmarConversion').prop('disabled', !d.convertible);
                    }).catch(function (error) {
                        $('#conversionResumenBody').html('<div class="alert alert-danger">' + escaparHtml(error.message) + '</div>');
                    });
            });

            function escaparHtml(valor) {
                return $('<div>').text(valor == null ? '' : String(valor)).html();
            }
        });
