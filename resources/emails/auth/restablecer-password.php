<?php
declare(strict_types=1);

$nombre = (string) ($variables['nombre'] ?? 'Usuario');
$urlRestablecer = (string) ($variables['url_restablecer'] ?? '');

return [
    'preheader' => 'Solicitud para crear una nueva contraseña.',
    'title' => 'Restablecer contraseña',
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0 0 16px;">Recibimos una solicitud para restablecer la contraseña de su cuenta.</p>'
        . '<p style="margin:0;">El enlace estará disponible durante 30 minutos y solamente podrá utilizarse una vez.</p>',
    'action_url' => $urlRestablecer,
    'action_label' => 'Crear una nueva contraseña',
    'notice' => 'Si no solicitó este cambio, ignore este mensaje. Su contraseña actual continuará funcionando.',
    'notice_type' => 'info',
    'text' => "Hola {$nombre},\n\n"
        . "Recibimos una solicitud para restablecer su contraseña.\n"
        . "Use este enlace para crear una nueva contraseña:\n{$urlRestablecer}\n\n"
        . 'El enlace vence en 30 minutos y puede utilizarse una sola vez. Si no solicitó este cambio, ignore este mensaje.',
];
