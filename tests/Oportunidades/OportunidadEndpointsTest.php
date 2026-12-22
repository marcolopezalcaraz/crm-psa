<?php

require __DIR__ . '/../../includes/rbac_config.php';
require_once __DIR__ . '/../../app/Http/RouteRegistry.php';
require_once __DIR__ . '/../../app/Oportunidades/OportunidadRoutes.php';

$paginas=['oportunidades-dashboard.php'=>'oportunidades.view','oportunidades-propuestas.php'=>'oportunidades.view','oportunidades-agregar.php'=>'oportunidades.create','oportunidades-editar.php'=>'oportunidades.edit','oportunidades-eliminar.php'=>'oportunidades.delete'];
foreach($paginas as $pagina=>$permiso){if(!in_array($permiso,getPagePermissions($pagina),true))throw new RuntimeException("{$pagina} no exige {$permiso}.");}

$archivos=['views/oportunidades/dashboard.php','views/oportunidades/propuestas.php','views/oportunidades/agregar.php','views/oportunidades/editar.php',
    'assets/js/oportunidades-dashboard.js','assets/js/oportunidades-propuestas.js','assets/js/oportunidades-agregar.js','assets/js/oportunidades-editar.js'];
foreach($archivos as $archivo){if(!is_file(__DIR__.'/../../'.$archivo))throw new RuntimeException("Falta {$archivo}.");}

foreach(['oportunidades','oportunidades/propuestas','oportunidades/nueva','oportunidades/editar'] as $entrypoint){
    $destino=RouteRegistry::resolve($entrypoint);
    if($destino===null||!is_file(__DIR__.'/../../'.$destino))throw new RuntimeException("{$entrypoint} perdió su destino interno.");
    $contenido=file_get_contents(__DIR__.'/../../'.$destino);
    if($contenido===false)throw new RuntimeException("No se pudo leer el destino de {$entrypoint}.");
}

$rutas = RouteRegistry::routes();
foreach (['oportunidades', 'oportunidades/nueva', 'oportunidades/editar', 'oportunidades/propuestas',
    'oportunidades/eliminar', 'oportunidades/convertir', 'oportunidades/documento',
    'oportunidades/documento/eliminar', 'oportunidades/documento/enviar',
    'oportunidades/documento/subir', 'oportunidades/propuestas/exportar',
    ] as $ruta) {
    if (!isset($rutas[$ruta])) throw new RuntimeException("Falta la ruta publica {$ruta}.");
}
if (RouteRegistry::resolve('oportunidades/propuestas/importar') !== null) {
    throw new RuntimeException('La importación histórica de propuestas no debe ser una ruta web.');
}

foreach (['oportunidades'=>'oportunidades-dashboard.php','oportunidades/nueva'=>'oportunidades-agregar.php','oportunidades/editar'=>'oportunidades-editar.php','oportunidades/propuestas'=>'oportunidades-propuestas.php','oportunidades/eliminar'=>'oportunidades-eliminar.php','oportunidades/convertir'=>'convertir_oportunidad.php'] as $ruta=>$action) {
    if (RouteRegistry::resolve($ruta) !== 'app/Http/Actions/'.$action) throw new RuntimeException("La ruta {$ruta} todavía no despacha directamente a app/.");
}

foreach (['assets/js/oportunidades-dashboard.js', 'assets/js/oportunidades-propuestas.js',
    'assets/js/oportunidades-editar.js'] as $archivoJs) {
    $contenido = file_get_contents(__DIR__ . '/../../' . $archivoJs);
    if (!str_contains($contenido, '/oportunidades/documento/enviar')) {
        throw new RuntimeException("{$archivoJs} no usa el endpoint publico de envio.");
    }
}
echo "OportunidadEndpoints: OK\n";
