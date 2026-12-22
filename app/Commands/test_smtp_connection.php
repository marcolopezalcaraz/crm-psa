<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__, 2).'/includes/config.php';
require_once dirname(__DIR__, 2).'/includes/email_service.php';

if (!in_array('--run', $argv ?? [], true)) {
    fwrite(STDERR, "Uso: php app/Commands/test_smtp_connection.php --run\n");
    exit(1);
}

$service = new EmailService();
if (!$service->probarConexion()) {
    fwrite(STDERR, "No se pudo establecer la conexión SMTP. Revise la configuración y los logs del servidor.\n");
    exit(1);
}

echo "Conexión SMTP verificada.\n";
