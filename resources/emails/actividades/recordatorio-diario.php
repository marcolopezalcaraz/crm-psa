<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/components/detail-table.php';

$nombre = (string) ($variables['nombre'] ?? 'Usuario');
return [
    'preheader' => 'Recordatorio para registrar las actividades del día.',
    'title' => 'Recordatorio de actividades',
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0;">Todavía no se registraron actividades a su nombre durante el día de hoy.</p>'
        . renderCorporateEmailDetailTable([
            'Fecha' => $variables['fecha'] ?? '',
            'Departamento' => $variables['departamento'] ?? 'Sin departamento',
        ])
        . '<p style="margin:0;">Ingrese a la plataforma y complete el registro antes de finalizar la jornada.</p>',
    'action_url' => $variables['url'] ?? '',
    'action_label' => 'Registrar actividad',
    'notice' => 'Si no realizó actividades o tuvo un inconveniente técnico, comuníquelo al responsable correspondiente.',
    'notice_type' => 'warning',
    'text' => "Hola {$nombre},\n\nTodavía no se registraron actividades durante el día "
        . ($variables['fecha'] ?? '') . ".\nIngrese a la plataforma: " . ($variables['url'] ?? ''),
];
