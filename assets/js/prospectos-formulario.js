(function ($) {
    'use strict';
    var configNode = document.getElementById('prospectos-config');
    var config = configNode ? JSON.parse(configNode.textContent || '{}') : {};

    function etapaPorEstado(estado) {
        return (config.etapasPorEstado || {})[estado] || 'Prospección';
    }

    function calcularProbabilidad() {
        var etapa = $('#etapa_venta').val();
        var fuente = $('#fuente_contacto').val();
        var prioridad = $('#prioridad').val();
        var fechaContacto = $('#fecha_contacto').val();
        var contactos = 0;
        $('#contactos-container input[name="contactos_nombre[]"]').each(function () {
            if ($(this).val().trim() !== '') contactos++;
        });

        var etapas = config.probabilidadEtapa || {};
        var fuentes = config.probabilidadFuente || {};
        var prioridades = config.ajustePrioridad || {};
        var tiempo = 0;
        if (fechaContacto) {
            tiempo = Math.max(-20, -((Date.now() - new Date(fechaContacto).getTime()) / 86400000 * 2));
        }
        var total = (etapas[etapa] || 10) + (fuentes[fuente] || 20)
            + (prioridades[prioridad] || 0) + contactos * 5 + tiempo;
        $('#probabilidad_conversion').val(Math.round(Math.min(100, Math.max(0, total))));
    }

    function actualizarReferido(limpiar) {
        var fuente = $('#fuente_contacto').val();
        var $contenedor = $('#empresa_referida_container');
        var $cliente = $('#empresa_referida_cliente_block');
        var $empleado = $('#empresa_referida_empleado_block');
        var $texto = $('#empresa_referida_texto_block');
        var $selCliente = $('#empresa_referida');
        var $selEmpleado = $('#empresa_referida_empleado');
        var $inpTexto = $('#empresa_referida_texto');

        $cliente.hide(); $empleado.hide(); $texto.hide();
        $selCliente.prop('required', false);
        $selEmpleado.prop('required', false);
        $inpTexto.prop('required', false);
        if (limpiar) {
            $selCliente.val(''); $selEmpleado.val(''); $inpTexto.val('');
        }

        if (fuente === 'Referido' || fuente === 'Referido de Clientes') {
            $contenedor.show(); $cliente.show(); $selCliente.prop('required', true);
        } else if (fuente === 'Referido de Empleados') {
            $contenedor.show(); $empleado.show(); $selEmpleado.prop('required', true);
        } else if (fuente === 'Referido de Socios' || fuente === 'Referido de Terceros') {
            $contenedor.show(); $texto.show(); $inpTexto.prop('required', true);
            var socio = fuente === 'Referido de Socios';
            $('#empresa_referida_texto_label').text(socio ? 'Socio que refirió' : 'Tercero que refirió');
            $inpTexto.attr('placeholder', socio ? 'Nombre del socio u organización' : 'Nombre del tercero u organización');
        } else {
            $contenedor.hide();
        }
        calcularProbabilidad();
    }

    function sincronizarEtapa() {
        var etapa = etapaPorEstado($('#estado').val());
        $('#etapa_venta').val(etapa);
        $('#etapa_venta_display').val(etapa);
        calcularProbabilidad();
    }

    function prepararValorEstimado() {
        var $visible = $('#valor_estimado_display');
        var $oculto = $('#valor_estimado');
        if (!$visible.length || !$oculto.length) return;
        function sincronizar() {
            var limpio = $visible.val().replace(/[^\d]/g, '');
            $oculto.val(limpio);
            $visible.val(limpio ? parseInt(limpio, 10).toLocaleString('es-PY') : '');
        }
        $visible.on('input', sincronizar);
        sincronizar();
    }

    $(function () {
        $('#fuente_contacto').on('change', function () { actualizarReferido(true); });
        $('#prioridad, #fecha_contacto').on('change', calcularProbabilidad);
        $('#contactos-container').on('input', 'input[name="contactos_nombre[]"]', calcularProbabilidad);
        $('#estado').on('change', sincronizarEtapa);
        actualizarReferido(false);
        sincronizarEtapa();
        prepararValorEstimado();
    });
})(jQuery);
