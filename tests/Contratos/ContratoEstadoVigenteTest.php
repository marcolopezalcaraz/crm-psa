<?php
$root = dirname(__DIR__, 2);
$errores = [];

$config = file_get_contents($root . '/app/Contratos/ContratoConfig.php');
$helper = file_get_contents($root . '/includes/contratos_asignaciones_helper.php');
$consulta = file_get_contents($root . '/app/Contratos/ContratoConsultaRepository.php');
$estadistica = file_get_contents($root . '/app/Contratos/ContratoEstadisticaRepository.php');
$servicio = file_get_contents($root . '/app/Contratos/ContratoService.php');
$agregar = file_get_contents($root . '/views/contratos/agregar.php');
$editar = file_get_contents($root . '/views/contratos/editar.php');
$migracion = file_get_contents($root . '/sql/contratos_estado_vigente.sql');
$documentacion = file_get_contents($root . '/docs/MIGRACION-ESTADOS-CONTRATOS-VIGENTE.md');

if (!str_contains($config, "['borrador','vigente','finalizado','vencido','cancelado']")) {
    $errores[] = 'ContratoConfig no define el ciclo contractual simplificado.';
}
if (!str_contains($config, "VIGENTES=['vigente']") || !str_contains($helper, "CONTRATOS_VIGENTES_ESTADOS = ['vigente']")) {
    $errores[] = 'La política de vigencia no está limitada al estado vigente.';
}
foreach ([$consulta, $estadistica] as $repositorio) {
    if (!str_contains($repositorio, "'vigente'") || !str_contains($repositorio, "'finalizado'")) {
        $errores[] = 'Las métricas contractuales no usan vigente y finalizado.';
    }
}
if (!str_contains($servicio, "\$estado='planificada'")) {
    $errores[] = 'La ejecución principal no inicia como planificada.';
}
foreach ([$agregar, $editar] as $formulario) {
    if (!str_contains($formulario, 'value="vigente"') || !str_contains($formulario, 'value="finalizado"')) {
        $errores[] = 'Un formulario contractual no ofrece los estados nuevos.';
    }
    if (str_contains($formulario, 'value="activo"') || str_contains($formulario, 'value="en progreso"') || str_contains($formulario, 'value="renovado"')) {
        $errores[] = 'Un formulario contractual todavía ofrece estados retirados.';
    }
}
foreach (["SET estado = 'vigente'", "SET estado = 'finalizado'", "MODIFY COLUMN estado ENUM"] as $marca) {
    if (!str_contains($migracion, $marca)) $errores[] = 'La migración no contiene: ' . $marca;
}
foreach (['Precheck de solo lectura', 'Respaldo', 'Verificación posterior', 'Rollback'] as $seccion) {
    if (!str_contains($documentacion, $seccion)) $errores[] = 'La guía de producción no contiene: ' . $seccion;
}

if ($errores) {
    fwrite(STDERR, implode(PHP_EOL, $errores) . PHP_EOL);
    exit(1);
}

echo "ContratoEstadoVigente: OK\n";
