<?php

$root = dirname(__DIR__, 2);
require_once $root.'/app/Ui/AlertMessages.php';
require_once $root.'/app/Ui/HeadViewModel.php';

$messages = AlertMessages::fromVariables(['info' => ['month' => 8, 'year' => 2026]]);
assert($messages['info'] === '', 'Una variable interna $info no debe mostrarse como alerta');
$messages = AlertMessages::fromVariables(['mensaje_info' => 'Mensaje visible']);
assert($messages['info'] === 'Mensaje visible', 'mensaje_info debe mostrarse como alerta');

$head = new HeadViewModel(['page_title' => 'CRM <Prueba>', 'include_datatables' => true], ['REQUEST_URI' => '/?x=<script>']);
assert($head->dataTables === true);
assert($head->fullCalendar === false);
assert($head->escape($head->title) === 'CRM &lt;Prueba&gt;');
assert($head->escape($head->requestUri) === '/?x=&lt;script&gt;');

$smallComponents = [
    'sidebar-dynamic.php' => 5,
    'topbar-dynamic.php' => 15,
    'notifications-dropdown.php' => 12,
    'alerts.php' => 10,
    'modals.php' => 5,
    'contactos_formulario_scripts.php' => 5,
    'contactos_formulario.php' => 5,
];
foreach ($smallComponents as $component => $maxLines) {
    $path = $root.'/components/'.$component;
    assert(is_file($path), "Falta {$component}");
    assert(count(file($path)) <= $maxLines, "{$component} volvió a concentrar demasiada lógica");
}

foreach (['common.js', 'common-datatables.js', 'common-charts.js', 'common-simple.js', 'modals.js', 'alerts.js', 'contactos-formulario.js', 'notifications.js', 'scroll-to-top.js', 'sidebar-menu-dismiss.js', 'user-profile-modal.js'] as $asset) {
    assert(is_file($root.'/assets/js/'.$asset), "Falta el asset {$asset}");
}
foreach (['sidebar.css', 'login.css', 'footer.css', 'user-profile-modal.css'] as $asset) {
    assert(is_file($root.'/assets/css/'.$asset), "Falta el estilo {$asset}");
}

foreach (['admin-agente-dashboard.js', 'calendario-actividades.js', 'actividades-detallado-dashboard.js', 'actividades-usuario-historial.js'] as $asset) {
    assert(is_file($root.'/assets/js/'.$asset), "Falta el JavaScript de actividades {$asset}");
}

$dashboardDetallado = file_get_contents($root.'/views/actividades/admin_detallado_dashboard.php');
$historialUsuario = file_get_contents($root.'/views/actividades/usuario_historial.php');
$dashboardCrmActividades = file_get_contents($root.'/views/dashboards/admin_actividades.php');
assert(str_contains($dashboardCrmActividades, '<base href="/">'), 'El dashboard CRM de actividades no fija la base pública para sus recursos');
assert(str_contains($dashboardDetallado, 'actividades-detallado-dashboard.js'));
assert(str_contains($dashboardDetallado, 'type="application/json" class="actividades-metricas-config"'));
assert(str_contains($historialUsuario, 'actividades-usuario-historial.js'));
assert(str_contains($historialUsuario, 'id="usuario-historial-config"'));

assert(is_file($root.'/deploy/apache/crm-public.conf'), 'Falta la configuración Apache preparada para public/');
assert(is_file($root.'/docs/public-document-root.md'), 'Falta documentar el cambio futuro de DocumentRoot');

$sourceIterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root.'/views', FilesystemIterator::SKIP_DOTS)
);
foreach ($sourceIterator as $sourceFile) {
    if (!$sourceFile->isFile() || $sourceFile->getExtension() !== 'php') {
        continue;
    }
    $source = file_get_contents($sourceFile->getPathname());
    assert(!str_contains($source, 'components/footer.html'), $sourceFile->getPathname().' todavía usa footer.html');
    assert(!str_contains($source, 'components/scripts.html'), $sourceFile->getPathname().' todavía usa scripts.html');
}

echo "SharedComponentsTest OK\n";
