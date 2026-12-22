<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/components/detail-table.php';

$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$simpleTable = static function (string $title, array $items, string $nameKey, string $valueKey, string $valueLabel = '') use ($escape): string {
    if ($items === []) {
        return '';
    }
    $html = '<h2 style="margin:24px 0 10px;font-size:17px;color:#20294f;">' . $escape($title) . '</h2>'
        . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;font-size:13px;">';
    foreach (array_slice($items, 0, 5) as $item) {
        $html .= '<tr><td style="padding:9px;border:1px solid #e4e7ec;">' . $escape($item[$nameKey] ?? '') . '</td>'
            . '<td align="right" style="padding:9px;border:1px solid #e4e7ec;font-weight:700;">'
            . $escape($item[$valueKey] ?? 0) . $escape($valueLabel) . '</td></tr>';
    }
    return $html . '</table>';
};

$nombre = (string) ($variables['nombre'] ?? 'Usuario');
$metaAlcanzada = !empty($variables['meta_alcanzada']);
$content = '<p style="margin:0;">Este es el resumen de actividad correspondiente a <strong>'
    . $escape($variables['mes'] ?? '') . '</strong>.</p>'
    . renderCorporateEmailDetailTable([
        'Horas normales' => number_format((float) ($variables['horas_normales'] ?? 0), 1, ',', '.') . ' h',
        'Horas extras' => number_format((float) ($variables['horas_extras'] ?? 0), 1, ',', '.') . ' h',
        'Meta mensual' => number_format((float) ($variables['meta_mensual'] ?? 0), 1, ',', '.') . ' h',
        'Horas alcanzadas' => number_format((float) ($variables['horas_alcanzadas'] ?? 0), 1, ',', '.') . ' h',
        'Días con registro' => (string) ($variables['dias_con_registro'] ?? 0),
        'Cobertura' => number_format((float) ($variables['porcentaje_cobertura'] ?? 0), 1, ',', '.') . '%',
    ])
    . $simpleTable('Actividades más realizadas', (array) ($variables['top_actividades'] ?? []), 'actividad', 'cantidad')
    . $simpleTable('Clientes más atendidos', (array) ($variables['top_clientes'] ?? []), 'cliente', 'cantidad');

return [
    'preheader' => 'Resumen mensual de actividades y metas.',
    'title' => 'Reporte mensual de actividad',
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => $content,
    'notice' => $metaAlcanzada
        ? 'La meta mensual fue alcanzada.'
        : 'La meta mensual no fue alcanzada. Horas faltantes: ' . number_format((float) ($variables['horas_faltantes'] ?? 0), 1, ',', '.') . ' h.',
    'notice_type' => $metaAlcanzada ? 'info' : 'warning',
    'text' => 'Reporte mensual de ' . ($variables['mes'] ?? '') . '. Horas alcanzadas: '
        . number_format((float) ($variables['horas_alcanzadas'] ?? 0), 1) . ' h.',
];
