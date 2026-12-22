<?php

$root = dirname(__DIR__, 2);
$required = [
    'app/Sasyf/SasyfConnection.php',
    'app/Sasyf/SasyfClientDashboard.php',
    'app/Sasyf/SasyfReadRepository.php',
    'app/Sasyf/SasyfRoutes.php',
    'app/Pages/sasyf-consulta.php',
    'includes/sasyf_module.php',
    'views/sasyf/index.php',
    'assets/css/sasyf.css',
    'assets/js/sasyf-dashboard.js',
    'assets/js/sidebar-integrations.js',
];
foreach ($required as $file) {
    assert(is_file($root . '/' . $file), "Falta {$file}");
}

require_once $root . '/app/Http/RouteRegistry.php';
assert(RouteRegistry::resolve('integraciones/sasyf') === 'app/Pages/sasyf-consulta.php');
assert(RouteRegistry::resolve('sasyf-consulta.php') === null);

$repository = file_get_contents($root . '/app/Sasyf/SasyfReadRepository.php');
$page = file_get_contents($root . '/app/Pages/sasyf-consulta.php');
$view = file_get_contents($root . '/views/sasyf/index.php');
$sidebar = file_get_contents($root . '/views/navigation/sidebar/sidebar.php');
$config = file_get_contents($root . '/includes/config.php');
$head = file_get_contents($root . '/components/head.php');
$sidebarCss = file_get_contents($root . '/assets/css/sidebar.css');

assert(str_contains($page, '$auth->isAdmin()'), 'SASYF debe estar restringido a administradores');
assert(str_contains($page, '!SASYF_ENABLED'), 'SASYF debe bloquear el acceso directo cuando está deshabilitado');
assert(!str_contains($page, "REQUEST_METHOD'] === 'POST'"), 'La primera etapa de SASYF no debe procesar POST');
assert(str_contains($view, 'Solo lectura'));
assert(str_contains($view, 'Funcionalidad en evaluación'));
assert(str_contains($view, 'Base:'));
assert(str_contains($view, 'SQL Anywhere'));
assert(str_contains($view, 'Verificado:'));
assert(str_contains($view, 'Resumen financiero del cliente'));
assert(str_contains($view, 'Calendario financiero'));
assert(str_contains($view, 'Estado de cuotas'));
assert(str_contains($view, 'Evolución de facturación'));
assert(str_contains($view, 'Vencimiento superado') && str_contains($view, 'no reemplaza el estado contable'));
assert(str_contains($view, 'sasyfDashboardData') && str_contains($view, 'assets/js/sasyf-dashboard.js'));
assert(!str_contains($view, 'Este módulo consulta SASYF mediante ODBC.'));
assert(str_contains($view, 'method="get"'));
assert(!str_contains($view, 'method="post"'));
assert(str_contains($repository, "preg_match('/^SELECT\\b/i'"), 'El repositorio debe bloquear sentencias que no sean SELECT');
assert(str_contains($repository, 'cuotasCliente') && str_contains($repository, 'ventasCliente'), 'El panel debe consultar el detalle financiero del cliente');
foreach (['INSERT INTO ', 'UPDATE YML.', 'DELETE FROM ', 'CALL YML.'] as $writeSql) {
    assert(!str_contains(strtoupper($repository), $writeSql), "El repositorio contiene escritura: {$writeSql}");
}
assert(str_contains($config, "app_env_bool('SASYF_ENABLED', false)"));
assert(str_contains($config, "app_env_bool('SASYF_EVALUATION_MODE', true)"));
assert(strpos($sidebar, '<span>Tutoriales</span>') < strpos($sidebar, '<span>SASYF'), 'SASYF debe aparecer debajo de Tutoriales');
assert(str_contains($sidebar, "defined('SASYF_ENABLED') && SASYF_ENABLED"), 'El menú SASYF debe ocultarse cuando la función está deshabilitada');
assert(str_contains($sidebar, 'En evaluación'), 'El menú debe identificar la funcionalidad en evaluación');
assert(str_contains($sidebar, 'sidebar-group-integraciones') && str_contains($sidebar, '>Integraciones<'), 'SASYF debe estar agrupado bajo Integraciones');
assert(str_contains($sidebar, 'sidebar-section-starsoft') && str_contains($sidebar, 'Starsoft') && str_contains($sidebar, 'A pedido'), 'Integraciones debe mostrar Starsoft como opción a pedido');
assert(str_contains($sidebar, 'sidebar-section-automatizacion') && str_contains($sidebar, 'Automatización'), 'Integraciones debe mostrar Automatización como capacidad a pedido');
assert(str_contains($sidebar, 'sidebar-section-marketing') && str_contains($sidebar, 'data-integration="marketing"') && str_contains($sidebar, 'Marketing'), 'Integraciones debe mostrar Marketing como módulo a pedido');
assert(strpos($sidebar, 'sidebar-section-starsoft') < strpos($sidebar, 'sidebar-section-marketing') && strpos($sidebar, 'sidebar-section-marketing') < strpos($sidebar, 'sidebar-section-automatizacion'), 'Marketing debe aparecer inmediatamente después de Starsoft');
assert(str_contains($sidebarCss, '.sidebar-role-admin > .sidebar-section-starsoft { order: 95; }') && str_contains($sidebarCss, '.sidebar-role-admin > .sidebar-section-marketing { order: 96; }') && str_contains($sidebarCss, '.sidebar-role-admin > .sidebar-section-automatizacion { order: 97; }'), 'El orden visual debe mantener Marketing debajo de Starsoft');
assert(str_contains($sidebar, 'sidebar-section-slack') && str_contains($sidebar, 'Slack'), 'Integraciones debe mostrar Slack como integración a pedido');
assert(str_contains($sidebar, 'aria-controls="integrationInfoModal"') && str_contains($sidebar, 'data-integration="starsoft"'), 'Las integraciones a pedido deben identificar su modal informativo');
$integrationJs = file_get_contents($root . '/assets/js/sidebar-integrations.js');
assert(str_contains($head, 'assets/js/sidebar-integrations.js') && str_contains($head, 'defer'), 'El modal de integraciones debe funcionar también en el dashboard principal');
assert(str_contains($integrationJs, "document.body.appendChild(modal)"), 'El modal debe montarse fuera del contenedor del sidebar');
assert(str_contains($integrationJs, 'modal.hidden = false') && str_contains($integrationJs, 'modal.hidden = true'), 'La apertura y el cierre deben ser independientes de Bootstrap');
assert(str_contains($sidebar, 'data-integration-modal-close'), 'El modal debe exponer controles de cierre propios');
assert(str_contains($sidebar, 'id="integrationInfoTitleText"') && str_contains($integrationJs, "getElementById('integrationInfoTitleText')"), 'Actualizar el título no debe eliminar el icono requerido por reaperturas posteriores');
foreach (['Dashboards interactivos', 'Circuitos de aprobación', 'Segmentación dinámica', 'pruebas A/B', 'Calificación de prospectos', 'retorno de inversión', 'Resúmenes diarios o semanales'] as $propuesta) {
    assert(str_contains($integrationJs, $propuesta), "Falta la propuesta comercial {$propuesta}");
}
assert(str_contains($sidebar, "\$user_role === 'admin'"), 'La entrada SASYF debe permanecer dentro del bloque administrativo');

echo "SasyfReadOnlyModuleTest OK\n";
