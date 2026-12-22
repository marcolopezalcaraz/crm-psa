<?php

/**
 * Novedades visibles desde el número de versión del menú lateral.
 *
 * Para una próxima versión, agregue una nueva entrada con el mismo formato y
 * actualice APP_VERSION en includes/config.php.
 */
return [
    '1.5.2' => [
        'fecha' => 'En preparación',
        'agregado' => [],
        'mejorado' => [
            'Arranque más rápido al retirar verificaciones de esquema de cada petición.',
            'Recursos de tablas y exportación servidos localmente para reducir latencia.',
            'Calendario, login, iconos y fuentes disponibles sin depender de servicios CDN.',
            'Caché HTTP de recursos estáticos para acelerar las visitas posteriores.',
            'Enrutamiento interno exclusivamente mediante URLs limpias.',
            'Herramientas de mantenimiento peligrosas retiradas de la superficie web.',
            'Metadatos y dependencias frontend ordenados con versiones coherentes.',
            'Correos automáticos identificados con el nombre completo de la plataforma.',
        ],
        'corregido' => [
            'Las URLs PHP históricas dejaron de formar parte de la aplicación y responden como rutas inexistentes.',
        ],
    ],
    '1.4.1' => [
        'fecha' => '24/10/2026',
        'agregado' => [
            'Cotizador de servicios con selección de clientes activos y responsables administradores.',
            'Histórico de cotizaciones con consulta del detalle completo en una ventana modal.',
            'Planificación y seguimiento de tareas contractuales dentro de las ejecuciones del contrato.',
            'Herramientas para migrar los proyectos y tareas existentes al esquema contractual.',
            'Información de licencia GNU AGPL v3 y titulares del sistema.',
        ],
        'mejorado' => [
            'Dashboard principal con indicadores operativos, económicos y comerciales accionables.',
            'Identificación visual de ejecuciones principales y adicionales.',
            'Pausa y reanudación de ejecuciones para controlar cuándo se pueden cargar horas.',
            'Formulario simplificado para registrar avances y completar tareas contractuales.',
            'Control económico y configuración de rentabilidad disponibles para administración.',
            'Contadores, filtros y vistas de seguimiento contractual más claros para el usuario.',
        ],
    ],
];
