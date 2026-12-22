<?php
declare(strict_types=1);

$root = dirname(__DIR__, 2);
$errors = [];
$action = file_get_contents($root . '/app/Http/Actions/contratos-asignacion-ver.php');
$view = file_get_contents($root . '/views/contratos/asignacion_ver.php');

if (!str_contains($action, '$puede_gestionar_contrato = contratos_asignaciones_puede_gestionar_contrato(')) {
    $errors[] = 'El detalle no calcula el acceso real a la ejecución.';
}
if (!str_contains($view, "!empty(\$puede_ver_ejecucion)")) {
    $errors[] = 'El enlace a la ejecución no está condicionado por acceso contractual.';
}
if (!str_contains($view, 'ContratoRoutes::misAsignaciones()')
    || !str_contains($view, 'Volver a mis asignaciones')) {
    $errors[] = 'El usuario sin acceso a la ejecución no puede volver a sus asignaciones.';
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors) . PHP_EOL);
    exit(1);
}

echo "Navegación de asignación por acceso: OK\n";
