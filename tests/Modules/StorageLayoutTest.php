<?php

$root = dirname(__DIR__, 2);

foreach ([
    'app/Storage/StorageManager.php',
    'app/Commands/migrate_storage.php',
    'storage/private/.htaccess',
    'storage/private/.gitkeep',
    'storage/media/tutoriales/.gitkeep',
] as $file) {
    assert(is_file($root.'/'.$file), "Falta {$file}");
}

$activeFiles = [
    'app/Contratos/ContratoArchivoService.php',
    'app/Pages/contratos-eliminar.php',
    'app/Usuarios/PerfilUsuarioService.php',
    'app/Wiki/VideoCatalog.php',
    'includes/documentos_oportunidad_helper.php',
    'includes/usuarios_module.php',
];
$legacyRoots = ["'contratos_files", "'/documentos_oportunidades", "'auditoria_documentos", "storage/profile-images", "storage/tutoriales/videos"];
foreach ($activeFiles as $file) {
    $source = file_get_contents($root.'/'.$file);
    foreach ($legacyRoots as $legacyRoot) {
        assert(!str_contains($source, $legacyRoot), "{$file} todavía usa {$legacyRoot}");
    }
}

assert(str_contains(file_get_contents($root.'/app/Contratos/ContratoArchivoService.php'), 'storage/private/contratos'));
assert(str_contains(file_get_contents($root.'/includes/documentos_oportunidad_helper.php'), 'storage/private/oportunidades'));
assert(str_contains(file_get_contents($root.'/includes/usuarios_module.php'), 'storage/private/usuarios'));
assert(str_contains(file_get_contents($root.'/app/Wiki/VideoCatalog.php'), 'storage/media/tutoriales'));

echo "StorageLayoutTest OK\n";
