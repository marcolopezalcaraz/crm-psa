<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/components/detail-table.php';

$nombre = (string) ($variables['nombre'] ?? 'Usuario');
$titulo = (string) ($variables['titulo'] ?? 'Tarea contractual');
$estadoNuevo = (string) ($variables['estado_nuevo'] ?? $variables['estado'] ?? '');
$cancelada = strtolower((string) ($variables['tipo'] ?? '')) === 'cancelada';

return [
    'preheader' => 'Cambió el estado de una tarea contractual.',
    'title' => $cancelada ? 'Tarea contractual cancelada' : 'Tarea contractual completada',
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0;">Se actualizó el estado de la siguiente tarea contractual.</p>'
        . renderCorporateEmailDetailTable([
            'Tarea' => $titulo,
            'Contrato' => $variables['contrato'] ?? '',
            'Cliente' => $variables['cliente'] ?? '',
            'Estado anterior' => $variables['estado_anterior'] ?? '',
            'Estado actual' => $estadoNuevo,
            'Fecha límite' => $variables['fecha_limite'] ?? '',
            'Horas estimadas' => $variables['horas_estimadas'] ?? '',
            'Horas ya cargadas' => $variables['cancelacion_horas'] ?? '',
        ]),
    'action_url' => $variables['url'] ?? '',
    'action_label' => 'Ver mis tareas contractuales',
    'notice' => $cancelada ? 'La tarea permanecerá en el historial del contrato.' : '',
    'notice_type' => $cancelada ? 'warning' : 'info',
    'text' => "Cambio de estado de tarea contractual\nTarea: {$titulo}\nEstado: {$estadoNuevo}\nContrato: "
        . ($variables['contrato'] ?? '') . "\nVer: " . ($variables['url'] ?? ''),
];
