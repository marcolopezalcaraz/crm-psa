<?php
$root = dirname(__DIR__, 2);
$errores = [];

$vista = file_get_contents($root . '/views/contratos/asignacion_crear.php');
$action = file_get_contents($root . '/app/Http/Actions/contratos-asignacion-crear.php');
$service = file_get_contents($root . '/app/Contratos/ContratoAsignacionService.php');
$repo = file_get_contents($root . '/app/Contratos/ContratoAsignacionRepository.php');
$js = file_get_contents($root . '/assets/js/contratos-tarea-form.js');
$migration = file_get_contents($root . '/sql/contratos_tareas_idempotencia.sql');

foreach (['name="idempotency_key"', 'id="crearTareaContractual"'] as $marca) {
    if (!str_contains($vista, $marca)) $errores[] = 'El formulario no contiene: ' . $marca;
}
foreach (['bin2hex(random_bytes(32))', 'ultimaCreacionFueNueva()', 'contratos_asignaciones_notificar_usuario_nueva'] as $marca) {
    if (!str_contains($action, $marca)) $errores[] = 'La acción no protege el doble envío con: ' . $marca;
}
foreach (['ultimaCreacionFueNueva', "getCode() === '23000'", 'idPorIdempotencyKey', "'idempotency_key'"] as $marca) {
    if (!str_contains($service, $marca)) $errores[] = 'El servicio no resuelve idempotencia con: ' . $marca;
}
foreach (['idempotency_key', 'idPorIdempotencyKey'] as $marca) {
    if (!str_contains($repo, $marca)) $errores[] = 'El repositorio no persiste: ' . $marca;
}
foreach (["formulario.dataset.enviando === '1'", 'boton.disabled = true', 'Creando tarea…'] as $marca) {
    if (!str_contains($js, $marca)) $errores[] = 'El frontend no bloquea el doble envío con: ' . $marca;
}
foreach (['idempotency_key CHAR(64)', 'uq_contratos_asignaciones_idempotency', 'UNIQUE KEY'] as $marca) {
    if (!str_contains($migration, $marca)) $errores[] = 'La migración no garantiza unicidad con: ' . $marca;
}

if ($errores) {
    fwrite(STDERR, implode(PHP_EOL, $errores) . PHP_EOL);
    exit(1);
}

echo "ContratoTareaIdempotencia: OK\n";
