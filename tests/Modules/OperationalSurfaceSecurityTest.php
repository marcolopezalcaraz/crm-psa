<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
require_once $root.'/app/Http/RouteRegistry.php';

$allowedWebOperations = [
    'app/Operations/descargar_documento_oportunidad.php',
    'app/Operations/eliminar_documento_oportunidad.php',
    'app/Operations/enviar_documento_oportunidad_email.php',
    'app/Operations/subir_documento_oportunidad.php',
    'app/Operations/exportar_propuestas_excel_rbpy.php',
    'app/Operations/exportar-tareas-contractuales.php',
    'app/Operations/enviar_actividades_email.php',
];

foreach (RouteRegistry::routes() as $route => $target) {
    if (str_starts_with($target, 'app/Operations/')) {
        assert(in_array($target, $allowedWebOperations, true), 'Operación no autorizada en superficie web: '.$route.' -> '.$target);
    }
}

foreach ([
    'oportunidades/propuestas/importar',
    'contratos/importar',
    'administracion/clientes/sincronizar-servicios',
    'administracion/simulador-migracion-pm',
] as $route) {
    assert(RouteRegistry::resolve($route) === null, 'Ruta operativa peligrosa publicada: '.$route);
}

foreach ([
    'app/Pages/test_smtp_connection.php',
    'app/Pages/ejecutar_cron_manual.php',
    'app/Pages/contratos-migracion-pm-simulador.php',
    'app/Operations/diagnostico_contactos_entidad.php',
    'app/Operations/diagnostico_crm_propuestas.php',
    'app/Operations/migrar_contactos_tipo_entidad.php',
] as $retiredWebTool) {
    assert(!is_file($root.'/'.$retiredWebTool), 'La herramienta web retirada reapareció: '.$retiredWebTool);
}

foreach ([
    'app/Operations/importar_propuestas_excel_rbpy.php',
    'app/Operations/sincronizar_cliente_servicios_desde_contratos.php',
    'app/Commands/test_smtp_connection.php',
] as $cliTool) {
    $contents = file_get_contents($root.'/'.$cliTool);
    assert(is_string($contents) && str_contains($contents, "PHP_SAPI !== 'cli'"), 'La herramienta no está limitada a CLI: '.$cliTool);
}

assert(!is_file($root.'/app/Operations/importar_contratos_excel.php'), 'El importador destructivo de contratos no debe volver a la aplicación activa');
assert(!is_file($root.'/includes/contratos_import_xlsx_helper.php'), 'El helper histórico de importación no debe volver a la aplicación activa');

$debugStatements = [];
$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/assets/js', FilesystemIterator::SKIP_DOTS));
foreach ($iterator as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'js') {
        continue;
    }
    $contents = file_get_contents($file->getPathname());
    if (is_string($contents) && preg_match('/console\.(?:log|debug|info|warn|error)\s*\(/', $contents)) {
        $debugStatements[] = substr($file->getPathname(), strlen($root) + 1);
    }
}
assert($debugStatements === [], 'Quedan salidas de depuración en JavaScript: '.implode(', ', $debugStatements));

echo "OperationalSurfaceSecurity: OK\n";
