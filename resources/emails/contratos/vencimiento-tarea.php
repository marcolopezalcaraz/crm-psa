<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/components/detail-table.php';

$nombre = (string) ($variables['nombre'] ?? 'Usuario');
$tituloAviso = (string) ($variables['titulo_aviso'] ?? 'Vencimiento de tarea contractual');
$tipo = (string) ($variables['tipo'] ?? 'proxima');

return [
    'preheader' => $tituloAviso,
    'title' => $tituloAviso,
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0;">La siguiente tarea contractual requiere su atención.</p>'
        . renderCorporateEmailDetailTable([
            'Tarea' => $variables['tarea'] ?? '',
            'Contrato' => $variables['contrato'] ?? '',
            'Cliente' => $variables['cliente'] ?? '',
            'Vencimiento' => $variables['fecha_limite'] ?? '',
        ]),
    'action_url' => $variables['url'] ?? '',
    'action_label' => 'Ver mis tareas contractuales',
    'notice' => $tipo === 'vencida' ? 'La fecha límite ya fue superada.' : '',
    'notice_type' => $tipo === 'vencida' ? 'critical' : 'warning',
    'text' => $tituloAviso . "\nTarea: " . ($variables['tarea'] ?? '') . "\nContrato: "
        . ($variables['contrato'] ?? '') . "\nVencimiento: " . ($variables['fecha_limite'] ?? '')
        . "\nVer: " . ($variables['url'] ?? ''),
];
