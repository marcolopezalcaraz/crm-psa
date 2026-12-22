<?php

$root = dirname(__DIR__, 2);
$repository = file_get_contents($root.'/app/Dashboards/AdminDashboardOperationalRepository.php');
$controller = file_get_contents($root.'/app/Dashboards/AdminDashboardController.php');
$view = file_get_contents($root.'/views/dashboards/admin.php');
$css = file_get_contents($root.'/assets/css/dashboard-admin.css');

assert($repository !== false && $controller !== false && $view !== false && $css !== false);

foreach (['contratos_ejecuciones', 'contratos_asignaciones', 'usuarios_costos_hora', 'cotizaciones'] as $table) {
    assert(str_contains($repository, $table), "El resumen no consulta {$table}");
}
foreach (['Resumen operativo de contratos', 'Situación económica contractual', 'Cotizador — mes actual'] as $label) {
    assert(str_contains($view, $label), "Falta el bloque {$label}");
}
foreach (['Ejecuciones en progreso', 'Tareas vencidas', 'Horas presupuestadas', 'Contratos excedidos'] as $metric) {
    assert(str_contains($view, $metric), "Falta la métrica {$metric}");
}
assert(str_contains($controller, 'AdminDashboardOperationalRepository'));
assert(!str_contains($controller, 'tipo_cambio_usd = 7000'), 'El dashboard no debe convertir monedas con un cambio fijo');
assert(str_contains($view, 'No se aplica un tipo de cambio general fijo.'));
assert(str_contains($view, 'dashboard-hero'));
assert(str_contains($view, 'Panel de Gestión Integral'));
assert(str_contains($view, 'Panorama comercial, contractual y operativo en un solo lugar.'));
assert(str_contains($css, '.dashboard-hero'));
assert(!str_contains($view, 'Ver planificación'), 'El resumen no debe mostrar el acceso redundante a planificación');
foreach (['verCliente(', 'verProspecto(', 'verContrato('] as $legacyAction) {
    assert(!str_contains($view, 'onclick="' . $legacyAction), "La vista todavía muestra la acción {$legacyAction}");
}
assert(str_contains($view, 'data-target="#dashboardOperationalModal"'));
assert(str_contains($view, 'dashboard-operational-data'));
assert(str_contains($repository, 'detalleEjecuciones'));
assert(str_contains($repository, 'detalleTareas'));
assert(str_contains($repository, 'ContratoRoutes::ejecucion((int) $fila[\'ejecucion_id\']'), 'Las tareas del resumen no incluyen su ejecución de destino');
assert(str_contains($repository, "['tarea_id' => (int) \$fila['id']]"), 'El destino no identifica la tarea que debe abrirse');
assert(str_contains($repository, "ContratoRoutes::detalle((int) \$excedido['contrato_id'])"), 'Los contratos excedidos no incluyen su destino de detalle');
assert(str_contains($repository, "\$excedido['accion'] = 'Ver contrato'"), 'El contrato excedido no identifica su acción');
assert(str_contains($repository, "'accion' => 'Ver ejecución'"), 'Las ejecuciones no identifican su acción');
assert(str_contains($repository, "'url' => ContratoRoutes::ejecucion((int) \$fila['id'])"), 'Las ejecuciones no incluyen su destino de detalle');
assert(is_file($root.'/assets/js/dashboard-admin-operational.js'));
$operationalJs = file_get_contents($root.'/assets/js/dashboard-admin-operational.js');
assert(str_contains($operationalJs, "item.url.indexOf('/') === 0"), 'El modal no valida el destino interno de la tarea');
assert(str_contains($operationalJs, 'item.accion'), 'El modal no adapta la acción al tipo de registro');
assert(str_contains($view, 'dashboard-admin-operational.js?v='), 'El recurso operativo no invalida caché');
assert(str_contains($css, '.dashboard-kpi-link'));

echo "AdminDashboardOperationalTest OK\n";
