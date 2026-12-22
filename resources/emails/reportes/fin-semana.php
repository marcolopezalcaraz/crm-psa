<?php
declare(strict_types=1);

$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$actividades = (array) ($variables['actividades'] ?? []);
$rows = '';
foreach ($actividades as $actividad) {
    $rows .= '<tr><td style="padding:8px;border:1px solid #e4e7ec;">' . $escape($actividad['fecha'] ?? '') . '</td>'
        . '<td style="padding:8px;border:1px solid #e4e7ec;">' . $escape($actividad['usuario'] ?? '') . '</td>'
        . '<td style="padding:8px;border:1px solid #e4e7ec;">' . $escape($actividad['cliente'] ?? '') . '</td>'
        . '<td style="padding:8px;border:1px solid #e4e7ec;">' . $escape($actividad['actividad'] ?? '') . '</td>'
        . '<td align="right" style="padding:8px;border:1px solid #e4e7ec;">' . $escape($actividad['horas'] ?? '') . '</td></tr>';
}
$table = '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:20px 0;border-collapse:collapse;font-size:12px;">'
    . '<tr><th align="left" style="padding:8px;background:#20294f;color:#fff;">Fecha</th><th align="left" style="padding:8px;background:#20294f;color:#fff;">Usuario</th>'
    . '<th align="left" style="padding:8px;background:#20294f;color:#fff;">Cliente</th><th align="left" style="padding:8px;background:#20294f;color:#fff;">Actividad</th>'
    . '<th style="padding:8px;background:#20294f;color:#fff;">Horas</th></tr>' . $rows . '</table>';

return [
    'preheader' => 'Resumen de actividades registradas durante el fin de semana.',
    'title' => 'Actividades del fin de semana',
    'greeting' => 'Estimado administrador,',
    'content' => '<p style="margin:0;">Se registraron actividades entre el ' . $escape($variables['sabado'] ?? '')
        . ' y el ' . $escape($variables['domingo'] ?? '') . '.</p>' . $table,
    'notice' => 'Total de actividades: ' . count($actividades) . '. Horas registradas: '
        . number_format((float) ($variables['total_horas'] ?? 0), 1, ',', '.') . ' h.',
    'notice_type' => 'info',
    'text' => 'Reporte de actividades del fin de semana. Total de actividades: ' . count($actividades) . '.',
];
