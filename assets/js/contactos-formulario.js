$(document).ready(function() {
    // El formulario individual usa catálogos embebidos, no bloques múltiples.
    var formularios = document.querySelectorAll('[data-contacto-form]');
    if (formularios.length) {
        formularios.forEach(function(form) {
        var dataNode = document.getElementById(form.dataset.contactosJson);
        var tipo = form.querySelector('[name="tipo_cliente"]');
        var cliente = form.querySelector('[name="cliente_id"]');
        var data = JSON.parse(dataNode.textContent);

        function cargarEntidades(seleccionado) {
            var entidades = tipo.value === 'cliente' ? data.clientes :
                (tipo.value === 'potencial' ? data.prospectos : []);
            cliente.replaceChildren(new Option(
                tipo.value ? 'Selecciona un cliente' : 'Primero selecciona el tipo de cliente', ''
            ));
            entidades.forEach(function(entidad) {
                cliente.add(new Option(entidad.nombre, String(entidad.id)));
            });
            cliente.value = seleccionado || '';
            if (cliente.selectedIndex < 0) cliente.selectedIndex = 0;
        }

        tipo.addEventListener('change', function() {
            cargarEntidades('');
        });
        form.contactoCargarEntidades = cargarEntidades;
        cargarEntidades(data.seleccionado);
        });
        return;
    }

    if (!$('#contactos-container').length) {
        return;
    }

    var contactoBlockTemplate = $('#contactos-container .contacto-block:first').prop('outerHTML');

    function actualizarNumeracionContactos() {
        $('#contactos-container .contacto-block').each(function(index) {
            $(this).find('h6').text('Contacto ' + (index + 1));
        });
    }

    function actualizarBotonesEliminarContactos() {
        var total = $('#contactos-container .contacto-block').length;
        $('#contactos-container .contacto-block').each(function() {
            $(this).find('.eliminar-contacto').toggle(total > 1);
        });
    }

    function crearBloqueContactoVacio() {
        var $bloque = $(contactoBlockTemplate);
        $bloque.find('input').val('');
        $bloque.find('select').prop('selectedIndex', 0);
        return $bloque;
    }

    function aplicarDatosContacto($bloque, contacto) {
        $bloque.find('input[name="contactos_nombre[]"]').val(contacto.nombre || '');
        $bloque.find('input[name="contactos_cargo[]"]').val(contacto.cargo || '');
        $bloque.find('input[name="contactos_email[]"]').val(contacto.email || '');
        $bloque.find('input[name="contactos_telefono[]"]').val(contacto.telefono || '');
        $bloque.find('input[name="contactos_notas[]"]').val(contacto.notas || '');

        var canal = contacto.canal_preferido || 'email';
        $bloque.find('select[name="contactos_canal_preferido[]"]').val(canal);
    }

    function renderContactosEnFormulario(contactos) {
        var $container = $('#contactos-container');
        $container.empty();

        if (!contactos || contactos.length === 0) {
            $container.append(crearBloqueContactoVacio());
        } else {
            contactos.forEach(function(contacto) {
                var $bloque = crearBloqueContactoVacio();
                aplicarDatosContacto($bloque, contacto);
                $container.append($bloque);
            });
        }

        actualizarNumeracionContactos();
        actualizarBotonesEliminarContactos();
    }

    function resolverTipoEntidadActual() {
        var $tipoRadio = $('input[name="tipo_cliente"]:checked');
        if ($tipoRadio.length) {
            return $tipoRadio.val() === 'prospecto' ? 'prospecto' : 'cliente';
        }

        var $tipoSelect = $('#tipo_cliente');
        if ($tipoSelect.length) {
            return $tipoSelect.val() === 'prospecto' ? 'prospecto' : 'cliente';
        }

        return null;
    }

    function usaCargaDinamicaOportunidades() {
        return $('#cliente_potencial_id, #cliente_id').length > 0;
    }

    function cargarContactosDesdeEntidad(entidadId, tipoEntidad) {
        if (!entidadId || !tipoEntidad) {
            return;
        }

        $.getJSON('/contactos/entidad', {
            entidad_id: entidadId,
            tipo_entidad: tipoEntidad
        })
        .done(function(data) {
            renderContactosEnFormulario((data && data.contactos) ? data.contactos : []);
        })
        .fail(function() {
            renderContactosEnFormulario([]);
        });
    }

    function cargarContactosSegunSeleccion() {
        if (!usaCargaDinamicaOportunidades()) {
            return;
        }

        var tipoEntidad = resolverTipoEntidadActual();
        var entidadId = 0;

        if (tipoEntidad === 'prospecto') {
            entidadId = parseInt($('#cliente_potencial_id').val(), 10) || 0;
        } else if (tipoEntidad === 'cliente') {
            entidadId = parseInt($('#cliente_id').val(), 10) || 0;
        }

        if (!entidadId || !tipoEntidad) {
            renderContactosEnFormulario([]);
            return;
        }

        cargarContactosDesdeEntidad(entidadId, tipoEntidad);
    }

    $('#agregarContacto').on('click', function() {
        var $nuevo = crearBloqueContactoVacio();
        $('#contactos-container').append($nuevo);
        actualizarNumeracionContactos();
        actualizarBotonesEliminarContactos();
    });

    $('#contactos-container').on('click', '.eliminar-contacto', function() {
        if ($('#contactos-container .contacto-block').length > 1) {
            $(this).closest('.contacto-block').remove();
            actualizarNumeracionContactos();
            actualizarBotonesEliminarContactos();
        }
    });

    if (usaCargaDinamicaOportunidades()) {
        $('#cliente_potencial_id, #cliente_id').on('change', cargarContactosSegunSeleccion);
        $('input[name="tipo_cliente"], #tipo_cliente').on('change', function() {
            setTimeout(cargarContactosSegunSeleccion, 0);
        });
        setTimeout(cargarContactosSegunSeleccion, 0);
    }

    actualizarBotonesEliminarContactos();
});
