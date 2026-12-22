<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$projectRoot = dirname(__DIR__, 2);
require_once $projectRoot.'/includes/db.php';

$steps = [
    'contactos' => static fn() => contactos_cliente_ensure_schema($pdo),
    'oportunidades' => static fn() => oportunidades_campos_propuesta_ensure_schema($pdo),
    'contratos_asignaciones' => static fn() => modulo_cargar_contratos_asignaciones($pdo),
    'proyectos' => static fn() => modulo_cargar_pm($pdo),
];

foreach ($steps as $name => $step) {
    $startedAt = microtime(true);
    $step();
    printf("OK %-24s %.3f s\n", $name, microtime(true) - $startedAt);
}

echo "Esquema verificado.\n";
