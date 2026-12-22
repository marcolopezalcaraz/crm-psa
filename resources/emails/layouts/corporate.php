<?php
declare(strict_types=1);

/**
 * Layout corporativo base para correos de Russell Bedford Paraguay.
 *
 * Variables admitidas:
 * - preheader: texto breve mostrado por el cliente de correo.
 * - title: título principal del mensaje.
 * - greeting: saludo, por ejemplo "Hola Marco,".
 * - content: contenido HTML ya escapado/controlado por la aplicación.
 * - action_url/action_label: botón principal opcional.
 * - notice: aviso opcional debajo del contenido.
 * - notice_type: info, warning o critical.
 * - logo_url: URL pública absoluta del logotipo.
 * - product_name: nombre del producto mostrado en el pie.
 */
function renderCorporateEmail(array $data): string
{
    $escape = static fn (mixed $value): string => htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    $preheader = $escape($data['preheader'] ?? 'Notificación de Russell Bedford Paraguay');
    $title = $escape($data['title'] ?? 'Notificación');
    $greeting = $escape($data['greeting'] ?? 'Hola,');
    $content = (string) ($data['content'] ?? '');
    $actionUrl = trim((string) ($data['action_url'] ?? ''));
    $actionLabel = $escape($data['action_label'] ?? 'Ver detalle');
    $notice = trim((string) ($data['notice'] ?? ''));
    $noticeType = (string) ($data['notice_type'] ?? 'info');
    $defaultLogoUrl = defined('CRM_PUBLIC_URL')
        ? rtrim((string) CRM_PUBLIC_URL, '/') . '/img/russel-bedford-logo-new.png'
        : '';
    $logoUrl = $escape($data['logo_url'] ?? $defaultLogoUrl);
    $productName = $escape(
        $data['product_name'] ?? 'Plataforma de Gestión Comercial, Contractual y Operativa'
    );

    $noticeColors = [
        'info' => ['border' => '#00a9c9', 'background' => '#f3fafc', 'text' => '#18314f'],
        'warning' => ['border' => '#f39a1f', 'background' => '#fff9ef', 'text' => '#6b4a14'],
        'critical' => ['border' => '#a84632', 'background' => '#fff6f3', 'text' => '#6d2d21'],
    ];
    $noticePalette = $noticeColors[$noticeType] ?? $noticeColors['info'];

    $logo = $logoUrl !== ''
        ? '<img src="' . $logoUrl . '" alt="Russell Bedford" width="210" '
            . 'style="display:block;width:210px;max-width:100%;height:auto;border:0;">'
        : '<span style="font-size:21px;font-weight:700;color:#ffffff;letter-spacing:.2px;">Russell Bedford</span>';

    $button = '';
    if ($actionUrl !== '') {
        $button = '<table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:24px 0 8px;">'
            . '<tr><td bgcolor="#f39a1f" style="border-radius:5px;">'
            . '<a href="' . $escape($actionUrl) . '" style="display:inline-block;padding:12px 22px;'
            . 'font-family:Arial,sans-serif;font-size:14px;font-weight:700;color:#ffffff;'
            . 'text-decoration:none;border-radius:5px;">' . $actionLabel . '</a>'
            . '</td></tr></table>';
    }

    $noticeHtml = '';
    if ($notice !== '') {
        $noticeHtml = '<div style="margin-top:24px;padding:13px 16px;border-left:5px solid '
            . $noticePalette['border'] . ';background:' . $noticePalette['background'] . ';color:'
            . $noticePalette['text'] . ';font-size:13px;line-height:1.55;">'
            . $escape($notice) . '</div>';
    }

    $year = date('Y');

    return '<!doctype html>'
        . '<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>' . $title . '</title></head>'
        . '<body style="margin:0;padding:0;background:#f3f5f8;font-family:Arial,Helvetica,sans-serif;color:#3d4756;">'
        . '<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">' . $preheader . '</div>'
        . '<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f3f5f8;">'
        . '<tr><td align="center" style="padding:28px 12px;">'
        . '<table role="presentation" width="620" cellspacing="0" cellpadding="0" border="0" '
        . 'style="width:100%;max-width:620px;background:#ffffff;border-collapse:collapse;border-radius:8px;overflow:hidden;'
        . 'box-shadow:0 5px 18px rgba(22,42,78,.10);">'
        . '<tr><td style="padding:24px 30px;background:#20294f;border-bottom:5px solid #00abc8;">' . $logo . '</td></tr>'
        . '<tr><td style="height:4px;background:#f39a1f;font-size:0;line-height:0;">&nbsp;</td></tr>'
        . '<tr><td style="padding:34px 34px 30px;">'
        . '<p style="margin:0 0 10px;font-size:14px;line-height:1.6;color:#667085;">' . $greeting . '</p>'
        . '<h1 style="margin:0 0 22px;font-size:25px;line-height:1.25;color:#20294f;font-weight:700;">' . $title . '</h1>'
        . '<div style="font-size:15px;line-height:1.7;color:#465266;">' . $content . '</div>'
        . $button
        . $noticeHtml
        . '</td></tr>'
        . '<tr><td style="padding:20px 30px;background:#f7f8fa;border-top:1px solid #e4e7ec;text-align:center;">'
        . '<p style="margin:0 0 6px;font-size:12px;line-height:1.5;color:#667085;">' . $productName . '</p>'
        . '<p style="margin:0;font-size:11px;line-height:1.5;color:#98a2b3;">© ' . $year
        . ' Russell Bedford Paraguay · Mensaje generado automáticamente</p>'
        . '</td></tr></table>'
        . '<p style="margin:16px 0 0;font-size:11px;line-height:1.5;color:#98a2b3;text-align:center;">'
        . 'Si el botón no funciona, copie y pegue el enlace del mensaje en su navegador.</p>'
        . '</td></tr></table></body></html>';
}
