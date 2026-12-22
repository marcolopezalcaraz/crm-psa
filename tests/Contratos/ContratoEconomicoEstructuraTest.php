<?php

$root = dirname(__DIR__, 2);
$errores = [];

$archivos = [
    'sql/control_economico_contratos.sql',
    'app/Contratos/ContratoEconomicoRoutes.php',
    'app/Contratos/ContratoEconomicoRepository.php',
    'app/Contratos/ContratoEconomicoService.php',
    'app/Pages/control-economico-contratos.php',
    'app/Pages/contrato-control-economico.php',
    'views/contratos/control-economico-admin.php',
    'views/contratos/control-economico-contrato.php',
    'app/Http/Actions/contratos-asignacion-ver.php',
    'views/contratos/asignacion_ver.php',
];
foreach ($archivos as $archivo) {
    if (!is_file($root . '/' . $archivo)) {
        $errores[] = "Falta {$archivo}";
    }
}

$sql = file_get_contents($root . '/sql/control_economico_contratos.sql');
foreach (['cargos_profesionales', 'cargos_tarifas_hora', 'usuarios_costos_hora', 'contrato_horas_cargo', 'contrato_equipo_cargos', 'cargo_id'] as $estructura) {
    if (!str_contains($sql, $estructura)) {
        $errores[] = "La migración no contiene {$estructura}";
    }
}

$rutas = file_get_contents($root . '/app/Http/RouteRegistry.php');
foreach (['administracion/control-economico', 'contratos/control-economico'] as $ruta) {
    if (!str_contains($rutas, "'{$ruta}'")) {
        $errores[] = "Falta la ruta limpia {$ruta}";
    }
}

$registro = file_get_contents($root . '/app/Contratos/ContratoRegistroService.php');
if (!str_contains($registro, 'cargoUsuarioContrato') || !str_contains($registro, 'cargo_id')) {
    $errores[] = 'Las actividades contractuales nuevas no conservan el cargo histórico.';
}

$economiaService = file_get_contents($root . '/app/Contratos/ContratoEconomicoService.php');
$economiaRepo = file_get_contents($root . '/app/Contratos/ContratoEconomicoRepository.php');
$economiaContratoView = file_get_contents($root . '/views/contratos/control-economico-contrato.php');
$contrato = file_get_contents($root . '/app/Pages/contrato-control-economico.php');
if (!str_contains($economiaService, 'normalizarTarifasCargo')
    || !str_contains($economiaService, 'normalizarCostosUsuario')
    || str_contains($economiaService, 'InicioIgualOPosterior')) {
    $errores[] = 'Las vigencias económicas no admiten o no normalizan correctamente fechas retroactivas.';
}
if (!str_contains($economiaService, '$actualizarHorasContrato = $totalHoras > 0')
    || !str_contains($economiaService, 'if ($actualizarHorasContrato)')) {
    $errores[] = 'Guardar la rentabilidad puede reemplazar accidentalmente por cero las horas presupuestadas del contrato.';
}
if (!str_contains($economiaRepo, 'u.cargo_profesional_id')
    || !str_contains($economiaRepo, 'cargo_profesional_nombre')
    || !str_contains($contrato, '$cargo_sugerido_por_usuario')
    || !str_contains($contrato, '!isset($cargo_guardado_por_usuario[$usuario_id_equipo])')
    || !str_contains($economiaContratoView, 'Preseleccionado desde el cargo profesional')) {
    $errores[] = 'El cargo contractual no se preselecciona de forma segura desde el cargo profesional.';
}
if (!str_contains($economiaContratoView, 'alertaDistribucionHoras')
    || !str_contains($economiaContratoView, 'data-horas-contrato')
    || !str_contains($economiaContratoView, 'Revisá la distribución')) {
    $errores[] = 'La configuración económica no advierte diferencias entre las horas del contrato y su distribución por cargo.';
}

$admin = file_get_contents($root . '/app/Pages/control-economico-contratos.php');
if (!str_contains($admin, 'isAdmin()') || !str_contains($contrato, 'isAdmin()')
    || str_contains($admin, 'isSuperAdmin()') || str_contains($contrato, 'isSuperAdmin()')) {
    $errores[] = 'Las pantallas financieras no están restringidas al rol administrador.';
}

$asignacionAction = file_get_contents($root . '/app/Http/Actions/contratos-asignacion-ver.php');
$asignacionView = file_get_contents($root . '/views/contratos/asignacion_ver.php');
if (!str_contains($asignacionAction, '$auth->isAdmin()')
    || !str_contains($asignacionAction, 'resumenContrato($contrato_id, true)')) {
    $errores[] = 'El dashboard de asignaciones no protege o no carga el resumen económico.';
}
if (!str_contains($asignacionView, 'Resumen económico confidencial')
    || !str_contains($asignacionView, 'Costo por usuario')
    || !str_contains($asignacionView, 'modalConfigurarRentabilidad')
    || !str_contains($asignacionView, "['modal' => 1]")
    || !str_contains($asignacionView, 'btnGuardarRentabilidad')
    || !str_contains($asignacionView, 'formulario.requestSubmit()')
    || !str_contains($asignacionView, 'if (enviando) return')) {
    $errores[] = 'El dashboard de asignaciones no muestra el panel económico esperado.';
}

if ($errores) {
    fwrite(STDERR, implode(PHP_EOL, $errores) . PHP_EOL);
    exit(1);
}

echo "ContratoEconomicoEstructura: OK\n";
