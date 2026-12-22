<?php
declare(strict_types=1);

$escape = static fn (mixed $value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$nombre = (string) ($variables['nombre'] ?? 'Usuario');
$email = (string) ($variables['email'] ?? '');
$passwordTemporal = (string) ($variables['password_temporal'] ?? '');
$urlAcceso = (string) ($variables['url_acceso'] ?? '');

return [
    'preheader' => 'Se creó correctamente su acceso a la plataforma.',
    'title' => 'Acceso habilitado',
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0 0 16px;">Su cuenta fue creada correctamente. Ya puede ingresar a la plataforma de Russell Bedford Paraguay.</p>'
        . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:20px 0;border-collapse:collapse;">'
        . '<tr><td style="padding:11px 14px;background:#f5f7fa;border:1px solid #e4e7ec;font-weight:700;color:#20294f;width:34%;">Usuario</td>'
        . '<td style="padding:11px 14px;border:1px solid #e4e7ec;">' . $escape($email) . '</td></tr>'
        . '<tr><td style="padding:11px 14px;background:#f5f7fa;border:1px solid #e4e7ec;font-weight:700;color:#20294f;">Contraseña temporal</td>'
        . '<td style="padding:11px 14px;border:1px solid #e4e7ec;font-family:Consolas,monospace;">' . $escape($passwordTemporal) . '</td></tr>'
        . '</table>'
        . '<p style="margin:0;">Por seguridad, el sistema le solicitará crear una contraseña nueva durante el primer ingreso.</p>',
    'action_url' => $urlAcceso,
    'action_label' => 'Ingresar a la plataforma',
    'notice' => 'Este acceso es personal. No comparta su contraseña con otras personas.',
    'notice_type' => 'warning',
    'text' => "Hola {$nombre},\n\n"
        . "Su cuenta fue creada correctamente.\n"
        . "Usuario: {$email}\n"
        . "Contraseña temporal: {$passwordTemporal}\n"
        . "Acceso: {$urlAcceso}\n\n"
        . 'El sistema le solicitará crear una contraseña nueva durante el primer ingreso.',
];
