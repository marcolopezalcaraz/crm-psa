<?php
/**
 * Recordatorio al responsable: propuestas/oportunidades por vencer.
 * - 7 días antes de fecha_cierre_estimada
 * - El día de fecha_cierre_estimada
 *
 * Cron sugerido (diario 8:00):
 * 0 8 * * * /usr/bin/php /ruta/al/proyecto/cron_oportunidades_propuestas_vencimiento.php
 */
chdir(dirname(__DIR__, 2));

date_default_timezone_set('America/Asuncion');

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/config.php';
require_once dirname(__DIR__, 2) . '/includes/oportunidades_campos_propuesta_helper.php';
require_once dirname(__DIR__, 2) . '/includes/oportunidades_notificaciones_helper.php';

if (file_exists(dirname(__DIR__, 2) . '/includes/email_service.php')) {
    require_once dirname(__DIR__, 2) . '/includes/email_service.php';
}

$log_file = dirname(__DIR__, 2) . '/logs/cron_oportunidades_propuestas_' . date('Y-m-d') . '.log';
$log_dir = dirname($log_file);
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

function logOportunidadesPropuestasCron(string $mensaje): void
{
    global $log_file;
    file_put_contents($log_file, '[' . date('Y-m-d H:i:s') . "] $mensaje\n", FILE_APPEND | LOCK_EX);
}

logOportunidadesPropuestasCron('=== Inicio cron propuestas por vencer ===');

try {
    $res = oportunidades_propuestas_procesar_avisos_vencimiento($pdo);

    logOportunidadesPropuestasCron('Avisos 7 días: ' . $res['por_vencer_7d']);
    logOportunidadesPropuestasCron('Avisos hoy: ' . $res['por_vencer_hoy']);
    logOportunidadesPropuestasCron('Emails enviados: ' . $res['emails_enviados']);
    logOportunidadesPropuestasCron('Emails con error: ' . $res['emails_error']);

    if (!empty($res['errores'])) {
        foreach ($res['errores'] as $err) {
            logOportunidadesPropuestasCron('ERROR: ' . $err);
        }
    }

    if ($res['emails_error'] > 0 && $res['emails_enviados'] === 0 && ($res['por_vencer_7d'] + $res['por_vencer_hoy']) > 0) {
        exit(1);
    }
} catch (Throwable $e) {
    logOportunidadesPropuestasCron('ERROR: ' . $e->getMessage());
    exit(1);
}

logOportunidadesPropuestasCron('=== Fin cron propuestas por vencer ===');
