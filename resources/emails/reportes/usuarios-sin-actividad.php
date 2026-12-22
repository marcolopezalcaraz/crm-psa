<?php
declare(strict_types=1);

$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$usuarios = (array) ($variables['usuarios'] ?? []);
$rows = '';
foreach ($usuarios as $index => $usuario) {
    $rows .= '<tr><td style="padding:9px;border:1px solid #e4e7ec;">' . ($index + 1) . '</td>'
        . '<td style="padding:9px;border:1px solid #e4e7ec;">' . $escape($usuario['nombre'] ?? '') . '</td>'
        . '<td style="padding:9px;border:1px solid #e4e7ec;">' . $escape($usuario['departamento'] ?? 'Sin departamento') . '</td></tr>';
}
$table = '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:20px 0;border-collapse:collapse;font-size:13px;">'
    . '<tr><th style="padding:9px;background:#20294f;color:#fff;">N.º</th><th align="left" style="padding:9px;background:#20294f;color:#fff;">Usuario</th>'
    . '<th align="left" style="padding:9px;background:#20294f;color:#fff;">Departamento</th></tr>' . $rows . '</table>';
$total = count($usuarios);

return [
    'preheader' => 'Reporte de usuarios sin actividad registrada.',
    'title' => 'Usuarios sin actividad registrada',
    'greeting' => 'Estimado administrador,',
    'content' => '<p style="margin:0;">Se detectaron <strong>' . $total . '</strong> usuarios sin registros de actividad para el día '
        . $escape($variables['fecha'] ?? '') . '.</p>' . $table,
    'notice' => 'Revise los casos e informe cualquier ausencia o inconveniente de carga.',
    'notice_type' => 'warning',
    'text' => 'Usuarios sin actividad registrada: ' . $total . '. Fecha: ' . ($variables['fecha'] ?? '') . '.',
];
