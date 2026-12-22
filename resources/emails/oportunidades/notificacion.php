<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/components/detail-table.php';

$nombre = (string) ($variables['nombre'] ?? 'Responsable');
$tituloAviso = (string) ($variables['titulo_aviso'] ?? 'Actualización de oportunidad');
$tipo = (string) ($variables['tipo'] ?? '');
$esVencimiento = in_array($tipo, ['por_vencer_7d', 'por_vencer_hoy'], true);

return [
    'preheader' => $tituloAviso,
    'title' => $tituloAviso,
    'greeting' => 'Hola ' . $nombre . ',',
    'content' => '<p style="margin:0;">Se registró la siguiente novedad en una oportunidad bajo su responsabilidad.</p>'
        . renderCorporateEmailDetailTable([
            'Propuesta' => $variables['numero_propuesta'] ?? '',
            'Oportunidad' => $variables['titulo'] ?? '',
            'Cliente o prospecto' => $variables['cliente'] ?? '',
            'Etapa' => $variables['etapa'] ?? '',
            'Etapa anterior' => $variables['etapa_anterior'] ?? '',
            'Valor' => $variables['valor'] ?? '',
            'Cierre estimado' => $variables['cierre_estimado'] ?? '',
        ]),
    'action_url' => $variables['url'] ?? '',
    'action_label' => 'Ver oportunidad',
    'notice' => $esVencimiento ? 'Revise la propuesta y registre el seguimiento correspondiente.' : '',
    'notice_type' => $esVencimiento ? 'warning' : 'info',
    'text' => $tituloAviso . "\nOportunidad: " . ($variables['titulo'] ?? '') . "\nCliente: "
        . ($variables['cliente'] ?? '') . "\nEtapa: " . ($variables['etapa'] ?? '')
        . "\nVer: " . ($variables['url'] ?? ''),
];
