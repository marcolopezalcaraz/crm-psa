<?php

require_once __DIR__.'/../../app/Http/RouteRegistry.php';

$errores = [];
if (RouteRegistry::resolve('conversiones') !== 'app/Http/Actions/conversiones-dashboard.php') {
    $errores[] = 'El historial de conversiones no despacha directamente a su acción interna';
}
foreach (['conversiones/nueva', 'conversiones/editar', 'conversiones/eliminar', 'conversiones/guardar', 'conversiones/actualizar'] as $ruta) {
    if (RouteRegistry::resolve($ruta) !== null) {
        $errores[] = "La ruta de mutaci&oacute;n {$ruta} contin&uacute;a publicada";
    }
}

$vista = file_get_contents(__DIR__.'/../../views/conversiones/conversiones-dashboard.php');
if (str_contains($vista, 'ConversionRoutes::editar') || str_contains($vista, 'fa-edit')) {
    $errores[] = 'El historial todav&iacute;a muestra una acci&oacute;n para editar conversiones';
}

foreach (['conversiones-agregar.php', 'conversiones-editar.php', 'conversiones-eliminar.php', 'conversiones_actualizar.php'] as $entrada) {
    if (RouteRegistry::resolve($entrada)!==null) {
        $errores[] = "La entrada hist&oacute;rica {$entrada} continúa publicada";
    }
}
$soloLectura=file_get_contents(__DIR__.'/../../app/Http/Actions/conversiones_read_only.php');
if(!str_contains($soloLectura,"hasPermission('conversiones.view')")||!str_contains($soloLectura,'ConversionRoutes::dashboard'))$errores[]='La protección de solo lectura no valida permiso o no vuelve al historial';
if(RouteRegistry::resolve('conversiones_insertar.php')!==null)$errores[]='La inserción histórica continúa publicada';

$helper = file_get_contents(__DIR__.'/../../includes/oportunidades_conversion_helper.php');
if (!str_contains($helper, 'INSERT INTO conversiones_prospecto_cliente')) {
    $errores[] = 'Se perdi&oacute; el registro autom&aacute;tico de la conversi&oacute;n ganada';
}

if ($errores) {
    throw new RuntimeException(implode(PHP_EOL, $errores));
}

echo "ConversionHistorial: OK\n";
