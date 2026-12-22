<?php
$root=dirname(__DIR__,2);
$errores=[];
require_once $root.'/app/Http/RouteRegistry.php';
require_once $root.'/app/Clientes/ClienteRoutes.php';
$leer=function(string $f)use($root):string{
    $destino=RouteRegistry::resolve($f)??$f;
    $codigo=file_get_contents($root.'/'.$destino);
    if($codigo===false)return '';
    if(preg_match("~app/Http/Actions/([A-Za-z0-9_-]+\\.php)~",$codigo,$m)){
        $accion=file_get_contents($root.'/app/Http/Actions/'.$m[1]);
        return $accion===false?'':$accion;
    }
    return $codigo;
};
foreach(['clientes','clientes/nuevo','clientes/editar','reportes/clientes','clientes/reporte/detalle'] as $archivo){
    $codigo=$leer($archivo);
    if(preg_match('/(?:->query|->prepare)\s*\(/i',$codigo))$errores[]="Acceso directo a base de datos en endpoint publico: {$archivo}";
}
if (RouteRegistry::resolve('administracion/clientes/sincronizar-servicios') !== null) {
    $errores[] = 'La sincronización de mantenimiento no debe ser una ruta web.';
}
if(strpos($leer('administracion/clientes'),'views/catalogos/clientes.php')===false)$errores[]='El catalogo rapido no delega su vista actual';
if(strpos($leer('reportes/clientes'),'views/reportes/clientes.php')===false||strpos($leer('views/reportes/clientes.php'),'assets/js/clientes-reporte.js')===false)$errores[]='El reporte no delega su vista o no carga su JavaScript externo';
$dashboard=$leer('views/clientes/dashboard.php');
if(strpos($dashboard,'Archivar cliente')===false||strpos($dashboard,'Reactivar cliente')===false)$errores[]='El catalogo de clientes no permite archivar y reactivar';
if(strpos($dashboard,'fa-trash')!==false)$errores[]='El catalogo todavia expone eliminacion destructiva de clientes';
$accion=$leer('clientes/estado');
if(strpos($accion,'cambiarEstado')===false||strpos($accion,'->eliminar(')!==false)$errores[]='La accion publica todavia elimina clientes definitivamente';
$rutas=RouteRegistry::routes();
$destinos=[
    'clientes'=>'app/Http/Actions/clientes-dashboard.php',
    'clientes/nuevo'=>'app/Http/Actions/clientes_agregar-dashboard.php',
    'clientes/editar'=>'app/Http/Actions/clientes_editar-dashboard.php',
    'clientes/guardar'=>'app/Http/Actions/clientes_insertar.php',
    'clientes/actualizar'=>'app/Http/Actions/clientes_actualizar.php',
    'clientes/estado'=>'app/Http/Actions/clientes_eliminar.php',
    'clientes/detalle'=>'app/Http/Endpoints/get_cliente_detalle_simple.php',
    'clientes/reporte/detalle'=>'app/Http/Endpoints/get_cliente_detalle.php',
    'reportes/clientes'=>'app/Http/Actions/reporte-clientes.php',
];
foreach($destinos as $ruta=>$destino){
    if(($rutas[$ruta]??null)!==$destino)$errores[]="La ruta publica {$ruta} no despacha directamente a {$destino}";
}
$js=file_get_contents($root.'/assets/js/clientes-dashboard.js');
if(strpos($js,'/clientes/detalle')===false)$errores[]='El detalle de cliente no utiliza su ruta publica';
if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}echo "ClienteEndpoints: OK\n";
