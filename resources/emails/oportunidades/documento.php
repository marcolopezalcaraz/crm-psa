<?php
declare(strict_types=1);

$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$mensaje = trim((string) ($variables['mensaje'] ?? ''));

return [
    'preheader' => 'Documento enviado desde la gestión de oportunidades.',
    'title' => 'Documento de oportunidad',
    'greeting' => 'Estimado/a,',
    'content' => '<p style="margin:0 0 18px;white-space:pre-line;">' . $escape($mensaje !== '' ? $mensaje : 'Se adjunta el documento solicitado.') . '</p>'
        . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse:collapse;font-size:13px;">'
        . '<tr><td style="padding:10px;background:#f5f7fa;border:1px solid #e4e7ec;font-weight:700;color:#20294f;width:42%;">Oportunidad</td>'
        . '<td style="padding:10px;border:1px solid #e4e7ec;">#' . $escape($variables['oportunidad_id'] ?? '') . '</td></tr>'
        . '<tr><td style="padding:10px;background:#f5f7fa;border:1px solid #e4e7ec;font-weight:700;color:#20294f;">Documento</td>'
        . '<td style="padding:10px;border:1px solid #e4e7ec;">' . $escape($variables['documento_nombre'] ?? '') . '</td></tr></table>',
    'notice' => !empty($variables['adjunto'])
        ? 'El documento solicitado se encuentra adjunto a este mensaje.'
        : 'Este mensaje fue enviado sin archivo adjunto.',
    'notice_type' => 'info',
    'text' => ($mensaje !== '' ? $mensaje : 'Se remite el documento solicitado.') . "\n\nReferencia: oportunidad #"
        . ($variables['oportunidad_id'] ?? '') . ', documento #' . ($variables['documento_id'] ?? '') . '.',
];
