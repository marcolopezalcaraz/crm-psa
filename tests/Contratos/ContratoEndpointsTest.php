<?php
$root=dirname(__DIR__,2);$errors=[];
require_once $root.'/app/Http/RouteRegistry.php';
require_once $root.'/app/Contratos/ContratoRoutes.php';
$delete=file_get_contents($root.'/app/Pages/contratos-eliminar.php');if(strpos($delete,"REQUEST_METHOD']==='POST'")===false)$errors[]='Eliminar contrato no exige POST';if(preg_match('/->(?:query|prepare)\s*\(/',$delete))$errors[]='Eliminar contrato contiene SQL directo';
foreach(['app/Contratos/ContratoService.php','app/Contratos/ContratoRepository.php','app/Contratos/ContratoValidator.php','includes/contratos_module.php'] as $f)if(!is_file($root.'/'.$f))$errors[]="Falta {$f}";
$asignacionEliminar=file_get_contents($root.'/app/Http/Actions/contratos-asignacion-eliminar.php');if(strpos($asignacionEliminar,"REQUEST_METHOD'] === 'POST'")===false)$errors[]='La eliminación de asignación no exige POST';
foreach(['contratos','contratos/nuevo','contratos/editar','contratos/ver','contratos/eliminar'] as $f){
    $target=RouteRegistry::target($root,$f);
    if($target===null||!is_file($target)){$errors[]="Falta destino interno de {$f}";continue;}
    if(preg_match('/->(?:query|prepare)\s*\(/',file_get_contents($target)))$errors[]="SQL directo en {$f}";
}
$dashboard=file_get_contents($root.'/views/oportunidades/dashboard.php');
if(strpos($dashboard,"!empty(\$oportunidad['cliente_id'])")===false)$errors[]='El contrato no se condiciona a una oportunidad convertida en cliente';
$contratoService=file_get_contents($root.'/app/Contratos/ContratoService.php');
if(strpos($contratoService,"oportunidadGanada(\$d['oportunidad_id'])")===false)$errors[]='El servidor no valida la oportunidad antes de crear el contrato';
$codigoHelper=file_get_contents($root.'/includes/contratos_codigo_helper.php');
if(strpos($codigoHelper,'contratos_sincronizar_secuencia($pdo, $ejercicio, $area)')===false||strpos($codigoHelper,'contratos_maximo_correlativo_registrado')===false)$errors[]='La numeración no se recupera cuando la secuencia queda detrás de contratos existentes';
$contratoController=file_get_contents($root.'/app/Contratos/ContratoController.php');
if(strpos($contratoController,"'horas_estimadas'=>\$o['horas_presupuestadas']")===false)$errors[]='Las horas presupuestadas no se trasladan al alta del contrato';
$vistaAgregar=file_get_contents($root.'/views/contratos/agregar.php');
if(strpos($vistaAgregar,"\$datos_prellenados['horas_estimadas']")===false)$errors[]='El formulario no muestra las horas prellenadas desde la oportunidad';
foreach(['dashboard','agregar','editar','detalle','asignaciones_dashboard','asignacion_crear','asignacion_editar','asignacion_ver','asignacion_participante','asignacion_eliminar','usuario_asignaciones'] as $v)if(!is_file($root.'/views/contratos/'.$v.'.php'))$errors[]="Falta vista {$v}";
foreach(['contratos/ejecuciones','contratos/ejecuciones/ver','contratos/documento'] as $f){
    $target=RouteRegistry::target($root,$f);
    if($target===null||!is_file($target))$errors[]="Falta endpoint interno de {$f}";
}
$documentoEndpoint=file_get_contents($root.'/app/Http/Actions/contratos-documento.php');
if(strpos($documentoEndpoint,"requirePermission('contratos.view')")===false||strpos($documentoEndpoint,'resolverParaLectura')===false)$errors[]='El documento del contrato no valida permiso y ruta segura';
$estadisticasEndpoint=file_get_contents($root.'/app/Http/Actions/contratos-estadisticas.php');
if(strpos($estadisticasEndpoint,"hasPermission('contratos.view')")===false||strpos($estadisticasEndpoint,'AuthRoutes::accesoDenegado()')===false)$errors[]='Estadísticas no valida contratos.view o usa una redirección histórica relativa';
$estadisticasRepo=file_get_contents($root.'/app/Contratos/ContratoEstadisticaRepository.php');
if(strpos($estadisticasRepo,'ejercicio AS ejercicio_anio')===false||strpos($estadisticasRepo,'GROUP BY ejercicio,moneda')===false)$errors[]='Estadísticas todavía consulta la columna inexistente ejercicio_anio del contrato';
if(strpos($estadisticasRepo,'JOIN contratos_servicios cs')===false)$errors[]='Estadísticas todavía consulta el nombre incorrecto de la relación contratos_servicios';
$dashboardContratos=file_get_contents($root.'/views/contratos/dashboard.php');
if(strpos($dashboardContratos,'<th>Contrato</th>')===false||strpos($dashboardContratos,'ContratoRoutes::documento')===false)$errors[]='La tabla no muestra el enlace protegido al contrato';
foreach(['ejecuciones','ejecucion_ver'] as $v)if(!is_file($root.'/views/contratos/'.$v.'.php'))$errors[]="Falta vista {$v}";
$vistaUsuario=file_get_contents($root.'/views/contratos/usuario_asignaciones.php');
$accionUsuario=file_get_contents($root.'/app/Http/Actions/usuario-contratos-asignaciones.php');
$dashboardAsignaciones=file_get_contents($root.'/views/contratos/asignaciones_dashboard.php');
$accionDashboardAsignaciones=file_get_contents($root.'/app/Http/Actions/contratos-asignaciones-dashboard.php');
if(strpos($vistaUsuario,'eliminar_registro_contrato')!==false||strpos($vistaUsuario,'btn-editar-registro')!==false)$errors[]='Mis asignaciones todavía permite modificar registros desde la pantalla de consulta';
if(strpos($vistaUsuario,'Historial de actividades contractuales')===false)$errors[]='Mis asignaciones no muestra el historial contractual';
if(strpos($accionUsuario,"e.estado IN('en_progreso','pausada')")===false)$errors[]='Mis contratos asignados muestra ejecuciones fuera de los estados en progreso y pausada';
if(strpos($dashboardAsignaciones,'Tareas contractuales recientes')!==false
    || strpos($dashboardAsignaciones,'tablaAsignaciones')!==false
    || strpos($accionDashboardAsignaciones,'contratos_asignaciones_listar_asignaciones')!==false)$errors[]='El panel de asignaciones todavía carga la tabla de tareas contractuales recientes';
$vistaEjecucion=file_get_contents($root.'/views/contratos/ejecucion_ver.php');
if(strpos($vistaEjecucion,'Carga realizada')===false)$errors[]='La ejecución no informa que el usuario realizó la carga';
foreach(['contratos-dashboard.js','contratos-agregar.js','contratos-editar.js','contratos-asignaciones-dashboard.js','contratos-asignacion-editar.js','contratos-usuario-consulta.js'] as $js)if(!is_file($root.'/assets/js/'.$js))$errors[]="Falta JavaScript {$js}";
$rutas=RouteRegistry::routes();
foreach(['contratos','contratos/nuevo','contratos/editar','contratos/ver','contratos/documento','contratos/eliminar','contratos/estadisticas','contratos/resumen','contratos/asignaciones','contratos/ejecuciones','contratos/ejecuciones/ver','contratos/asignaciones/nueva','contratos/asignaciones/ver','contratos/asignaciones/participante','contratos/asignaciones/editar','contratos/asignaciones/eliminar','contratos/asignaciones/usuarios','mis-asignaciones'] as $ruta)if(!isset($rutas[$ruta]))$errors[]="Falta la ruta publica {$ruta}";
$destinosDirectos=[
    'contratos'=>'app/Http/Actions/contratos-dashboard.php',
    'contratos/nuevo'=>'app/Http/Actions/contratos-agregar.php',
    'contratos/editar'=>'app/Http/Actions/contratos-editar.php',
    'contratos/ver'=>'app/Http/Actions/contratos-detalle.php',
    'contratos/documento'=>'app/Http/Actions/contratos-documento.php',
    'contratos/eliminar'=>'app/Pages/contratos-eliminar.php',
    'contratos/estadisticas'=>'app/Http/Actions/contratos-estadisticas.php',
    'contratos/resumen'=>'app/Http/Endpoints/get_contrato_detalle.php',
    'contratos/asignaciones'=>'app/Http/Actions/contratos-asignaciones-dashboard.php',
    'contratos/ejecuciones'=>'app/Pages/contratos-ejecuciones.php',
    'contratos/ejecuciones/ver'=>'app/Http/Actions/contratos-ejecucion-ver.php',
    'contratos/asignaciones/nueva'=>'app/Http/Actions/contratos-asignacion-crear.php',
    'contratos/asignaciones/ver'=>'app/Http/Actions/contratos-asignacion-ver.php',
    'contratos/asignaciones/participante'=>'app/Http/Actions/contratos-asignacion-participante.php',
    'contratos/asignaciones/editar'=>'app/Http/Actions/contratos-asignacion-editar.php',
    'contratos/asignaciones/eliminar'=>'app/Http/Actions/contratos-asignacion-eliminar.php',
    'contratos/asignaciones/usuarios'=>'app/Http/Endpoints/get_contrato_usuarios_asignacion.php',
    'mis-asignaciones'=>'app/Http/Actions/usuario-contratos-asignaciones.php',
    'reportes/contratos'=>'app/Http/Actions/contratos-estadisticas.php',
];
foreach($destinosDirectos as $ruta=>$destino)if(($rutas[$ruta]??null)!==$destino)$errors[]="La ruta {$ruta} no despacha directamente a {$destino}";
if($errors){fwrite(STDERR,implode(PHP_EOL,$errors).PHP_EOL);exit(1);}echo "ContratoEndpoints: OK\n";
