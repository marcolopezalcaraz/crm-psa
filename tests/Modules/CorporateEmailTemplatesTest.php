<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
$errors = [];

require_once $root . '/resources/emails/layouts/corporate.php';

$templates = [
    'auth/acceso-temporal' => [
        'nombre' => 'Contacto Dos',
        'email' => 'Contacto Dos@example.com',
        'password_temporal' => 'Temporal-2026',
        'url_acceso' => 'https://app.example.com/acceso',
    ],
    'auth/restablecer-password' => [
        'nombre' => 'Contacto Dos',
        'url_restablecer' => 'https://app.example.com/restablecer?token=prueba',
    ],
    'contratos/nueva-tarea' => [
        'nombre' => 'Marco Lopez', 'titulo' => 'Revisión de inventario',
        'contrato' => '2026-CONT-045-AUD', 'cliente' => 'Cliente de prueba',
        'actividad' => 'Auditoría', 'responsable_contrato' => 'Contacto Dos',
        'estado' => 'Pendiente', 'fecha_limite' => '30/11/2026',
        'horas_estimadas' => '8,0 h', 'url' => 'https://app.example.com/mis-asignaciones',
    ],
    'contratos/cambio-estado' => [
        'nombre' => 'Marco Lopez', 'titulo' => 'Revisión de inventario',
        'contrato' => '2026-CONT-045-AUD', 'cliente' => 'Cliente de prueba',
        'tipo' => 'completada', 'estado_anterior' => 'En progreso',
        'estado_nuevo' => 'Completada', 'url' => 'https://app.example.com/mis-asignaciones',
    ],
    'contratos/horas-cargadas' => [
        'nombre' => 'Contacto Dos', 'usuario' => 'Marco Lopez',
        'titulo' => 'Revisión de inventario', 'contrato' => '2026-CONT-045-AUD',
        'cliente' => 'Cliente de prueba', 'fecha' => '14/11/2026',
        'horario' => '08:00 - 17:00', 'actividad_registro' => 'Revisión de inventario',
        'horas_normales' => '9 h 0 m', 'horas_extras' => '0 h 0 m',
        'url' => 'https://app.example.com/contratos/asignaciones/ver?id=1',
    ],
    'contratos/vencimiento-tarea' => [
        'nombre' => 'Marco Lopez', 'titulo_aviso' => 'Tarea contractual vence hoy',
        'tipo' => 'vence_hoy', 'tarea' => 'Revisión de inventario',
        'contrato' => '2026-CONT-045-AUD', 'cliente' => 'Cliente de prueba',
        'fecha_limite' => '14/11/2026', 'url' => 'https://app.example.com/mis-asignaciones',
    ],
    'contratos/renovacion' => [
        'total' => 1,
        'secciones' => [[
            'titulo' => 'Renovación en 30 días',
            'contratos' => [['numero' => '2026-CONT-045-AUD', 'cliente' => 'Cliente de prueba', 'responsable' => 'Contacto Dos']],
        ]],
    ],
    'oportunidades/notificacion' => [
        'nombre' => 'Contacto Dos', 'tipo' => 'por_vencer_7d',
        'titulo_aviso' => 'Propuesta por vencer en 7 días', 'numero_propuesta' => 'N.º 152',
        'titulo' => 'Auditoría externa', 'cliente' => 'Cliente de prueba',
        'etapa' => 'Propuesta', 'valor' => 'Gs. 25.000.000',
        'cierre_estimado' => '21/11/2026', 'url' => 'https://app.example.com/oportunidades-editar.php?id=1',
    ],
    'oportunidades/documento' => [
        'mensaje' => 'Se remite la propuesta solicitada.', 'oportunidad_id' => 45,
        'documento_id' => 12, 'documento_nombre' => 'Propuesta comercial.pdf', 'adjunto' => true,
    ],
    'actividades/recordatorio-diario' => [
        'nombre' => 'Marco Lopez', 'fecha' => '14/11/2026',
        'hora' => '17:00', 'url_registro' => 'https://app.example.com/registrar-actividad',
    ],
    'actividades/reporte-filtrado' => [
        'usuario' => 'Marco Lopez', 'fecha_desde' => '01/11/2026', 'fecha_hasta' => '14/11/2026',
        'total_normales' => '16h 0m', 'total_extras' => '2h 0m',
        'registros' => [[
            'fecha' => '14/11/2026', 'cliente' => 'Cliente de prueba', 'actividad' => 'Auditoría',
            'horario' => '08:00 - 17:00', 'horas_normales' => '9h 0m', 'horas_extras' => '0h 0m',
        ]],
    ],
    'reportes/usuarios-sin-actividad' => [
        'fecha' => '14/11/2026',
        'usuarios' => [['nombre' => 'Marco Lopez', 'email' => 'marco@example.com']],
    ],
    'reportes/usuario-sin-actividad-semanal' => [
        'nombre' => 'Marco Lopez', 'fecha_desde' => '09/11/2026', 'fecha_hasta' => '13/11/2026',
        'dias_sin_registro' => 2, 'url_registro' => 'https://app.example.com/registrar-actividad',
    ],
    'reportes/actividad-mensual' => [
        'nombre' => 'Marco Lopez', 'mes' => 'Noviembre 2026', 'horas_normales' => 120,
        'horas_extras' => 4, 'meta_mensual' => 160, 'porcentaje_cobertura' => 77.5,
        'top_actividades' => [['nombre' => 'Auditoría', 'cantidad' => 8]],
        'top_clientes' => [['nombre' => 'Cliente de prueba', 'cantidad' => 5]],
    ],
    'reportes/fin-semana' => [
        'sabado' => '14/11/2026', 'domingo' => '15/11/2026', 'total_horas' => 4.5,
        'actividades' => [[
            'fecha' => '14/11/2026', 'usuario' => 'Marco Lopez', 'cliente' => 'Cliente de prueba',
            'actividad' => 'Auditoría', 'horas' => '4,5 h',
        ]],
    ],
];

foreach ($templates as $template => $values) {
    $variables = $values;
    $path = $root . '/resources/emails/' . $template . '.php';
    if (!is_file($path)) {
        $errors[] = "Falta la plantilla {$template}.";
        continue;
    }

    $emailData = require $path;
    if (!is_array($emailData)) {
        $errors[] = "La plantilla {$template} no devuelve datos válidos.";
        continue;
    }

    $html = renderCorporateEmail($emailData);
    foreach (['Russell Bedford', '<!doctype html>', 'Plataforma de Gestión Comercial, Contractual y Operativa'] as $mark) {
        if (!str_contains($html, $mark)) {
            $errors[] = "La plantilla {$template} no contiene {$mark}.";
        }
    }
    if (preg_match('/[😀-🙏🌀-🫿]/u', $html)) {
        $errors[] = "La plantilla {$template} contiene emojis.";
    }
}

$emailService = file_get_contents($root . '/includes/email_service.php');
$accessHelper = file_get_contents($root . '/includes/usuarios_acceso_helper.php');
$passwordReset = file_get_contents($root . '/app/Auth/PasswordResetService.php');

foreach (['enviarEmailCorporativo', 'renderizarPlantillaCorporativa', "preg_match('#^[a-z0-9/_-]+$#"] as $mark) {
    if (!str_contains($emailService, $mark)) {
        $errors[] = "EmailService no contiene {$mark}.";
    }
}
if (!str_contains($accessHelper, "'auth/acceso-temporal'")) {
    $errors[] = 'El acceso temporal no usa su plantilla corporativa.';
}
if (!str_contains($passwordReset, "'auth/restablecer-password'")) {
    $errors[] = 'La recuperación de contraseña no usa su plantilla corporativa.';
}

$contractNotifications = file_get_contents($root . '/includes/contratos_asignaciones_notificaciones_helper.php');
$renewalNotifications = file_get_contents($root . '/includes/contratos_renovacion_helper.php');
$opportunityNotifications = file_get_contents($root . '/includes/oportunidades_notificaciones_helper.php');
$dueTaskCommand = file_get_contents($root . '/bin/notificar-vencimientos-contratos.php');
foreach ([
    [$contractNotifications, "'contratos/nueva-tarea'"],
    [$contractNotifications, "'contratos/cambio-estado'"],
    [$contractNotifications, "'contratos/horas-cargadas'"],
    [$renewalNotifications, "'contratos/renovacion'"],
    [$dueTaskCommand, "'contratos/vencimiento-tarea'"],
    [$opportunityNotifications, "'oportunidades/notificacion'"],
] as [$source, $mark]) {
    if (!str_contains($source, $mark)) {
        $errors[] = "El emisor no usa la plantilla corporativa {$mark}.";
    }
}
foreach ([$contractNotifications, $renewalNotifications, $opportunityNotifications] as $source) {
    if (str_contains($source, 'notificacion_html_detalle') || str_contains($source, 'renovacion_html_tabla')) {
        $errors[] = 'Permanece un constructor HTML antiguo en los emisores migrados.';
    }
}

$activitySenders = [
    [$root . '/app/Operations/enviar_actividades_email.php', "'actividades/reporte-filtrado'"],
    [$root . '/app/Commands/cron_recordatorio_actividades_tarde.php', "'actividades/recordatorio-diario'"],
    [$root . '/app/Commands/cron_usuarios_sin_actividad.php', "'reportes/usuarios-sin-actividad'"],
    [$root . '/app/Commands/cron_usuarios_sin_actividad_semanal.php', "'reportes/usuario-sin-actividad-semanal'"],
    [$root . '/app/Reportes/ReporteMensualCommand.php', "'reportes/actividad-mensual'"],
    [$root . '/app/Reportes/ReporteFinSemanaCommand.php', "'reportes/fin-semana'"],
    [$root . '/app/Oportunidades/OportunidadDocumentoEmailService.php', "'oportunidades/documento'"],
];
foreach ($activitySenders as [$path, $templateMark]) {
    $source = file_get_contents($path);
    if (!str_contains($source, 'enviarEmailCorporativo') || !str_contains($source, $templateMark)) {
        $errors[] = "El emisor {$path} no usa la plantilla corporativa {$templateMark}.";
    }
}
$manualActivitySource = file_get_contents($root . '/app/Operations/enviar_actividades_email.php');
$opportunityDocumentSource = file_get_contents($root . '/app/Oportunidades/OportunidadDocumentoEmailService.php');
foreach ([$manualActivitySource, $opportunityDocumentSource] as $source) {
    if (preg_match('/->enviarEmail\s*\(/', $source)) {
        $errors[] = 'Un envío manual todavía construye y envía HTML fuera de las plantillas corporativas.';
    }
}
$weekendSource = file_get_contents($root . '/app/Reportes/ReporteFinSemanaCommand.php');
if (preg_match('/(?<![A-Za-z])mail\s*\(/', $weekendSource)) {
    $errors[] = 'El reporte de fin de semana todavía usa mail() directamente.';
}

require_once $root . '/includes/email_service.php';
$reflection = new ReflectionClass(EmailService::class);
$service = $reflection->newInstanceWithoutConstructor();
$renderer = $reflection->getMethod('renderizarPlantillaCorporativa');
$rendered = $renderer->invoke($service, 'auth/restablecer-password', [
    'nombre' => 'Contacto Dos',
    'url_restablecer' => 'https://app.example.com/restablecer?token=prueba',
]);
if (!is_array($rendered) || !str_contains($rendered['html'] ?? '', 'Restablecer contraseña')) {
    $errors[] = 'EmailService no renderiza la plantilla corporativa solicitada.';
}
try {
    $renderer->invoke($service, '../includes/config', []);
    $errors[] = 'EmailService permitió una ruta de plantilla no válida.';
} catch (ReflectionException|InvalidArgumentException|RuntimeException $e) {
    // Comportamiento esperado.
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL);
    exit(1);
}

echo "CorporateEmailTemplates: OK\n";
