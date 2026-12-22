<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/components/detail-table.php';

$nombre = (string) ($variables['nombre'] ?? 'Responsable');
$usuario = (string) ($variables['usuario'] ?? 'Un usuario');
$titulo = (string) ($variables['titulo'] ?? 'Tarea contractual');

return [
    'preheader' => 'Se registraron horas en una tarea contractual.',
    'title' => 'Horas cargadas en el contrato',
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0;"><strong>' . htmlspecialchars($usuario, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
        . '</strong> registró horas en una tarea de su contrato.</p>'
        . renderCorporateEmailDetailTable([
            'Tarea' => $titulo,
            'Contrato' => $variables['contrato'] ?? '',
            'Cliente' => $variables['cliente'] ?? '',
            'Fecha' => $variables['fecha'] ?? '',
            'Horario' => $variables['horario'] ?? '',
            'Actividad registrada' => $variables['actividad_registro'] ?? '',
            'Horas normales' => $variables['horas_normales'] ?? '',
            'Horas extras' => $variables['horas_extras'] ?? '',
        ])
        . (!empty($variables['comentario'])
            ? '<p style="margin:18px 0 0;"><strong style="color:#20294f;">Comentario</strong><br>'
                . nl2br(htmlspecialchars((string) $variables['comentario'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) . '</p>'
            : ''),
    'action_url' => $variables['url'] ?? '',
    'action_label' => 'Ver asignación del contrato',
    'text' => "Horas cargadas en el contrato\nUsuario: {$usuario}\nTarea: {$titulo}\nContrato: "
        . ($variables['contrato'] ?? '') . "\nVer: " . ($variables['url'] ?? ''),
];
