        $(document).ready(function() {
            var configNode = document.getElementById('oportunidades-propuestas-config');
            var propuestasConfig = configNode ? JSON.parse(configNode.textContent || '{}') : {};
            var dtLang = {
                sProcessing: 'Procesando...',
                sLengthMenu: 'Mostrar _MENU_ registros',
                sInfo: 'Mostrando _START_ a _END_ de _TOTAL_',
                sInfoEmpty: 'Sin registros',
                sInfoFiltered: '(filtrado de _MAX_)',
                sSearch: 'Buscar:',
                oPaginate: { sFirst: 'Primero', sLast: 'Último', sNext: 'Siguiente', sPrevious: 'Anterior' }
            };

            if ($('#propuestasPorVencerTable').length) {
                $('#propuestasPorVencerTable').DataTable({
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Todos']],
                    order: [[7, 'asc']],
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                         '<"row"<"col-sm-12"tr>>' +
                         '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                    language: $.extend({}, dtLang, {
                        sZeroRecords: 'No hay propuestas por vencer',
                        sEmptyTable: 'No hay propuestas por vencer'
                    }),
                    columnDefs: [
                        { orderable: false, targets: [9, 10] }
                    ]
                });
            }

            $('#propuestasTable').DataTable({
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Todos']],
                order: [[0, 'asc']],
                dom: '<"row"<"col-sm-12 col-md-6"B><"col-sm-12 col-md-6"f>>' +
                     '<"row"<"col-sm-12 col-md-6"l>>' +
                     '<"row"<"col-sm-12"tr>>' +
                     '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                language: $.extend({}, dtLang, {
                    sZeroRecords: 'No hay oportunidades en etapa Propuesta',
                    sEmptyTable: 'Ninguna oportunidad en etapa Propuesta'
                }),
                columnDefs: [
                    { orderable: false, targets: [13, 14] }
                ]
            });
            if (propuestasConfig.puedeEnviar) {
            function propAbrirModalEnviarDoc(opId, docId, titulo, emailSug, ccSug, nombreDoc) {
                document.getElementById('env_doc_oportunidad_id').value = String(opId);
                document.getElementById('env_doc_documento_id').value = String(docId);
                document.getElementById('env_doc_nombre_archivo').textContent = 'Archivo: ' + (nombreDoc || '');
                document.getElementById('env_doc_para').value = emailSug || '';
                document.getElementById('env_doc_cc').value = ccSug || '';
                document.getElementById('env_doc_asunto').value = '[Russell Bedford] Propuesta comercial — ' + (titulo || '') + ' (#' + opId + ')';
                document.getElementById('env_doc_cuerpo').value = 'Adjuntamos nuestra propuesta comercial para su consideración.\n\nSaludos cordiales.';
                document.getElementById('env_doc_adjuntar').checked = true;
                $('#modalEnviarDocumentoEmail').modal('show');
            }

            $(document).on('click', '.js-propuestas-abrir-email-doc', function (e) {
                e.preventDefault();
                var $b = $(this);
                propAbrirModalEnviarDoc(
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
                    alert('Error de red o del servidor: ' + (err && err.message ? err.message : ''));
                });
            });
            }
        });
