<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

chdir(dirname(__DIR__, 2));
require_once 'includes/db.php';
require_once 'includes/usuarios_module.php';
require_once 'includes/security_module.php';

$options = getopt('', ['user-id:', 'enable', 'disable']);
$userId = filter_var($options['user-id'] ?? null, FILTER_VALIDATE_INT);
$enable = array_key_exists('enable', $options);
$disable = array_key_exists('disable', $options);

if (!$userId || $userId < 1 || $enable === $disable) {
    fwrite(STDERR, "Uso: php app/Commands/set_super_admin.php --user-id=ID --enable|--disable\n");
    exit(2);
}

try {
    $service = super_admin_service($pdo);
    $message = $enable
        ? $service->enable((int) $userId, null, 'cli')
        : $service->disable((int) $userId, null, 'cli');
    fwrite(STDOUT, $message.PHP_EOL);
} catch (Throwable $error) {
    fwrite(STDERR, $error->getMessage().PHP_EOL);
    exit(1);
}
