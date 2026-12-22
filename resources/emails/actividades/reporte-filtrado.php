<?php
declare(strict_types=1);

$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$registros = (array) ($variables['registros'] ?? []);
$rows = '';
foreach ($registros as $registro) {
    $rows .= '<tr>'
        . '<td style="padding:7px;border:1px solid #e4e7ec;white-space:nowrap;">' . $escape($registro['fecha'] ?? '') . '</td>'
        . '<td style="padding:7px;border:1px solid #e4e7ec;">' . $escape($registro['cliente'] ?? '') . '</td>'
        . '<td style="padding:7px;border:1px solid #e4e7ec;">' . $escape($registro['actividad'] ?? '') . '</td>'
        . '<td style="padding:7px;border:1px solid #e4e7ec;white-space:nowrap;">' . $escape($registro['horario'] ?? '') . '</td>'
        . '<td align="right" style="padding:7px;border:1px solid #e4e7ec;white-space:nowrap;">' . $escape($registro['horas_normales'] ?? '') . '</td>'
        . '<td align="right" style="padding:7px;border:1px solid #e4e7ec;white-space:nowrap;">' . $escape($registro['horas_extras'] ?? '') . '</td>'
        . '</tr>';
}
$detail = $registros === []
    ? '<p style="margin:20px 0 0;color:#667085;">No hay actividades registradas en el período seleccionado.</p>'
    : '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:20px 0;border-collapse:collapse;font-size:11px;">'
        . '<tr><th align="left" style="padding:7px;background:#20294f;color:#fff;">Fecha</th><th align="left" style="padding:7px;background:#20294f;color:#fff;">Cliente</th>'
        . '<th align="left" style="padding:7px;background:#20294f;color:#fff;">Actividad</th><th align="left" style="padding:7px;background:#20294f;color:#fff;">Horario</th>'
        . '<th style="padding:7px;background:#20294f;color:#fff;">Normales</th><th style="padding:7px;background:#20294f;color:#fff;">Extras</th></tr>'
        . $rows . '</table>';

return [
    'preheader' => 'Reporte filtrado de actividades registradas.',
    'title' => 'Reporte de actividades',
    'greeting' => 'Estimado/a,',
    'content' => '<p style="margin:0;">Se remite el reporte de actividades de <strong>' . $escape($variables['usuario'] ?? '')
        . '</strong>, correspondiente al período comprendido entre el <strong>' . $escape($variables['fecha_desde'] ?? '')
        . '</strong> y el <strong>' . $escape($variables['fecha_hasta'] ?? '') . '</strong>.</p>' . $detail,
    'notice' => 'Registros: ' . count($registros) . '. Horas normales: ' . $escape($variables['total_normales'] ?? '0h 0m')
        . '. Horas extras: ' . $escape($variables['total_extras'] ?? '0h 0m') . '.',
    'notice_type' => 'info',
    'text' => 'Reporte de actividades de ' . ($variables['usuario'] ?? '') . '. Período: '
        . ($variables['fecha_desde'] ?? '') . ' al ' . ($variables['fecha_hasta'] ?? '') . '.',
];
