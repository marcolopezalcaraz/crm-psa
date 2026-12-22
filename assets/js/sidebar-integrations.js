(function () {
    'use strict';

    const propuestas = {
        sasyf: {
            titulo: 'Integración con SASYF',
            icono: 'fas fa-link',
            resumen: 'Consulta controlada de información comercial y financiera proveniente de SASYF.',
            opciones: [
                'Consulta de clientes por razón social o RUC.',
                'Visualización de contratos, cuotas, saldos y vencimientos.',
                'Consulta de ventas, facturas y estados electrónicos disponibles.',
                'Paneles ejecutivos y gráficos de situación financiera en modo de solo lectura.'
            ]
        },
        starsoft: {
            titulo: 'Integración con Starsoft',
            icono: 'fas fa-plug',
            resumen: 'Consolidación y visualización de información gerencial proveniente de Starsoft.',
            opciones: [
                'Dashboards interactivos de ventas, compras, inventario y flujo financiero.',
                'Indicadores de cuentas por cobrar, morosidad y saldos por cliente.',
                'Alertas de stock, vencimientos y desviaciones relevantes.',
                'Reportes gerenciales programados y comparativos por período.'
            ]
        },
        automatizacion: {
            titulo: 'Automatización de procesos',
            icono: 'fas fa-robot',
            resumen: 'Diseño de flujos para reducir tareas repetitivas y mejorar el seguimiento operativo.',
            opciones: [
                'Circuitos de aprobación con responsables, estados y trazabilidad.',
                'Recordatorios automáticos para vencimientos, tareas y seguimientos.',
                'Sincronización controlada de información entre sistemas.',
                'Generación y distribución programada de reportes.',
                'Controles por excepción y alertas cuando una regla no se cumple.'
            ]
        },
        marketing: {
            titulo: 'Marketing para CRM',
            icono: 'fas fa-bullhorn',
            resumen: 'Herramientas para atraer, segmentar y acompañar prospectos hasta convertirlos en oportunidades comerciales.',
            opciones: [
                'Segmentación dinámica de clientes y prospectos por perfil, interés, origen y comportamiento.',
                'Campañas de email con plantillas, programación, pruebas A/B y control de suscripciones.',
                'Formularios y páginas de captación que creen prospectos y asignen responsables automáticamente.',
                'Flujos de nutrición con mensajes, tareas y seguimientos activados por eventos o interacción.',
                'Calificación de prospectos según interés y actividad para priorizar el trabajo comercial.',
                'Paneles de embudo, conversión, rendimiento de campañas, atribución y retorno de inversión.'
            ]
        },
        slack: {
            titulo: 'Integración con Slack',
            icono: 'fab fa-slack',
            resumen: 'Conexión de eventos del sistema con canales y flujos colaborativos en Slack.',
            opciones: [
                'Alertas de tareas vencidas, contratos, aprobaciones y eventos críticos.',
                'Resúmenes diarios o semanales enviados a canales seleccionados.',
                'Formularios y solicitudes que generen tareas o seguimientos en el sistema.',
                'Notificaciones con enlaces directos al registro correspondiente.',
                'Flujos de aprobación y confirmación con trazabilidad.'
            ]
        }
    };

    function cargarPropuesta(clave) {
        const propuesta = propuestas[clave];
        if (!propuesta) return false;

        const icono = document.getElementById('integrationInfoIcon');
        icono.className = propuesta.icono + ' mr-2';
        document.getElementById('integrationInfoTitleText').textContent = propuesta.titulo;
        document.getElementById('integrationInfoSummary').textContent = propuesta.resumen;

        const lista = document.getElementById('integrationInfoOptions');
        lista.innerHTML = '';
        propuesta.opciones.forEach(function (texto) {
            const item = document.createElement('li');
            item.className = 'integration-info-item';
            const marca = document.createElement('i');
            marca.className = 'fas fa-check-circle';
            marca.setAttribute('aria-hidden', 'true');
            const contenido = document.createElement('span');
            contenido.textContent = texto;
            item.appendChild(marca);
            item.appendChild(contenido);
            lista.appendChild(item);
        });

        return true;
    }

    function inicializar() {
        const modal = document.getElementById('integrationInfoModal');
        if (!modal) return;
        let disparadorActivo = null;

        // La capa vive directamente bajo body y no comparte el estado global de
        // los modales Bootstrap utilizados en las demás pantallas.
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        function cerrar() {
            if (modal.hidden) return;
            modal.hidden = true;
            document.body.classList.remove('integration-info-open');
            if (disparadorActivo) disparadorActivo.focus();
            disparadorActivo = null;
        }

        function abrir(boton) {
            if (!cargarPropuesta(boton.dataset.integration)) return;
            disparadorActivo = boton;
            modal.hidden = false;
            document.body.classList.add('integration-info-open');
            const cerrarButton = modal.querySelector('[data-integration-modal-close]');
            if (cerrarButton) cerrarButton.focus();
        }

        document.querySelectorAll('.sidebar-static-integration[data-integration]').forEach(function (boton) {
            if (boton.dataset.modalInicializado === '1') return;
            boton.dataset.modalInicializado = '1';
            boton.addEventListener('click', function (event) {
                event.preventDefault();
                abrir(boton);
            });
        });

        modal.querySelectorAll('[data-integration-modal-close]').forEach(function (boton) {
            boton.addEventListener('click', cerrar);
        });

        modal.addEventListener('click', function (event) {
            if (event.target === modal) cerrar();
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modal.hidden) {
                cerrar();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', inicializar, { once: true });
    } else {
        inicializar();
    }
})();
