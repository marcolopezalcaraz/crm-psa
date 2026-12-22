$(document).ready(function() {
            $('#dataTable').DataTable({
                "language": {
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
                    }
                },
                "order": [[1, "asc"]],
                "dom": "lftip",
                "pageLength": 10,
                "responsive": true
            });
            
            // Auto-submit del formulario cuando cambien los filtros
            $('#canal, #tipo').change(function() {
                // Solo auto-submit si al menos uno de los filtros tiene valor
                if ($('#canal').val() || $('#tipo').val()) {
                    $(this).closest('form').submit();
                }
            });
            
            // Confirmar antes de limpiar filtros
            $('a[href="/contactos"]').click(function(e) {
                if ($('#canal').val() || $('#tipo').val()) {
                    if (!confirm('¿Estás seguro de que quieres limpiar todos los filtros?')) {
                        e.preventDefault();
                    }
                }
            });

            $('#contactoEditarModal').on('show.bs.modal', function(event) {
                var trigger = event.relatedTarget;
                var form = document.getElementById('contactoEditarForm');
                if (!trigger || !form) return;

                var contacto;
                try {
                    contacto = JSON.parse(trigger.getAttribute('data-contacto') || '{}');
                } catch (error) {
                    contacto = {};
                }

                form.querySelector('[name="contacto_id"]').value = contacto.id || '';
                form.querySelector('[name="tipo_cliente"]').value = contacto.tipo_cliente || '';
                if (typeof form.contactoCargarEntidades === 'function') {
                    form.contactoCargarEntidades(String(contacto.cliente_id || ''));
                }
                ['nombre', 'cargo', 'email', 'telefono', 'canal_preferido', 'notas'].forEach(function(campo) {
                    var control = form.querySelector('[name="' + campo + '"]');
                    if (control) control.value = contacto[campo] || (campo === 'canal_preferido' ? 'email' : '');
                });
            });

            var parametros = new URLSearchParams(window.location.search);
            if (parametros.get('modal') === 'crear' && $('#contactoCrearModal').length) {
                $('#contactoCrearModal').modal('show');
            }
            if (parametros.get('modal') === 'editar' && $('#contactoEditarModal').length) {
                var contactoId = parametros.get('contacto');
                var boton = Array.prototype.find.call(document.querySelectorAll('.js-editar-contacto'), function(elemento) {
                    try {
                        return String(JSON.parse(elemento.getAttribute('data-contacto') || '{}').id) === String(contactoId);
                    } catch (error) {
                        return false;
                    }
                });
                if (boton) boton.click();
            }
        });
