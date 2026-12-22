<?php

$root = dirname(__DIR__, 2);
require_once $root.'/app/Http/RouteRegistry.php';

assert(!method_exists(RouteRegistry::class, 'legacyRedirects'), 'RouteRegistry no debe exponer redirecciones históricas.');
assert(!method_exists(RouteRegistry::class, 'legacyTargets'), 'RouteRegistry no debe exponer destinos históricos.');
assert(!method_exists(RouteRegistry::class, 'legacyEntries'), 'RouteRegistry no debe exponer entradas históricas.');

assert((glob($root.'/*.php') ?: []) === [], 'La raíz volvió a contener archivos PHP');

foreach (RouteRegistry::routes() as $route => $entry) {
    assert(is_string($route), 'La ruta limpia debe ser una cadena');
    assert(!str_ends_with($route, '.php'), "La ruta {$route} todavía expone una URL PHP");
    assert(str_starts_with($entry, 'app/'), "La ruta {$route} no apunta a app/");
    assert(is_file($root.'/'.$entry), "La entrada {$entry} no existe");
}

assert(RouteRegistry::resolve('../../includes/config.php') === null, 'El enrutador no debe aceptar rutas arbitrarias');
assert(RouteRegistry::resolve('index.php') === null, 'El front controller no debe aceptar URLs PHP históricas');
assert(RouteRegistry::resolve('cron_notificaciones.php') === null, 'Los cron no deben ser rutas web públicas');
assert(RouteRegistry::resolve('migrar_contratos_csv.php') === null, 'Las migraciones no deben ser rutas web públicas');
assert(RouteRegistry::resolve('diagnostico_crm_propuestas.php') === null, 'Los diagnósticos no deben ser rutas web públicas');

foreach ([
    'oportunidades/conversion/resumen' => 'app/Http/Endpoints/get_conversion_oportunidad_resumen.php',
    'prospectos/servicios' => 'app/Http/Endpoints/get_servicios_prospecto.php',
    'contratos/numero/preview' => 'app/Http/Actions/preview_numero_contrato.php',
    'actividades/registro/detalle' => 'app/Http/Endpoints/get_actividad_detalle.php',
    'actividades/catalogo/buscar' => 'app/Http/Endpoints/get_actividades.php',
    'actividades/calendario/datos' => 'app/Http/Endpoints/get_actividades_calendario.php',
] as $route => $target) {
    assert(RouteRegistry::resolve($route) === $target, "Falta la ruta limpia {$route}");
}

foreach ([
    'oportunidades/propuestas/importar',
    'contratos/importar',
    'administracion/clientes/sincronizar-servicios',
    'administracion/simulador-migracion-pm',
] as $maintenanceRoute) {
    assert(RouteRegistry::resolve($maintenanceRoute) === null, 'La operación no debe ser pública: '.$maintenanceRoute);
}

$publicIndex = file_get_contents($root.'/public/index.php');
assert(str_contains($publicIndex, 'require $target'), 'El front controller debe despachar las rutas limpias internamente');
assert(str_contains($publicIndex, "define('CRM_ROUTE'"), 'El front controller debe publicar la ruta limpia actual');
assert(!str_contains($publicIndex, 'PHP_SELF'), 'El front controller todavía emula PHP_SELF');
assert(!str_contains($publicIndex, 'legacy'), 'El front controller todavía contiene compatibilidad histórica');

$runtimeSources = [];
foreach ([$root.'/assets/js', $root.'/views'] as $directory) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (in_array($file->getExtension(), ['js', 'php'], true)) {
            $runtimeSources[] = $file->getPathname();
        }
    }
}
foreach ($runtimeSources as $source) {
    $contents = file_get_contents($source);
    assert(!preg_match('/(?:href|action)\s*=\s*["\'][^"\']*\.php(?:[?"\'])/i', $contents), basename($source).' todavía enlaza una URL PHP');
}

$htaccess = file_get_contents($root.'/.htaccess');
assert($htaccess !== false, 'No se pudo leer .htaccess');
foreach (['app', 'includes', 'views', 'components', 'tests', 'tools'] as $directory) {
    assert(str_contains($htaccess, $directory), "Falta proteger {$directory}");
}

echo "PublicEntriesTest OK\n";
