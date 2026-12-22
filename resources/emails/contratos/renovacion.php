<?php
declare(strict_types=1);

$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$sections = '';
foreach (($variables['secciones'] ?? []) as $section) {
    if (empty($section['contratos'])) {
        continue;
    }
    $sections .= '<h2 style="margin:24px 0 10px;font-size:17px;color:#20294f;">' . $escape($section['titulo'] ?? '') . '</h2>';
    $sections .= '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;font-size:13px;">'
        . '<tr><th align="left" style="padding:9px;background:#20294f;color:#fff;">Contrato</th>'
        . '<th align="left" style="padding:9px;background:#20294f;color:#fff;">Cliente</th>'
        . '<th align="left" style="padding:9px;background:#20294f;color:#fff;">Responsable</th></tr>';
    foreach ($section['contratos'] as $contrato) {
        $sections .= '<tr><td style="padding:9px;border:1px solid #e4e7ec;">' . $escape($contrato['numero'] ?? '') . '</td>'
            . '<td style="padding:9px;border:1px solid #e4e7ec;">' . $escape($contrato['cliente'] ?? '') . '</td>'
            . '<td style="padding:9px;border:1px solid #e4e7ec;">' . $escape($contrato['responsable'] ?? 'Sin asignar') . '</td></tr>';
    }
    $sections .= '</table>';
}

$total = (int) ($variables['total'] ?? 0);
return [
    'preheader' => 'Contratos con renovación automática que requieren seguimiento.',
    'title' => 'Renovación de contratos',
    'greeting' => 'Estimado equipo,',
    'content' => '<p style="margin:0;">Se detectaron contratos con renovación automática que requieren seguimiento.</p>' . $sections,
    'notice' => 'Total de contratos incluidos: ' . $total . '.',
    'notice_type' => 'warning',
    'text' => 'Recordatorio de renovación de contratos. Total: ' . $total . '.',
];
