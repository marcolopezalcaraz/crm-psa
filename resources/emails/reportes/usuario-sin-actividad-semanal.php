<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/components/detail-table.php';

$nombre = (string) ($variables['nombre'] ?? 'Usuario');
return [
    'preheader' => 'No se encontraron actividades registradas durante la semana.',
    'title' => 'Semana sin actividades registradas',
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0;">No se encontraron actividades registradas a su nombre durante el período indicado.</p>'
        . renderCorporateEmailDetailTable([
            'Desde' => $variables['desde'] ?? '',
            'Hasta' => $variables['hasta'] ?? '',
            'Departamento' => $variables['departamento'] ?? 'Sin departamento',
        ])
        . '<p style="margin:0;">Verifique sus registros y complete cualquier actividad pendiente.</p>',
    'action_url' => $variables['url'] ?? '',
    'action_label' => 'Abrir la plataforma',
    'notice' => 'Si esta situación corresponde a una ausencia o a un inconveniente técnico, informe al administrador.',
    'notice_type' => 'warning',
    'text' => "Hola {$nombre},\n\nNo se encontraron actividades entre " . ($variables['desde'] ?? '')
        . ' y ' . ($variables['hasta'] ?? '') . ".\nAcceso: " . ($variables['url'] ?? ''),
];
