<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/components/detail-table.php';

$nombre = (string) ($variables['nombre'] ?? 'Usuario');
$titulo = (string) ($variables['titulo'] ?? 'Tarea contractual');

return [
    'preheader' => 'Se le asignó una nueva tarea contractual.',
    'title' => 'Nueva tarea contractual',
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0;">Se le asignó una nueva tarea dentro de un contrato.</p>'
        . renderCorporateEmailDetailTable([
            'Tarea' => $titulo,
            'Contrato' => $variables['contrato'] ?? '',
            'Cliente' => $variables['cliente'] ?? '',
            'Actividad' => $variables['actividad'] ?? '',
            'Responsable del contrato' => $variables['responsable_contrato'] ?? '',
            'Estado' => $variables['estado'] ?? '',
            'Fecha límite' => $variables['fecha_limite'] ?? '',
            'Horas estimadas' => $variables['horas_estimadas'] ?? '',
        ])
        . (!empty($variables['descripcion'])
            ? '<p style="margin:18px 0 0;"><strong style="color:#20294f;">Descripción</strong><br>'
                . nl2br(htmlspecialchars((string) $variables['descripcion'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) . '</p>'
            : ''),
    'action_url' => $variables['url'] ?? '',
    'action_label' => 'Ver mis tareas contractuales',
    'text' => "Nueva tarea contractual\nTarea: {$titulo}\nContrato: " . ($variables['contrato'] ?? '')
        . "\nCliente: " . ($variables['cliente'] ?? '') . "\nVer: " . ($variables['url'] ?? ''),
];
