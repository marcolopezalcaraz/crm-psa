<?php
/**
 * Recordatorio de renovación de contratos.
 * - 30 días antes de fecha_renovacion
 * - El día de fecha_renovacion
 * Solo si renovacion_automatica = 1.
 * Correo a contacto2@example.invalid
 *
 * Cron sugerido (diario 8:00):
 * 0 8 * * * /usr/bin/php /ruta/al/proyecto/cron_contratos_renovacion.php
 */
chdir(dirname(__DIR__, 2));

date_default_timezone_set('America/Asuncion');

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 2) . '/includes/contratos_renovacion_helper.php';

if (file_exists(dirname(__DIR__, 2) . '/includes/email_service.php')) {
    require_once dirname(__DIR__, 2) . '/includes/email_service.php';
}

$log_file = dirname(__DIR__, 2) . '/logs/cron_contratos_renovacion_' . date('Y-m-d') . '.log';
$log_dir = dirname($log_file);
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

function logContratosRenovacion(string $mensaje): void {
    global $log_file;
    file_put_contents($log_file, '[' . date('Y-m-d H:i:s') . "] $mensaje\n", FILE_APPEND | LOCK_EX);
}

logContratosRenovacion('=== Inicio cron renovación contratos ===');

try {
    $res = contratos_renovacion_procesar_diario($pdo);

    logContratosRenovacion('Avisos 30 días: ' . $res['en_30_dias']);
    logContratosRenovacion('Avisos hoy: ' . $res['hoy']);

    if ($res['en_30_dias'] === 0 && $res['hoy'] === 0) {
        logContratosRenovacion('Sin contratos pendientes de aviso.');
    } elseif ($res['email_enviado']) {
        logContratosRenovacion('Correo enviado a ' . CONTRATOS_RENOVACION_EMAIL_EQUIPO);
    } else {
        logContratosRenovacion('ERROR correo: ' . ($res['email_error'] ?? 'desconocido'));
        exit(1);
    }
} catch (Exception $e) {
    logContratosRenovacion('ERROR: ' . $e->getMessage());
    exit(1);
}

logContratosRenovacion('=== Fin cron renovación contratos ===');
