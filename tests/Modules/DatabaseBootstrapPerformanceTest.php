<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);
$dbBootstrap = file_get_contents($root.'/includes/db.php');
$schemaCommand = file_get_contents($root.'/app/Commands/ensure_schema.php');
$htaccess = file_get_contents($root.'/.htaccess');

assert(is_string($dbBootstrap));
assert(is_string($schemaCommand));
assert(is_string($htaccess));

foreach ([
    'contactos_cliente_ensure_schema(',
    'oportunidades_campos_propuesta_ensure_schema(',
    'modulo_cargar_contratos_asignaciones(',
    'modulo_cargar_pm(',
] as $expensiveBootstrapCall) {
    assert(
        !str_contains($dbBootstrap, $expensiveBootstrapCall),
        'La conexión web no debe ejecutar migraciones: '.$expensiveBootstrapCall
    );
    assert(
        str_contains($schemaCommand, $expensiveBootstrapCall),
        'El comando de despliegue debe conservar la verificación: '.$expensiveBootstrapCall
    );
}

assert(str_contains($schemaCommand, "PHP_SAPI !== 'cli'"));
assert(str_contains($htaccess, 'Cache-Control "public, max-age=86400"'));

foreach ([
    'assets/lib/datatables/js/jquery.dataTables.min.js',
    'assets/lib/datatables/js/dataTables.buttons.min.js',
    'assets/lib/datatables/i18n/es-ES.json',
    'assets/lib/jszip/jszip.min.js',
    'assets/lib/pdfmake/pdfmake.min.js',
    'assets/lib/pdfmake/vfs_fonts.js',
] as $localAsset) {
    assert(is_file($root.'/'.$localAsset) && filesize($root.'/'.$localAsset) > 0, 'Falta dependencia local: '.$localAsset);
}

$externalDataTables = [];
foreach (['app', 'assets/js', 'components', 'views'] as $sourceDirectory) {
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/'.$sourceDirectory, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (!$file->isFile() || !in_array($file->getExtension(), ['php', 'js', 'css'], true)) {
            continue;
        }
        $path = $file->getPathname();
        $contents = file_get_contents($path);
        if (is_string($contents)
            && (str_contains($contents, 'cdn.datatables.net')
                || str_contains($contents, 'cdnjs.cloudflare.com/ajax/libs/jszip')
                || str_contains($contents, 'cdnjs.cloudflare.com/ajax/libs/pdfmake'))) {
            $externalDataTables[] = substr($path, strlen($root) + 1);
        }
    }
}
assert($externalDataTables === [], 'Quedan dependencias DataTables externas: '.implode(', ', $externalDataTables));

echo "DatabaseBootstrapPerformance: OK\n";
